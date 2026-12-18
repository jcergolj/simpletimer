@props(['id', 'allowance' => null])

@php($enabled = (bool) old('retainer_enabled', $allowance !== null))

<div class="space-y-2" data-controller="client-retainer">
    <input type="hidden" name="retainer_enabled" value="0">
    <label class="inline-flex min-h-11 cursor-pointer items-center gap-3 font-semibold" for="{{ $id }}">
        <input type="checkbox"
               class="size-6 shrink-0 cursor-pointer appearance-auto accent-[var(--color-primary-hover)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-primary-hover)]"
               id="{{ $id }}" name="retainer_enabled" value="1"
               aria-controls="{{ $id }}-fields" data-client-retainer-target="checkbox"
               data-action="change->client-retainer#toggle"
               @checked($enabled)>
        {{ __('Monthly retainer') }}
    </label>
    <x-form.error for="retainer_enabled" />

    <div class="form-control" id="{{ $id }}-fields" data-client-retainer-target="fields" @if(! $enabled) hidden @endif>
        <label class="label" for="{{ $id }}-hours">{{ __('Monthly allowance (hours)') }}</label>
        <x-form.text-input id="{{ $id }}-hours" name="monthly_retainer_hours"
                           type="number" step="0.01" min="0.01" max="999999.99"
                           :value="old('monthly_retainer_hours', $allowance)"
                           aria-describedby="{{ $id }}-help" data-client-retainer-target="allowance"
                           :disabled="! $enabled" :required="$enabled" />
        <p id="{{ $id }}-help" class="mt-1 text-sm">{{ __('Use decimal hours, such as 10.5 for 10h 30m. Unused hours do not carry over.') }}</p>
        <x-form.error for="monthly_retainer_hours" />
    </div>
</div>
