@props(['text' => 'Create'])

<x-form.button.primary type="submit">
    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    <span class="leading-none">
        {{ $text }}
    </span>
</x-form.button.primary>
