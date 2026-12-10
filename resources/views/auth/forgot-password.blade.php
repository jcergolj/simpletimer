<x-layouts.auth :title="__('Forgot Password')">
    <div>
        <div class="mb-6">
            <x-auth-header :title="__('Forgot password?')" :description="__('Enter your email address and we’ll send you a reset link.')" />
        </div>

        <form action="{{ route('password.email') }}" method="post" class="space-y-5" data-turbo-action="replace">
            @csrf

            <!-- Email Address -->
            <div class="space-y-2">
                <label class="label" for="email">
                    {{ __('Email address') }}
                </label>
                <x-form.text-input
                    id="email"
                    type="email"
                    name="email"
                    :value="old('email')"
                    :data-error="$errors->has('email')"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <x-form.error for="email" />
            </div>

            <x-form.button.primary type="submit" class="w-full">
                {{ __('Send reset link') }}
            </x-form.button.primary>
        </form>

        <div class="mt-5 border-t border-[var(--color-border)] pt-4">
            <a href="{{ route('login') }}" class="text-sm text-[var(--color-primary-hover)] underline underline-offset-4">
                {{ __('Back to sign in') }}
            </a>
        </div>
    </div>
</x-layouts.auth>
