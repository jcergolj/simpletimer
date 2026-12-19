@props(['metrics'])

<div id="weekly-hours" class="min-w-0 rounded-lg bg-[var(--color-bg)] px-3 py-4 sm:px-4">
    <dt class="text-sm text-gray-600">{{ __('Hours tracked') }}</dt>
    <dd class="mt-2 break-words text-xl font-semibold tabular-nums text-gray-900">{{ number_format($metrics->totalHours, 1) }}h</dd>
</div>
