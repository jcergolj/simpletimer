@props(['href', 'icon' => 'plus'])

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn-primary inline-flex items-center justify-center gap-2 no-underline sm:w-auto']) }}>
    @if($icon === 'plus')
        <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
        </svg>
    @else
        {{ $icon }}
    @endif
    <span class="leading-none">{{ $slot }}</span>
</a>
