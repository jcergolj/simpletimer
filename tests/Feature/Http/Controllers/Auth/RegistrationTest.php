<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers\Auth;

use App\Models\Client;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class RegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Config::set('app.single_user_mode', false);
    }

    #[Test]
    public function guest_middleware_is_applied(): void
    {
        $response = $this->get(route('register'));

        $response->assertMiddlewareIsApplied('guest');
    }

    #[Test]
    public function registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    #[Test]
    public function new_users_can_register(): void
    {
        $response = $this->withoutMiddleware()->post(route('register'), [
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $appUrl = config('app.url');
        $parsedUrl = parse_url((string) $appUrl);
        $scheme = $parsedUrl['scheme'] ?? 'http';
        $host = $parsedUrl['host'] ?? 'localhost';
        $port = isset($parsedUrl['port']) ? ":{$parsedUrl['port']}" : '';
        $expectedRedirect = "{$scheme}://testuser.{$host}{$port}/dashboard";

        $response->assertValid()
            ->assertRedirect($expectedRedirect);

        $response->assertSessionHas('tenant', 'testuser');
    }

    #[Test]
    public function a_new_hosted_account_can_open_the_dashboard_and_configure_a_retainer(): void
    {
        // Initialize the test transaction before connecting to the file-backed databases.
        User::query()->count();

        $template = database_path('template.sqlite');

        $directory = sys_get_temp_dir().'/simpletimer-'.Str::uuid();

        File::makeDirectory($directory);

        try {
            File::copy($template, $directory.'/template.sqlite');
            File::copy($template, $directory.'/main.sqlite');
            $this->app->useDatabasePath($directory);
            Config::set('database.connections.provisioning', [
                'driver' => 'sqlite',
                'database' => $directory.'/main.sqlite',
            ]);
            DB::setDefaultConnection('provisioning');

            $this->post('http://simpletimer.test/register', [
                'username' => 'retainer-user',
                'email' => 'retainer@example.com',
                'password' => 'password',
                'password_confirmation' => 'password',
            ])->assertRedirect('http://retainer-user.simpletimer.test/dashboard');

            $this->get('http://retainer-user.simpletimer.test/dashboard')->assertOk()->assertDontSee('retainer-overview');

            $client = Client::factory()->create();

            $this->put("http://retainer-user.simpletimer.test/clients/{$client->id}", [
                'name' => $client->name,
                'monthly_retainer_hours' => '10',
            ])->assertRedirect('http://retainer-user.simpletimer.test/clients');

            $this->put('http://retainer-user.simpletimer.test/settings/preferences', [
                'date_format' => 'us',
                'time_format' => '12',
                'retainer_timezone' => 'Europe/Paris',
            ])->assertRedirect('http://retainer-user.simpletimer.test/settings/preferences/edit');

            $this->get('http://retainer-user.simpletimer.test/dashboard')->assertOk()->assertSee('0h of 10h used');
        } finally {
            DB::purge('tenant');
            DB::purge('provisioning');
            DB::setDefaultConnection('sqlite');
            $this->app->useDatabasePath(dirname($template));
            File::deleteDirectory($directory);
        }
    }

    #[Test]
    public function registration_is_not_allowed_on_subdomains(): void
    {
        $response = $this->get('http://testuser.simpletimer.test/register');

        $response->assertRedirect('http://simpletimer.test/register');
    }

    #[Test]
    public function registration_post_is_not_allowed_on_subdomains(): void
    {
        $response = $this->post('http://testuser.simpletimer.test/register', [
            'username' => 'newuser',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect('http://simpletimer.test/register');
    }

    #[Test]
    public function requests_to_hosts_outside_the_configured_domain_are_rejected(): void
    {
        $response = $this->get('http://jcc.attacker.test/dashboard');

        $response->assertNotFound();
    }
}
