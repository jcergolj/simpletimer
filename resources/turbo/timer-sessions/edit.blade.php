<turbo-frame id="timer-widget" class="contents">
    <section class="rounded-xl border border-[var(--color-border)] bg-white p-4 sm:px-6"
             data-controller="timer keyboard-shortcuts"
             data-timer-running-value="true"
             data-timer-start-time-value="{{ $runningTimer->start_time->timestamp }}">

            <div class="mb-3 flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="text-sm font-semibold text-gray-700">{{ __('Edit running timer') }}</h2>
                <div class="text-xl font-semibold tabular-nums text-gray-900 sm:text-2xl" data-timer-target="display">00:00:00</div>
            </div>

            <form action="{{ route('running-timer-session.update') }}" method="POST" data-turbo-frame="_top">
                @csrf
                @method('PUT')
                <input type="hidden" name="time_entry_id" value="{{ $runningTimer->id }}">

                <div class="grid gap-3 lg:grid-cols-3">
                    <div class="min-w-0">
                        <label for="edit-timer-session-client-name" class="mb-1 block text-sm font-medium text-gray-700">{{ __('Client') }}</label>
                        <x-form.search-clients
                            searchId="edit-timer-session"
                            :client="$runningTimer->client"
                        />
                        <x-form.error for="client_id" />
                    </div>

                    <div class="min-w-0">
                        <label for="edit-timer-session-project-name" class="mb-1 block text-sm font-medium text-gray-700">{{ __('Project') }}</label>
                        <x-form.search-projects
                            searchId="edit-timer-session"
                            :project="$runningTimer->project"
                        />
                        <x-form.error for="project_id" />
                    </div>

                    <div class="min-w-0">
                        <label for="start_time" class="mb-1 block text-sm font-medium text-gray-700">{{ __('Start time') }}</label>
                        <input
                            type="datetime-local"
                            id="start_time"
                            name="start_time"
                            value="{{ old('start_time', $runningTimer->start_time->format('Y-m-d\TH:i')) }}"
                            max="{{ now()->format('Y-m-d\TH:i') }}"
                            class="input-field w-full @error('start_time') border-red-500 @enderror"
                            required
                        >
                        <x-form.error for="start_time" />
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-end gap-2 border-t border-[var(--color-border)] pt-2">
                    <a href="{{ route('dashboard') }}" data-turbo-frame="timer-widget" class="inline-flex min-h-11 items-center px-2 text-sm text-gray-700 underline underline-offset-4">
                        {{ __('Discard changes') }}
                    </a>
                    <button type="submit" class="btn-timer-edit inline-flex min-h-11 items-center justify-center rounded-lg px-4 py-2.5 text-sm">
                        {{ __('Save changes') }}
                    </button>
                </div>
            </form>
    </section>
</turbo-frame>
