@props(['id', 'allowance' => null, 'billOverage' => false])

<fieldset class="form-control">
    <legend class="mb-2 font-semibold">{{ __('Retainer settings') }}</legend>
    <label class="label" for="{{ $id }}">
        <span class="label-text font-semibold">{{ __('Monthly allowance (hours)') }}</span>
        <span class="label-text-alt text-base-content/50">{{ __('Optional') }}</span>
    </label>
    <div class="flex flex-wrap items-stretch gap-x-4 gap-y-2">
        <x-form.text-input :id="$id" name="monthly_retainer_hours" type="number" step="0.01" min="0.01" max="999999.99" class="max-w-36"
                           :value="old('monthly_retainer_hours', $allowance)" aria-describedby="{{ $id }}-help" />
        <input type="hidden" name="bill_retainer_overage" value="0">
        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-base-300 bg-base-200 px-3 py-3 text-base font-semibold">
            <input type="checkbox" name="bill_retainer_overage" value="1"
                   class="size-5 shrink-0 cursor-pointer appearance-auto accent-primary"
                   @checked(old('bill_retainer_overage', $billOverage))>
            <span>{{ __('Bill overage at the hourly rate') }}</span>
        </label>
    </div>
    <p id="{{ $id }}-help" class="mt-1 text-sm">
        {{ __('Leave blank if this client doesn’t have a monthly retainer. Use decimal hours, such as 10.5 for 10h 30m. Unused hours do not carry over.') }}
    </p>
    <x-form.error for="monthly_retainer_hours" />
    <x-form.error for="bill_retainer_overage" />
</fieldset>
