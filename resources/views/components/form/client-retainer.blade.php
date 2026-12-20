@props(['id', 'allowance' => null, 'billOverage' => false])

<div class="form-control">
    <label class="label" for="{{ $id }}">
        <span class="label-text font-semibold">{{ __('Monthly allowance (hours)') }}</span>
        <span class="label-text-alt text-base-content/50">{{ __('Optional') }}</span>
    </label>
    <x-form.text-input :id="$id" name="monthly_retainer_hours" type="number" step="0.01" min="0.01" max="999999.99" class="max-w-36"
                       :value="old('monthly_retainer_hours', $allowance)" aria-describedby="{{ $id }}-help" />
    <p id="{{ $id }}-help" class="mt-1 text-sm">
        {{ __('Leave blank if this client doesn’t have a monthly retainer. Use decimal hours, such as 10.5 for 10h 30m. Unused hours do not carry over.') }}
    </p>
    <x-form.error for="monthly_retainer_hours" />
    <input type="hidden" name="bill_retainer_overage" value="0">
    <label class="label justify-start gap-2">
        <input type="checkbox" name="bill_retainer_overage" value="1" class="checkbox"
               @checked(old('bill_retainer_overage', $billOverage))>
        <span>{{ __('Bill time above the monthly allowance at the applicable hourly rate') }}</span>
    </label>
    <x-form.error for="bill_retainer_overage" />
</div>
