@props(['metrics'])

<div id="weekly-hours" class="min-w-0 pr-3 sm:pr-6">
    <dt class="text-sm text-gray-600">{{ __('Hours tracked') }}</dt>
    <dd class="mt-1 text-2xl font-semibold tracking-tight tabular-nums text-gray-900">{{ number_format($metrics->totalHours, 1) }}h</dd>
</div>
