<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Mail\ContactFormSubmitted;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

final class ContactFormController extends Controller
{
    public function __invoke(ContactFormRequest $request): RedirectResponse
    {
        Mail::to(config('mail.contact_address') ?: config('mail.from.address'))
            ->send(new ContactFormSubmitted($request->safe()->only(['name', 'email', 'subject', 'message'])));

        return redirect(route('home').'#contact')
            ->with('contact_status', __('Thanks. Your message was sent.'));
    }
}
