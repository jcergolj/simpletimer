<turbo-frame id="project-{{ $project->id }}">
  <div class="inline-editor space-y-3">

    <!-- Header -->
    <h3 class="text-base font-semibold">{{ __('Edit Project') }}</h3>

    <!-- Form -->
    <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-3">
      @csrf
      @method('PUT')

      <!-- Project Name, Client, and Hourly Rate in One Row -->
      <div class="grid gap-3 lg:grid-cols-3">
        <!-- Project Name -->
        <div class="form-control">
          <label class="label" for="edit_name_{{ $project->id }}">
            <span class="label-text font-semibold">{{ __('Project Name') }}</span>
            <span class="label-text-alt text-error">*</span>
          </label>
          <div class="relative">
            <input type="text" id="edit_name_{{ $project->id }}" name="name" value="{{ old('name', $project->name) }}"
              placeholder="{{ __('Enter project name') }}"
              class="input-field pl-11! @error('name') border-red-500 @enderror" required autofocus />
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
              <svg class="h-6 w-6 text-base-content/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
              </svg>
            </div>
          </div>
          <x-form.error for="name" />
        </div>

        <!-- Client -->
        <div class="form-control">
          <label class="label">
            <span class="label-text font-semibold">{{ __('Client') }}</span>
          </label>
          <x-form.search-clients
            searchId="edit-project-{{ $project->id }}"
            :client="$project->client"
          />
          <x-form.error for="client_id" />
        </div>

        <!-- Hourly Rate -->
        <div class="form-control">
           <label class="label" for="hourly_rate_amount">
            <span class="label-text font-semibold">{{ __('Hourly Rate') }}</span>
            <span class="label-text-alt text-base-content/50">{{ __('Optional') }}</span>
          </label>
           <x-form.hourly-rate :project="$project" :use-inherited-rate="false" :use-user-default="false" />
          <span class="label-text-alt text-base-content/50">{{ __('Override client rate') }}</span>
          <x-form.error for="hourly_rate.amount" />
        <x-form.error for="hourly_rate.currency" />
        </div>
      </div>

      <!-- Update Existing Entries Checkbox -->
      @if($project->countInheritedTimeEntries() > 0)
        <div class="form-control">
          <label class="label cursor-pointer justify-start gap-3">
            <input type="checkbox" name="update_existing_entries" value="1" class="checkbox checkbox-primary" />
            <span class="label-text">
              {{ __('Update old time entries too?') }}
            </span>
          </label>
          <span class="label-text-alt text-base-content/50 ml-9">
            {{ __('Applies new rate to past entries') }}
          </span>
        </div>
      @endif

      <!-- Form Actions -->
      <div class="flex flex-wrap justify-end gap-2">
        <x-form.button.cancel :href="route('projects.index')" :turboFrame="'project-'.$project->id">{{ __('Cancel') }}</x-form.button.cancel>
        <x-form.button.save text="{{ __('Update Project') }}" />
      </div>
    </form>
  </div>
</turbo-frame>
