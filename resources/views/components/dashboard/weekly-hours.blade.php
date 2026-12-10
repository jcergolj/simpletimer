@props(['metrics'])

<div id="weekly-hours" class="px-4 py-4 sm:px-5">
    <dt class="text-sm text-gray-600">{{ __('Hours tracked') }}</dt>
    <dd class="mt-1 text-lg font-semibold tabular-nums text-gray-900">{{ number_format($metrics->totalHours, 1) }}h</dd>
</div>
