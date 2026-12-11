<?php

declare(strict_types=1);

namespace Tests\Unit\Middleware;

use App\Http\Middleware\EnsureTenantSessionMatchesHost;
use App\Models\User;
use App\Services\TenantDatabaseService;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

#[CoversClass(EnsureTenantSessionMatchesHost::class)]
final class EnsureTenantSessionMatchesHostTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set([
            'app.single_user_mode' => false,
            'app.domain' => 'simpletimer.test',
        ]);
    }

    #[Test]
    public function a_session_can_access_its_tenant_host(): void
    {
        $request = $this->requestWithTenant('alice.simpletimer.test', 'alice');

        $response = app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));

        $this->assertSame(200, $response->getStatusCode());
    }

    #[Test]
    public function a_session_cannot_access_a_different_tenant_host(): void
    {
        $request = $this->requestWithTenant('bob.simpletimer.test', 'alice');

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage('Unauthorized access to this subdomain.');

        app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));
    }

    #[Test]
    public function a_tenant_session_cannot_access_the_main_domain(): void
    {
        $tenant = 'active-'.bin2hex(random_bytes(8));

        $path = app(TenantDatabaseService::class)->getDatabasePath($tenant);

        $request = $this->requestWithTenant('simpletimer.test', $tenant);

        File::ensureDirectoryExists(dirname($path));
        touch($path);

        try {
            $this->expectException(HttpException::class);
            $this->expectExceptionMessage('Unauthorized access to the main domain.');

            app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));
        } finally {
            unlink($path);
        }
    }

    #[Test]
    public function the_main_domain_replaces_a_deleted_tenants_session(): void
    {
        $request = $this->requestWithTenant('simpletimer.test', 'deleted-'.bin2hex(random_bytes(8)));

        $session = $request->session();
        $session->put(TenantDatabaseService::ACCOUNT_SESSION_KEY, 'deleted-account');

        $oldSessionId = $session->getId();

        $response = app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame('https://simpletimer.test/', $response->headers->get('Location'));
        $this->assertNotSame($oldSessionId, $session->getId());
        $this->assertFalse($session->has(TenantDatabaseService::SESSION_KEY));
        $this->assertFalse($session->has(TenantDatabaseService::ACCOUNT_SESSION_KEY));
    }

    #[Test]
    public function a_session_for_a_previous_account_cannot_access_a_replacement_account(): void
    {
        $request = $this->requestWithTenant('alice.simpletimer.test', 'alice');
        $user = new User;
        $user->setRawAttributes(['account_uuid' => 'replacement-account']);
        $request->setUserResolver(fn (): User => $user);
        $request->session()->put('tenant_account_uuid', 'previous-account');

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage('Unauthorized access to this tenant.');

        app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));
    }

    #[Test]
    public function a_remembered_user_session_is_bound_to_the_current_tenant(): void
    {
        $request = Request::create('https://alice.simpletimer.test/dashboard');
        $session = new Store('test', new ArraySessionHandler(120));
        $session->start();
        $request->setLaravelSession($session);

        $user = new User;
        $user->setRawAttributes(['account_uuid' => 'alice-account']);
        $request->setUserResolver(fn (): User => $user);

        $response = app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('alice', $session->get('tenant'));
        $this->assertSame('alice-account', $session->get('tenant_account_uuid'));
    }

    #[Test]
    public function tenant_session_validation_is_skipped_in_single_user_mode(): void
    {
        Config::set('app.single_user_mode', true);

        $request = $this->requestWithTenant('bob.simpletimer.test', 'alice');

        $response = app(EnsureTenantSessionMatchesHost::class)->handle($request, fn (): mixed => response('ok'));

        $this->assertSame(200, $response->getStatusCode());
    }

    private function requestWithTenant(string $host, string $tenant): Request
    {
        $session = new Store('test', new ArraySessionHandler(120));
        $session->start();
        $session->put('tenant', $tenant);

        $request = Request::create("https://{$host}/dashboard");
        $request->setLaravelSession($session);

        return $request;
    }
}
