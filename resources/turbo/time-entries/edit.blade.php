<turbo-frame id="time-entry-{{ $timeEntry->id }}">
  <div class="inline-editor space-y-3">

    <!-- Header -->
    <h3 class="text-base font-semibold">{{ __('Edit Time Entry') }}</h3>

    <!-- Form -->
    <form action="{{ route('time-entries.update', $timeEntry) }}" method="POST" class="space-y-3">
      @csrf
      @method('PUT')
      @if($is_recent)
        <input type="hidden" name="is_recent" value="1">
        @endif
      <div class="grid gap-3 sm:grid-cols-2">
        <div>
          <x-form.search-clients
            searchId="edit-time-entry-{{ $timeEntry->id }}"
            :client="$timeEntry->client"
          />
        </div>

        <div>
          <x-form.search-projects
            searchId="edit-time-entry-{{ $timeEntry->id }}"
            :project="$timeEntry->project"
          />
        </div>
      </div>

      <div class="grid gap-3 sm:grid-cols-2">
        <div>
          <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Start Time') }}</label>
          <input
            type="datetime-local"
            id="start_time"
            name="start_time"
            value="{{ old('start_time', $timeEntry->start_time?->format('Y-m-d\TH:i')) }}"
            class="input-field @error('start_time') border-red-500 @enderror"
            required
          >
            <x-form.error for="start_time" />
        </div>

        <div>
          <label for="end_time" class="block text-sm font-medium text-gray-700 mb-2">{{ __('End Time') }}</label>
          <input
            type="datetime-local"
            id="end_time"
            name="end_time"
            value="{{ old('end_time', $timeEntry->end_time?->format('Y-m-d\TH:i')) }}"
            class="input-field @error('end_time') border-red-500 @enderror"
          >
            <x-form.error for="end_time" />
          </div>
        </div>

      <div>
        <label for="hourly_rate_amount" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Hourly Rate') }}</label>
         <x-form.hourly-rate
           :hourly-rate="$timeEntry->hourlyRate"
           :use-inherited-rate="false"
           :use-user-default="false"
         />
        <p class="mt-1 text-sm text-gray-600">{{ __('Leave empty to use project/client rate') }}</p>

        <x-form.error for="hourly_rate.amount" />
        <x-form.error for="hourly_rate.currency" />
      </div>

       <div>
        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Notes') }}</label>
        <textarea
          id="notes"
          name="notes"
          rows="2"
          class="input-field @error('notes') border-red-500 @enderror"
          placeholder="{{ __('Optional notes about this time entry...') }}"
        >{{ old('notes', $timeEntry->notes) }}</textarea>
        <x-form.error for="notes" />
      </div>

      
      <div class="flex flex-wrap justify-end gap-2">
        @if ($is_recent)
            <x-form.button.cancel :href="route('dashboard')" :turboFrame="'time-entry-'.$timeEntry->id">{{ __('Cancel') }}</x-form.button.cancel>
        @else
            <x-form.button.cancel :href="route('time-entries.index')" :turboFrame="'time-entry-'.$timeEntry->id">{{ __('Cancel') }}</x-form.button.cancel>
        @endif
        
        <x-form.button.save text="{{ __('Update Time Entry') }}" />
      </div>
    </form>

  </div>
</turbo-frame>
