<x-layouts.marketing
    :title="$article['title'].' | SimpleTimer'"
    :description="$article['description']"
    :canonical="route('blog.show', $slug)"
    type="article"
>
    <article class="max-w-3xl mx-auto px-6 py-16 sm:py-24">
        <a href="{{ route('blog.index') }}" class="underline underline-offset-4 hover:text-[var(--color-primary)]">Back to the blog</a>
        <h1 class="mt-6 font-display text-4xl sm:text-5xl">{{ $article['title'] }}</h1>
        <div class="mt-8 space-y-4 text-lg leading-relaxed text-[var(--color-text-secondary)] [&_h2]:mt-8 [&_h2]:font-display [&_h2]:text-2xl [&_h2]:text-[var(--color-text)]">
            @include($article['view'])
        </div>
    </article>

    <x-marketing.cta heading="Keep a record of your client work." />
</x-layouts.marketing>
