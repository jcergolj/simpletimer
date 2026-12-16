@props([
    'heading' => 'Track your time without the clutter.',
    'description' => 'Use the managed app or self-host the source. Either way, your work stays organised and exportable.',
])

<section class="border-t border-[var(--color-border)] bg-white py-12 text-center sm:py-20">
    <div class="max-w-3xl mx-auto px-6">
        <h2 class="text-3xl sm:text-4xl font-display text-[var(--color-nav-text)]">{{ $heading }}</h2>
        <p class="mt-5 text-lg text-[var(--color-nav-text-muted)]">{{ __($description) }}</p>
        <a href="{{ route('register') }}" class="mt-8 inline-block btn-primary px-9 py-4 rounded-2xl">{{ __('Start your free trial') }}</a>
        {{ $slot }}
    </div>
</section>
