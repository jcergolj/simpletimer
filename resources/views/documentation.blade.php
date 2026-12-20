<x-dynamic-component
    :component="auth()->check() ? 'layouts.app' : 'layouts.marketing'"
    :title="__('Documentation')"
    :description="__('Learn to track time, manage clients and monthly retainers, and export reports in SimpleTimer.')"
    :canonical="route('documentation')"
>
    @php
        $chapters = [
            'first-timer' => __('Start your first timer'),
            'recent-entries' => __('Recent time entries'),
            'running-timer' => __('Edit or delete a running timer'),
            'clients' => __('Clients'),
            'retainers' => __('Monthly retainers'),
            'projects' => __('Projects'),
            'time-entries' => __('Time entries'),
            'reports' => __('Reports'),
            'preferences' => __('Hourly rate and date format'),
        ];
    @endphp

    <div @class(['mx-auto grid max-w-5xl gap-6 lg:grid-cols-[14rem_minmax(0,1fr)] lg:gap-8', 'px-4 py-8 sm:px-6' => auth()->guest()])>
        <h1 class="text-3xl font-semibold tracking-tight text-gray-900 lg:col-span-2">{{ __('Documentation') }}</h1>

        <nav aria-labelledby="chapters-heading" class="self-start rounded-xl border border-[var(--color-border)] bg-white p-4 lg:sticky lg:top-20">
            <h2 id="chapters-heading" class="font-semibold text-gray-900">{{ __('Chapters') }}</h2>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm text-gray-700">
                @foreach ($chapters as $id => $title)
                    <li><a href="#{{ $id }}" class="underline underline-offset-4">{{ $title }}</a></li>
                @endforeach
            </ol>
        </nav>

        <article class="min-w-0 space-y-8">
            <x-documentation.chapter id="first-timer" :title="$chapters['first-timer']">
                <ol class="list-decimal space-y-2 pl-5">
                    <li><strong>{{ __('Select a client.') }}</strong> {{ __('On the Dashboard, type a client name. Select a match or choose Create Client, fill in the details, and save.') }}</li>
                    <li><strong>{{ __('Select a project (optional).') }}</strong> {{ __('Type a project name. Select a match or choose Create Project to add one for the selected client.') }}</li>
                    <li><strong>{{ __('Click Start Timer.') }}</strong></li>
                    <li><strong>{{ __('Click Stop Timer.') }}</strong> {{ __('This saves the time entry.') }}</li>
                </ol>
                <x-documentation.demo file="add-client-project-and-start-timer" :label="__('Watch: Add a client and project, then start a timer')" :alt="__('Create Harbor Studio and its Website updates project on the Dashboard, then click Start Timer.')" height="672" />
                <x-documentation.demo file="start-and-stop-timer" :label="__('Watch: Start and stop a timer')" :alt="__('Start a timer for a client project, then stop it to save the entry.')" height="672" />
            </x-documentation.chapter>

            <x-documentation.chapter id="recent-entries" :title="$chapters['recent-entries']">
                <p>{{ __('The Dashboard shows up to five recent entries.') }}</p>
                <ul class="list-disc space-y-2 pl-5">
                    <li><strong>{{ __('Start') }}</strong> {{ __('begins a new timer with the same client and project.') }}</li>
                    <li><strong>{{ __('Edit or Delete') }}</strong> {{ __('lets you correct or remove an entry.') }}</li>
                    <li><strong>{{ __('View all entries') }}</strong> {{ __('opens the full list.') }}</li>
                </ul>
                <x-documentation.demo file="restart-timer-from-recent-entries" :label="__('Watch: Start again from a recent entry')" :alt="__('Click Start on a recent entry to begin a new session for the same client and project.')" height="672" />
            </x-documentation.chapter>

            <x-documentation.chapter id="running-timer" :title="$chapters['running-timer']">
                <ul class="list-disc space-y-2 pl-5">
                    <li><strong>{{ __('Edit the timer:') }}</strong> {{ __('Under Session in progress, click Edit, change the client, project, or start time, then click Save changes.') }}</li>
                    <li><strong>{{ __('Discard the timer:') }}</strong> {{ __('Click Cancel and confirm.') }}</li>
                    <li><strong>{{ __('Keep the time entry:') }}</strong> {{ __('Click Stop Timer.') }}</li>
                </ul>
                <img src="{{ asset('screenshots/running-timer.png?v=2') }}" alt="{{ __('Running timer with Stop Timer, Edit, and Cancel controls') }}" class="w-full rounded-xl border border-[var(--color-border)]" loading="lazy" width="1280" height="950">
            </x-documentation.chapter>

            <x-documentation.chapter id="clients" :title="$chapters['clients']">
                <ul class="list-disc space-y-2 pl-5">
                    <li><strong>{{ __('Find a client:') }}</strong> {{ __('Open Clients to browse or search by name.') }}</li>
                    <li><strong>{{ __('Add or edit a client:') }}</strong> {{ __('Click Add Client or Edit, enter the details, and save.') }}</li>
                    <li><strong>{{ __('Delete a client:') }}</strong> {{ __('Click Delete and confirm. This also deletes its projects and associated time entries.') }}</li>
                </ul>
                <img src="{{ asset('screenshots/clients.webp') }}" alt="{{ __('Client list with Add Client, Edit, and Delete controls') }}" class="w-full rounded-xl border border-[var(--color-border)]" loading="lazy" width="1280" height="665">
            </x-documentation.chapter>

            <x-documentation.chapter id="retainers" :title="$chapters['retainers']">
                <p><strong>{{ __('Add a retainer for a new client.') }}</strong> {{ __('Go to Clients → Add Client. Under Retainer settings, enter Monthly allowance (hours), then select Create Client. Enter 10.5 for 10h 30m, or leave it blank for no retainer.') }}</p>
                <x-documentation.demo file="add-client-retainer" :label="__('Watch: Add a new client with a retainer')" :alt="__('Create a client and set a monthly allowance of 10.5 hours.')" height="760" />
                <p><strong>{{ __('Convert an existing client.') }}</strong> {{ __('In Clients, choose Edit next to the client. Enter the monthly allowance under Retainer settings, then select Update Client. The client keeps their projects and time entries. Completed work already logged for this month counts toward the allowance.') }}</p>
                <x-documentation.demo file="convert-client-to-retainer" :label="__('Watch: Convert an existing client to a retainer')" :alt="__('Edit an existing client, set a 10-hour monthly allowance, and enable overage billing.')" height="760" />
                <p><strong>{{ __('Choose whether to bill extra time.') }}</strong> {{ __('Bill overage at the hourly rate is off by default and requires a positive monthly allowance. Reports and CSV exports include all tracked hours but exclude hours covered by the allowance from earnings. For a 10-hour allowance with 12 hours worked, earnings include only the 2 extra hours if overage billing is enabled and an hourly rate applies.') }}</p>
                <p>{{ __('Reports use the client’s current retainer settings, including when you report on past months. Export any historical billing reports you need before changing an existing client’s settings.') }}</p>
                <p><strong>{{ __('Check the balance.') }}</strong> {{ __('See Hours left in Clients or View all retainers on the Dashboard. Green means above 25% left, orange means 25% or less, and red means no hours left or over allowance.') }}</p>
                <img src="{{ asset('screenshots/retainers-dashboard.webp') }}" alt="{{ __('Dashboard retainer card with red, orange, and green balances') }}" class="w-full max-w-[417px] rounded-xl border border-[var(--color-border)]" loading="lazy" width="417" height="395">
                <x-documentation.demo file="check-retainer-balances" :label="__('Watch: Check retainer balances')" :alt="__('Open View all retainers from the Dashboard to see each client’s hours left.')" height="672" />
                <p>{{ __('Only completed time counts. Hours reset monthly with no rollover. Change the reset timezone in Settings → Preferences.') }}</p>
            </x-documentation.chapter>

            <x-documentation.chapter id="projects" :title="$chapters['projects']">
                <ul class="list-disc space-y-2 pl-5">
                    <li><strong>{{ __('Find a project:') }}</strong> {{ __('Open Projects to browse or search by project or client name.') }}</li>
                    <li><strong>{{ __('Add or edit a project:') }}</strong> {{ __('Click Add Project or Edit, fill in the project details, choose a client, and save.') }}</li>
                    <li><strong>{{ __('Delete a project:') }}</strong> {{ __('Click Delete and confirm. This also deletes its time entries.') }}</li>
                </ul>
                <img src="{{ asset('screenshots/projects.webp') }}" alt="{{ __('Project list with Add Project, Edit, and Delete controls') }}" class="w-full rounded-xl border border-[var(--color-border)]" loading="lazy" width="1280" height="665">
            </x-documentation.chapter>

            <x-documentation.chapter id="time-entries" :title="$chapters['time-entries']">
                <ul class="list-disc space-y-2 pl-5">
                    <li><strong>{{ __('Find an entry:') }}</strong> {{ __('Open Time Entries to browse or filter by client, project, or date.') }}</li>
                    <li><strong>{{ __('Add an entry:') }}</strong> {{ __('Click Add Manual Entry, enter the start and end times, and save.') }}</li>
                    <li><strong>{{ __('Edit or delete an entry:') }}</strong> {{ __('Click Edit to make a correction, or click Delete and confirm to remove it.') }}</li>
                </ul>
                <img src="{{ asset('screenshots/time-entries.webp') }}" alt="{{ __('Time entry filters, manual entry button, and edit and delete controls') }}" class="w-full rounded-xl border border-[var(--color-border)]" loading="lazy" width="1280" height="835">
            </x-documentation.chapter>

            <x-documentation.chapter id="reports" :title="$chapters['reports']">
                <ol class="list-decimal space-y-2 pl-5">
                    <li><strong>{{ __('Choose filters.') }}</strong> {{ __('Open Reports and choose a date range and any client or project filters.') }}</li>
                    <li><strong>{{ __('Click Generate.') }}</strong> {{ __('Review hours, earnings, and the entries behind them.') }}</li>
                    <li><strong>{{ __('Click Export CSV.') }}</strong> {{ __('This downloads the filtered results.') }}</li>
                </ol>
                <p>{{ __('To correct a report, edit the time entries it uses and generate it again.') }}</p>
                <x-documentation.demo file="filter-and-export-report" :label="__('Watch: Filter a report and find Export CSV')" :alt="__('Choose a client and date range, generate the report, and find the Export CSV button.')" height="800" />
            </x-documentation.chapter>

            <x-documentation.chapter id="preferences" :title="$chapters['preferences']">
                <ol class="list-decimal space-y-2 pl-5">
                    <li><strong>{{ __('Open Preferences.') }}</strong> {{ __('Click your profile in the top navigation, then choose Preferences.') }}</li>
                    <li><strong>{{ __('Choose a Date Format and Time Format.') }}</strong> {{ __('These change how dates and times are displayed.') }}</li>
                    <li><strong>{{ __('Set your Default Hourly Rate.') }}</strong> {{ __('Enter an amount and select a currency. A rate set on a time entry takes priority over a project rate, which takes priority over a client rate. Your default applies when none is set.') }}</li>
                    <li><strong>{{ __('Click Save Changes.') }}</strong></li>
                </ol>
                <img src="{{ asset('screenshots/preferences.webp') }}" alt="{{ __('Preferences for date format, time format, and default hourly rate') }}" class="w-full rounded-xl border border-[var(--color-border)]" loading="lazy" width="1280" height="810">
            </x-documentation.chapter>
        </article>
    </div>
</x-dynamic-component>
