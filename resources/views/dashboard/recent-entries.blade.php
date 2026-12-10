<section>
    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 pb-3">
        <h2 class="text-lg font-semibold text-gray-900">{{ __('Recent time entries') }}</h2>
        <a href="{{ route('time-entries.index') }}" class="text-sm font-medium text-gray-700 underline underline-offset-4" data-turbo-frame="_top">
            {{ __('View all entries') }}
        </a>
    </div>

    @if($recentEntries->isNotEmpty())
        <ul class="divide-y divide-[var(--color-border)] border-y border-[var(--color-border)]">
            @foreach($recentEntries->take(5) as $entry)
                <li>
                    <x-recent-time-entry :entry="$entry" :running-timer="$runningTimer ?? null" />
                </li>
            @endforeach
        </ul>
    @else
        <p class="border-y border-[var(--color-border)] py-4 text-sm text-gray-600">
            {{ __('No time entries yet. Start a timer to record your first entry.') }}
        </p>
    @endif
</section>
