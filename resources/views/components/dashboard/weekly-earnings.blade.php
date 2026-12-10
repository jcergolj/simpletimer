@props(['metrics'])

<div id="weekly-earnings" class="px-4 py-4 sm:px-5">
    <dt class="mb-1 text-sm text-gray-600">{{ __('Earnings') }}</dt>

    @if(count($metrics->weeklyEarnings) > 0)
        @foreach($metrics->weeklyEarnings as $earning)
            <dd class="text-lg font-semibold tabular-nums text-gray-900">
                {{ $earning->formatted() }} ({{ $earning->currency->value }})
            </dd>
        @endforeach
    @else
        <dd class="text-sm text-gray-600">{{ __('No earnings') }}</dd>
    @endif
</div>
