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
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M8 5v14l11-7z"/>
                                </svg>
                                {{ __('Start Timer') }}
                            </button>
                        </div>

                        <x-form.error for="client_id" />
                        <x-form.error for="project_id" />
                    </form>
                </section>
            </turbo-frame>
        @endif

        @if($retainerBalances->isNotEmpty())
            <section id="retainer-overview" class="rounded-xl border border-[var(--color-border)] bg-white p-4" aria-labelledby="retainer-heading">
                <div class="mb-2 flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="retainer-heading" class="text-sm font-semibold text-gray-900">{{ __('Retainers') }}</h2>
                    <a class="text-sm underline" href="{{ route('retainers.index') }}">{{ __('View all retainers') }}</a>
                </div>
                <ul class="space-y-2 text-sm">
                    @foreach($retainerBalances as $balance)
                        <li><x-retainer-summary :balance="$balance" /></li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="border-b border-[var(--color-border)] pb-5">
            <h2 class="mb-3 text-sm font-semibold text-gray-900">{{ __('This week') }}</h2>
            <dl class="grid grid-cols-2 divide-x divide-[var(--color-border)]">
                <x-dashboard.weekly-hours :metrics="$weeklyMetrics" />
                <x-dashboard.weekly-earnings :metrics="$weeklyMetrics" />
            </dl>
        </section>

        @include('dashboard.recent-entries', ['recentEntries' => $recentEntries])
    </div>
</x-layouts.app>
