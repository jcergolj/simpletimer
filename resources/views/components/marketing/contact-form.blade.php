<section id="contact" aria-labelledby="contact-heading" class="scroll-mt-24 border-t border-[var(--color-border)] py-12 sm:py-16">
    <div class="mx-auto max-w-4xl px-6 lg:px-8">
        <h2 id="contact-heading" class="mb-6 font-display text-3xl text-[var(--color-text)]">{{ __('Contact') }}</h2>

        @if (session('contact_status'))
            <p role="status" class="mb-4 text-sm font-medium text-green-700">{{ session('contact_status') }}</p>
        @endif

        <form action="{{ route('contact.submit') }}" method="post" class="space-y-4 rounded-2xl border border-[var(--color-border)] bg-white p-4 sm:p-6">
            @csrf

            <div hidden>
                <label for="contact-honeypot">{{ __('Leave this empty') }}</label>
                <input id="contact-honeypot" name="honeypot" type="text" autocomplete="off" tabindex="-1">
            </div>
            <x-form.error for="honeypot" />

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-form.label for="contact-name">{{ __('Name') }}</x-form.label>
                    <x-form.text-input id="contact-name" name="name" autocomplete="name" :value="old('name')" maxlength="255" required />
                    <x-form.error for="name" />
                </div>
                <div>
                    <x-form.label for="contact-email">{{ __('Email') }}</x-form.label>
                    <x-form.text-input id="contact-email" name="email" type="email" autocomplete="email" :value="old('email')" maxlength="255" required />
                    <x-form.error for="email" />
                </div>
            </div>

            <div>
                <x-form.label for="contact-subject">{{ __('Subject') }}</x-form.label>
                <x-form.text-input id="contact-subject" name="subject" :value="old('subject')" maxlength="255" required />
                <x-form.error for="subject" />
            </div>

            <div>
                <x-form.label for="contact-message">{{ __('Message') }}</x-form.label>
                <textarea id="contact-message" name="message" rows="5" maxlength="5000" required class="input-field w-full">{{ old('message') }}</textarea>
                <x-form.error for="message" />
            </div>

            <button type="submit" class="btn-primary">{{ __('Send message') }}</button>
        </form>
    </div>
</section>
