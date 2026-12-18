<x-layouts.app :title="__('Edit retainer')">
    <div class="mx-auto max-w-2xl">
        <x-settings.back-link route="retainers.index" text="Back to Retainers" />

        <x-settings.page-header :title="__('Retainer for :client', ['client' => $client->name])" :description="__('Set this client’s monthly prepaid hours.')" />

        <form class="card space-y-4 p-6" action="{{ route('retainers.update', $client) }}" method="post">
            @csrf
            @method('put')
            <div>
                <label for="monthly_retainer_hours" class="mb-2 block text-sm font-medium">{{ __('Monthly allowance (hours)') }}</label>
                <x-form.text-input id="monthly_retainer_hours" name="monthly_retainer_hours" type="number" step="0.01" min="0.01" max="999999.99"
                       aria-describedby="monthly-retainer-hours-help"
                       :value="old('monthly_retainer_hours', $client->monthly_retainer_hours)" />
                <p id="monthly-retainer-hours-help" class="mt-1 text-sm">{{ __('Use decimal hours, such as 10.5 for 10h 30m. Leave blank for no retainer.') }}</p>
                <x-form.error for="monthly_retainer_hours" />
            </div>
            <div class="flex justify-end">
                <x-form.button.primary type="submit">{{ __('Save allowance') }}</x-form.button.primary>
            </div>
        </form>
    </div>
</x-layouts.app>
