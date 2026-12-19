@props(['balance'])

<div class="grid grid-cols-[minmax(0,1fr)_minmax(0,42%)] items-start gap-4 text-sm">
    <div class="min-w-0">
        <p class="break-words font-semibold text-gray-900 group-hover:underline group-focus-visible:underline">{{ $balance->client->name }}</p>
        <p class="mt-1.5 text-xs text-gray-600">{{ $balance->usageLabel() }}</p>
        <p class="mt-1 text-xs text-gray-600 first-letter:uppercase">{{ __('resets :date', ['date' => $balance->resetsAt->translatedFormat('M j')]) }}</p>
    </div>
    <div class="min-w-0 text-right">
        <p @class(['flex items-center justify-end gap-2 font-semibold tabular-nums', 'text-red-700' => $balance->remaining() < 0, 'text-gray-900' => $balance->remaining() >= 0])>
            <span>{{ $balance->remainingLabel() }}</span>
            <x-retainer-status-dot :balance="$balance" />
        </p>
        @isset($actions)
            <div class="mt-2">{{ $actions }}</div>
        @endisset
    </div>
</div>
