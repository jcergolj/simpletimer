@props([
    'editRoute',
    'deleteRoute',
    'confirmMessage',
    'showEdit' => true,
])

<div class="flex items-center gap-2">
    @if($showEdit)
        <x-form.button.edit :href="$editRoute" />
    @endif

    <a href="{{ $deleteRoute }}"
       class="btn-action-delete inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-danger)] focus:ring-offset-2"
       data-turbo-method="delete"
       data-turbo-confirm="{{ $confirmMessage }}"
       data-turbo-frame="_top">
        <x-icons.delete class="size-4 shrink-0" aria-hidden="true" />
        <span class="leading-none">{{ __('Delete') }}</span>
    </a>
</div>
