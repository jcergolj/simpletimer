@props([
    'title',
    'items',
    'singularLabel',
    'pluralLabel',
])

<div class="px-4 py-4 sm:px-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="list-header-title">{{ $title }}</h2>
            <p class="list-header-subtitle">{{ $items->total() }} {{ Str::plural($singularLabel, $items->total()) }} {{ __('total') }}</p>
        </div>
        @if($items->hasPages())
            <div class="list-header-subtitle">
                {{ __('Showing') }} {{ $items->firstItem() }}-{{ $items->lastItem() }} {{ __('of') }} {{ $items->total() }}
            </div>
        @endif
    </div>
</div>
