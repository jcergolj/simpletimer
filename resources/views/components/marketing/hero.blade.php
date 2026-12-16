@props(['eyebrow', 'heading', 'intro'])

<section class="border-b border-[var(--color-border)] py-12 sm:py-18 lg:py-24">
    <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
        <div class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-[var(--color-primary-hover)]">
            <span class="accent-dot"></span>
            <span>{{ $eyebrow }}</span>
        </div>
        <h1 class="font-display text-4xl leading-[1.1] tracking-tight text-[var(--color-text)] sm:text-5xl lg:text-6xl">{{ $heading }}</h1>
        <p class="mt-7 text-xl text-[var(--color-text-secondary)] leading-relaxed max-w-3xl mx-auto">{{ $intro }}</p>
        <div class="mt-9 flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('register') }}" class="btn-primary px-8 py-4 rounded-2xl">{{ __('Try SimpleTimer') }}</a>
            <a href="{{ route('home') }}#features" class="btn-secondary px-8 py-4 rounded-2xl">{{ __('See all features') }}</a>
        </div>
    </div>
</section>
