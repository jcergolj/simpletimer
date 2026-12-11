<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Providers\AppServiceProvider;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoApiTransport;
use Tests\TestCase;

#[CoversClass(AppServiceProvider::class)]
final class BrevoMailerTest extends TestCase
{
    #[Test]
    public function brevo_uses_the_api_transport(): void
    {
        config([
            'mail.default' => 'brevo',
            'services.brevo.key' => 'test-key',
        ]);

        $this->assertInstanceOf(BrevoApiTransport::class, Mail::mailer()->getSymfonyTransport());
    }
}
