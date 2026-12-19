@php
    $canonical = route('blog.show', $slug);
    $image = isset($article['image']) ? asset($article['image']) : null;
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => $article['title'],
        'description' => $article['description'],
        'url' => $canonical,
        'mainEntityOfPage' => $canonical,
        'inLanguage' => 'en',
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'SimpleTimer',
            'url' => route('home'),
        ],
    ];

    if ($image !== null) {
        $structuredData['image'] = $image;
    }
@endphp

<x-layouts.marketing
    :title="$article['title'].' | SimpleTimer'"
    :description="$article['description']"
    :canonical="$canonical"
    :image="$image"
    type="article"
>
    <script type="application/ld+json">@json($structuredData)</script>

    <article class="mx-auto max-w-3xl px-4 py-12 sm:px-6 sm:py-20 lg:px-8">
        <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-[var(--color-primary-hover)] underline underline-offset-4">Back to the blog</a>
        <h1 class="mt-6 font-display text-4xl leading-[1.1] tracking-tight sm:text-5xl">{{ $article['title'] }}</h1>
        <div class="mt-8 space-y-4 text-lg leading-relaxed text-[var(--color-text-secondary)] [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:text-[var(--color-text)]">
            @include($article['view'])
        </div>
    </article>

    <x-marketing.cta
        heading="See where your client hours went."
        description="Track time by client and project, then export a report for your next invoice or prepaid-hours check-in."
    >
        <p class="mt-5 text-sm text-[var(--color-text-secondary)]">
            Work on retainers? <a href="{{ route('home') }}#contact" class="font-semibold underline underline-offset-4">Tell us how you track prepaid hours.</a>
        </p>
    </x-marketing.cta>
</x-layouts.marketing>
