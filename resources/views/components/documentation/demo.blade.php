@props(['file', 'label', 'alt', 'height'])

<figure class="space-y-2">
    <video controls playsinline preload="none" poster="{{ asset('demos/'.$file.'.webp') }}" aria-label="{{ $alt }}" class="block h-auto w-full rounded-xl border border-[var(--color-border)]" width="1000" height="{{ $height }}">
        <source src="{{ asset('demos/'.$file.'.mp4') }}" type="video/mp4">
    </video>
    <figcaption class="flex flex-wrap items-baseline justify-between gap-x-4 text-sm">
        <span>{{ $label }}</span>
        <a href="{{ asset('demos/'.$file.'.gif') }}" download class="font-semibold text-[var(--color-primary-hover)] underline underline-offset-4" aria-label="{{ __('Download GIF: :label', ['label' => $label]) }}">{{ __('Download GIF') }}</a>
    </figcaption>
</figure>
