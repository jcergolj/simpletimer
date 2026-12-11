<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

final class ContactFormSubmitted extends Mailable
{
    /** @param array{name: string, email: string, subject: string, message: string} $submission */
    public function __construct(public array $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->submission['email'])],
            subject: 'New SimpleTimer contact message',
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact-form-submitted');
    }
}
