<turbo-frame id="client-{{ $client->id }}">
  <div class="inline-editor space-y-3">

        <!-- Header -->
        <h3 class="text-base font-semibold">{{ __('Edit Client') }}</h3>

        @if($retainerBalance)
            <section id="client-retainer-balance-{{ $client->id }}" class="rounded-lg border border-[var(--color-border)] p-3 text-sm">
                <h4 class="mb-1 font-semibold">{{ __('This month’s retainer') }}</h4>
                <x-retainer-summary :balance="$retainerBalance" />
            </section>
        @endif

        <!-- Form -->
        <form action="{{ route('clients.update', $client->id) }}" method="POST" class="space-y-3"
              @if($standalone ?? false) data-turbo-frame="_top" @endif>
            @csrf
            @method('PUT')

            <div class="grid gap-3 md:grid-cols-2">
                <!-- Client Name -->
                <div class="form-control">
                    <label class="label" for="name">
                        <span class="label-text font-semibold">{{ __('Client Name') }}</span>
                        <span class="label-text-alt text-error">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}"
                            placeholder="{{ __('Enter client name (e.g., Acme Corporation)') }}"
                            class="input-field pl-11! @error('name') border-red-500 @enderror" required autofocus />
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-6 w-6 text-base-content/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                    </div>
                    <x-form.error for="name" />
                </div>

                <!-- Hourly Rate -->
                <div class="form-control">
                    <label class="label" for="hourly_rate_amount">
                        <span class="label-text font-semibold">{{ __('Hourly Rate') }}</span>
                        <span class="label-text-alt text-base-content/50">{{ __('Optional') }}</span>
                    </label>
                 <x-form.hourly-rate :client="$client" :hourly-rate="$client->hourlyRate" :use-inherited-rate="false" :use-user-default="false" />
                    <x-form.error for="hourly_rate.amount" />
                    <x-form.error for="hourly_rate.currency" />
                </div>
            </div>

            <x-form.client-retainer :id="'client-retainer-'.$client->id" :allowance="$client->monthly_retainer_hours" :bill-overage="$client->bill_retainer_overage" />

            <!-- Form Actions -->
            <div class="flex flex-wrap justify-end gap-2">
                <x-form.button.cancel :href="route('clients.index')" :turboFrame="($standalone ?? false) ? '_top' : 'client-'.$client->id">{{ __('Cancel') }}</x-form.button.cancel>
                <x-form.button.save text="{{ __('Update Client') }}" />
            </div>
        </form>

  </div>
</turbo-frame>
