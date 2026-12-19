<x-layouts.app :title="__('Time Tracking Dashboard')">
    <div class="mx-auto flex max-w-5xl flex-col gap-8">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900">{{ __('Dashboard') }}</h1>

        @if($runningTimer)
            @include('turbo::timer-sessions.running', ['runningTimer' => $runningTimer])
        @else
            <turbo-frame id="timer-widget" class="contents">
                <section class="rounded-xl border border-[var(--color-border)] bg-white p-4 sm:p-6" data-controller="keyboard-shortcuts">
                    <div class="mb-3 flex items-baseline justify-between gap-3">
                        <h2 class="text-lg font-semibold text-gray-900">{{ __('Track time') }}</h2>
                        <kbd class="hidden text-xs text-gray-600 sm:inline">Ctrl+Shift+S</kbd>
                    </div>
                    <form action="{{ route('running-timer-session.store') }}" method="POST" data-turbo-frame="_top">
                        @csrf

                        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-start">
                            <x-form.search-clients :client="$lastEntry?->client" />
                            <x-form.search-projects :project="$lastEntry?->project" />

                            <button type="submit" class="btn-timer-start inline-flex min-h-11 items-center justify-center gap-2 rounded-lg px-4 py-2.5 sm:justify-self-start" data-keyboard-shortcuts-target="startButton" title="{{ __('Start Timer') }} (Ctrl+Shift+S)">
                                <svg class="h-5 w-5 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                <span class="leading-none">{{ __('Start Timer') }}</span>
                            </button>
                        </div>

                        <x-form.error for="client_id" />
                        <x-form.error for="project_id" />
                    </form>
                </section>
            </turbo-frame>
        @endif

        <div @class(['grid items-start gap-5 lg:gap-6', 'lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]' => $retainerBalances->isNotEmpty()])>
            <div class="min-w-0 space-y-6 rounded-xl border border-[var(--color-border)] bg-white p-4 sm:p-6">
                <section aria-labelledby="weekly-summary-heading">
                    <h2 id="weekly-summary-heading" class="text-base font-semibold text-gray-900">{{ __('This week') }}</h2>
                    <dl class="mt-4 grid grid-cols-2 gap-3 sm:gap-4">
                        <x-dashboard.weekly-hours :metrics="$weeklyMetrics" />
                        <x-dashboard.weekly-earnings :metrics="$weeklyMetrics" />
                    </dl>
                </section>

                @include('dashboard.recent-entries', ['compact' => $retainerBalances->isNotEmpty()])
            </div>

            @if($retainerBalances->isNotEmpty())
                <section id="retainer-overview" class="min-w-0 rounded-xl border border-[var(--color-border)] bg-white p-4 sm:p-6" aria-labelledby="retainer-heading">
                    <div class="flex flex-wrap items-start justify-between gap-x-3 gap-y-2">
                        <div>
                            <h2 id="retainer-heading" class="text-base font-semibold text-gray-900">{{ __('Retainers') }}</h2>
                            <p class="mt-1 text-xs text-gray-600">{{ __('Fewest hours left first') }}</p>
                        </div>
                        <a class="text-sm font-medium underline underline-offset-4" href="{{ route('retainers.index') }}">{{ __('View all retainers') }}</a>
                    </div>
                    <ul class="mt-4 divide-y divide-[var(--color-border)] border-t border-[var(--color-border)] text-sm">
                        @foreach($retainerBalances as $balance)
                            <li>
                                <a class="group block py-4" href="{{ route('clients.edit', $balance->client) }}">
                                    <x-retainer-summary :balance="$balance" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</x-layouts.app>
