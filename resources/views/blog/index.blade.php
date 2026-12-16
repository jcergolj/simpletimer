<x-layouts.marketing
    title="Blog | SimpleTimer"
    description="Practical guides for freelancers on tracking client work, managing prepaid hours, and preparing invoices."
    :canonical="route('blog.index')"
>
    <section class="max-w-3xl mx-auto px-6 py-16 sm:py-24">
        <h1 class="font-display text-4xl sm:text-5xl">SimpleTimer Blog</h1>
        <p class="mt-4 text-lg text-[var(--color-text-secondary)]">
            Practical guides for freelancers who track time for client work.
        </p>

        <ul class="mt-10 space-y-8">
            @foreach (config('blog') as $slug => $article)
                <li class="border-t border-[var(--color-border)] pt-6">
                    <h2 class="font-display text-2xl">
                        <a class="underline underline-offset-4 hover:text-[var(--color-primary)]" href="{{ route('blog.show', $slug) }}">{{ $article['title'] }}</a>
                    </h2>
                    <p class="mt-3 text-[var(--color-text-secondary)]">{{ $article['description'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.marketing>
