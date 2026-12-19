<turbo-frame id="timer-widget" class="contents">
    <section class="rounded-xl border border-[var(--color-border)] bg-white p-4 sm:p-6"
             data-controller="timer keyboard-shortcuts"
             data-timer-running-value="true"
             data-timer-start-time-value="{{ $runningTimer->start_time->timestamp }}">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="text-sm font-semibold text-gray-700">{{ __('Session in progress') }}</h2>
            <kbd class="hidden text-xs text-gray-600 sm:inline">Ctrl+Shift+T</kbd>
        </div>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="text-4xl font-semibold tracking-tight tabular-nums text-gray-900 sm:text-5xl" data-timer-target="display">00:00:00</div>
                <p class="mt-1 break-words text-sm text-gray-600">
                    {{ collect([$runningTimer->client?->name, $runningTimer->project?->name])->filter()->implode(' · ') ?: __('No client or project assigned') }}
                </p>
            </div>

            <a href="{{ route('running-timer-session.completion', ['time_entry_id' => $runningTimer->id]) }}"
               data-turbo-method="post"
               data-turbo-frame="_top"
               class="btn-timer-stop inline-flex min-h-11 items-center gap-2 rounded-lg px-4 py-2.5"
               data-keyboard-shortcuts-target="stopButton"
               title="{{ __('Stop Timer') }} (Ctrl+Shift+T)">
                <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="6" y="6" width="12" height="12" rx="1"></rect>
                </svg>
                <span class="leading-none">{{ __('Stop Timer') }}</span>
            </a>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-4 border-t border-base-300 pt-3 text-sm">
            <a href="{{ route('running-timer-session.edit', ['time_entry_id' => $runningTimer->id]) }}"
               data-turbo-frame="timer-widget"
               class="text-gray-700 underline underline-offset-4">
                {{ __('Edit') }}
            </a>

            <form action="{{ route('running-timer-session.destroy') }}" method="POST" data-turbo-frame="_top">
                @csrf
                @method('DELETE')
                <input type="hidden" name="time_entry_id" value="{{ $runningTimer->id }}">
                <button type="submit"
                        class="cursor-pointer text-red-700 underline underline-offset-4"
                        data-keyboard-shortcuts-target="cancelButton"
                        onclick="return confirm('{{ __('Are you sure you want to cancel this timer? All progress will be lost.') }}')">
                    {{ __('Cancel') }}
                </button>
            </form>
        </div>
    </section>
</turbo-frame>
