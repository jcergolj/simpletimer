@props(['id', 'title'])

<section id="{{ $id }}" aria-labelledby="{{ $id }}-heading" class="scroll-mt-20 space-y-4 rounded-xl border border-[var(--color-border)] bg-white p-4 text-gray-700 sm:p-6">
    <h2 id="{{ $id }}-heading" class="text-xl font-semibold text-gray-900">{{ $title }}</h2>
    {{ $slot }}
</section>
