@props(['type' => 'submit', 'icon' => null])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'btn-primary inline-flex items-center justify-center gap-2 sm:w-auto']) }}>
    @if($icon)
        {!! $icon !!}
    @endif
    <span style="line-height: 1;">{{ $slot }}</span>
</button>
