@props(['href', 'label' => null])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn-action-edit inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-edit)] focus:ring-offset-2']) }}>
    <x-icons.edit class="size-4 shrink-0" aria-hidden="true" />
    <span class="leading-none">{{ $label ?? __('Edit') }}</span>
</a>
