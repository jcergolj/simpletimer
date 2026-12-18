@props(['balance'])

<strong>{{ $balance->client->name }}</strong>
<span> · {{ $balance->usageLabel() }}</span>
<span @class(['font-semibold text-red-700' => $balance->remaining() < 0])> · {{ $balance->remainingLabel() }}</span>
<span> · {{ __('resets :date', ['date' => $balance->resetsAt->translatedFormat('M j')]) }}</span>
