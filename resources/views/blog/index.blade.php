<x-layouts.marketing
    title="Blog | SimpleTimer"
    description="Practical guides for freelancers on tracking client work, managing prepaid hours, and preparing invoices."
    :canonical="route('blog.index')"
>
    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 sm:py-20 lg:px-8">
        <h1 class="font-display text-4xl leading-[1.1] tracking-tight sm:text-5xl">SimpleTimer Blog</h1>
        <p class="mt-4 text-lg leading-relaxed text-[var(--color-text-secondary)]">
            Practical guides for freelancers who track time for client work.
        </p>

        <ul class="mt-10 grid gap-4 sm:grid-cols-2">
            @foreach (config('blog') as $slug => $article)
                <li class="rounded-2xl border border-[var(--color-border)] bg-white p-6 shadow-sm">
                    <h2 class="font-display text-2xl">
                        <a class="underline underline-offset-4 hover:text-[var(--color-primary)]" href="{{ route('blog.show', $slug) }}">{{ $article['title'] }}</a>
                    </h2>
                    <p class="mt-3 text-[var(--color-text-secondary)]">{{ $article['description'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.marketing>
