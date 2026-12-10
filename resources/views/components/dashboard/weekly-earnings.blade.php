@props(['metrics'])

<div id="weekly-earnings" class="min-w-0 pl-3 sm:pl-6">
    <dt class="mb-1 text-sm text-gray-600">{{ __('Earnings') }}</dt>

    @if(count($metrics->weeklyEarnings) > 0)
        @foreach($metrics->weeklyEarnings as $earning)
            <dd class="break-words text-xl font-semibold tracking-tight tabular-nums text-gray-900 sm:text-2xl">
                {{ $earning->formatted() }} ({{ $earning->currency->value }})
            </dd>
        @endforeach
    @else
        <dd class="text-sm text-gray-600">{{ __('No earnings') }}</dd>
    @endif
</div>
