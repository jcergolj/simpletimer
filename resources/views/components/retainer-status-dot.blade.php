@props(['balance'])

@php($status = $balance->remainingStatus())

<span aria-hidden="true" @class([
    'inline-block size-2.5 shrink-0 rounded-full',
    'bg-green-600' => $status === 'available',
    'bg-orange-600' => $status === 'low',
    'bg-red-600' => $status === 'exhausted',
])></span>
<span class="sr-only">{{ match ($status) {
    'exhausted' => __('Retainer exhausted or over allowance.'),
    'low' => __('Retainer running low.'),
    default => __('Retainer hours available.'),
} }}</span>
