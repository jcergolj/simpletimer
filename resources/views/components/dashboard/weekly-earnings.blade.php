@props(['metrics'])

<div id="weekly-earnings" class="min-w-0 rounded-lg bg-[var(--color-bg)] px-3 py-4 sm:px-4">
    <dt class="mb-2 text-sm text-gray-600">{{ __('Earnings') }}</dt>

    @if(count($metrics->weeklyEarnings) > 0)
        @foreach($metrics->weeklyEarnings as $earning)
            <dd class="break-words text-xl font-semibold tabular-nums text-gray-900">
                {{ $earning->formatted() }} <span class="text-xs font-medium text-gray-600">{{ $earning->currency->value }}</span>
            </dd>
        @endforeach
    @else
        <dd class="text-sm text-gray-600">{{ __('No earnings') }}</dd>
    @endif
</div>
