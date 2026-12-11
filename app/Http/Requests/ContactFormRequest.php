<?php

declare(strict_types=1);

namespace App\Http\Requests;

final class ContactFormRequest extends AppFormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'honeypot' => ['present', 'prohibited'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => __('Enter your name.'),
            'email.required' => __('Enter your email address.'),
            'email.email' => __('Enter a valid email address.'),
            'subject.required' => __('Enter a subject.'),
            'message.required' => __('Enter your message.'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }
}
