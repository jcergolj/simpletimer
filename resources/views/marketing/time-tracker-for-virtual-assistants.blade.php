<x-layouts.marketing
    title="Time Tracking for Virtual Assistants | SimpleTimer"
    description="Simple time tracking for independent virtual assistants managing direct clients. Switch clients, track short tasks, apply rates, and export client-ready reports."
    :canonical="route('marketing.time-tracker-for-virtual-assistants')"
>
    @php
        $trialUrl = route('register', ['utm_source' => 'va_landing', 'utm_campaign' => 'va_landing']);
    @endphp

    <section class="border-b border-[var(--color-border)] py-12 sm:py-18 lg:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
            <div class="lg:col-span-7">
                <p class="mb-5 flex items-center gap-2 text-sm font-semibold text-[var(--color-primary-hover)]">
                    <span class="accent-dot"></span>
                    {{ __('For independent virtual assistants') }}
                </p>
                <h1 class="font-display text-4xl leading-[1.1] tracking-tight text-[var(--color-text)] sm:text-5xl lg:text-6xl">
                    {{ __('Time tracking for virtual assistants with multiple direct clients') }}
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-relaxed text-[var(--color-text-secondary)] sm:mt-8 sm:text-xl">
                    {{ __('Keep short client tasks accounted for without turning your workday into admin. Start, switch, and stop timers with enough detail to make your next report easy.') }}
                </p>
                <div class="mt-6 rounded-xl border border-[var(--color-border)] bg-white p-4 sm:mt-8 sm:p-5">
                    <p class="font-semibold text-[var(--color-text)]">{{ __('Best for solo VAs who choose their own tools and bill hourly or track prepaid client hours.') }}</p>
                </div>
                <div class="mt-6 flex flex-col gap-3 sm:mt-8 sm:flex-row sm:gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" data-landing-event="va-dashboard" class="btn-primary inline-flex items-center justify-center rounded-xl px-7 py-4 font-semibold">{{ __('Go to your dashboard') }}</a>
                    @else
                        <a href="{{ $trialUrl }}" data-landing-event="va-trial-start" class="btn-primary inline-flex items-center justify-center rounded-xl px-7 py-4 font-semibold">{{ __('Try it on your next client workday') }}</a>
                    @endauth
                    <a href="#fit" data-landing-event="va-fit-check" class="btn-secondary inline-flex items-center justify-center rounded-xl px-7 py-4 font-semibold">{{ __('See if it fits your workflow') }}</a>
                </div>
                <p class="mt-3 text-sm text-[var(--color-text-muted)] sm:mt-4">{{ __('60-day trial. Then €59/year for the managed version.') }}</p>
            </div>
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-[var(--color-border)] bg-white p-5 shadow-sm">
                    <div class="mb-4 flex items-center justify-between border-b border-[var(--color-border-light)] pb-4">
                        <span class="font-display text-lg text-[var(--color-text)]">{{ __('Today') }}</span>
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">{{ __('Tracking') }}</span>
                    </div>
                    <div class="space-y-3">
                        @foreach ([['Northstar VA support', 'Inbox and calendar', '01:18:42'], ['Mira Studio', 'Content scheduling', '00:42:16'], ['Oak & Pine', 'Weekly admin', '00:27:09']] as $entry)
                            <div class="rounded-2xl bg-[var(--color-bg)] p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold text-[var(--color-text)]">{{ $entry[0] }}</p>
                                        <p class="mt-1 text-sm text-[var(--color-text-secondary)]">{{ $entry[1] }}</p>
                                    </div>
                                    <span class="font-mono text-sm text-[var(--color-primary)]">{{ $entry[2] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-5 text-center text-sm text-[var(--color-text-muted)]">{{ __('Switch clients without losing the thread.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="bg-[var(--color-surface)] py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-[var(--color-primary)]">{{ __('A smaller tool for a specific job') }}</p>
                <h2 class="mt-3 text-3xl font-display text-[var(--color-text)] sm:text-4xl">{{ __('The details that matter when client work comes in small pieces') }}</h2>
            </div>
            <div class="mt-12 grid gap-6 md:grid-cols-2">
                @foreach ([
                    ['01', 'Switch recent clients quickly', 'Keep active clients and projects close at hand, so a quick change of task does not become a memory test.'],
                    ['02', 'Track short tasks accurately', 'Start and stop focused work, or add time manually when a small task is already finished.'],
                    ['03', 'Keep prepaid hours in view', 'Give each client a monthly allowance so inbox work, scheduling, and website updates can all count toward the same balance.'],
                    ['04', 'Send a useful report', 'Filter your work and export client-ready CSV or PDF reports for the next review or billing step.'],
                ] as $feature)
                    <article class="rounded-2xl border-2 border-[var(--color-border-light)] bg-[var(--color-bg)] p-7">
                        <span class="font-mono text-sm text-[var(--color-primary)]">{{ $feature[0] }}</span>
                        <h3 class="mt-5 text-2xl font-display text-[var(--color-text)]">{{ __($feature[1]) }}</h3>
                        <p class="mt-3 leading-relaxed text-[var(--color-text-secondary)]">{{ __($feature[2]) }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="see-it" class="bg-[var(--color-bg)] py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <p class="text-sm font-semibold uppercase tracking-wider text-[var(--color-primary)]">{{ __('See the workflow') }}</p>
                <h2 class="mt-3 text-3xl font-display text-[var(--color-text)] sm:text-4xl">{{ __('Track the task, check the balance, share the work') }}</h2>
                <p class="mt-4 text-lg leading-relaxed text-[var(--color-text-secondary)]">{{ __('Log work by client and project, then see who is running low before you take on the next request.') }}</p>
            </div>

            <div class="mt-12 grid gap-8 lg:grid-cols-2">
                <figure class="overflow-hidden rounded-3xl border-2 border-[var(--color-border)] bg-[var(--color-surface)] shadow-lg">
                    <img src="{{ asset('screenshots/running-timer.png?v=2') }}" alt="SimpleTimer running timer for a client task" class="marketing-screenshot" loading="lazy" width="1280" height="950">
                    <figcaption class="p-6">
                        <h3 class="text-xl font-display text-[var(--color-text)]">{{ __('Track the task in one click') }}</h3>
                        <p class="mt-2 text-[var(--color-text-secondary)]">{{ __('Start or stop a timer for the client and project you are working on.') }}</p>
                    </figcaption>
                </figure>
                <figure class="overflow-hidden rounded-3xl border-2 border-[var(--color-border)] bg-[var(--color-surface)] shadow-lg">
                    <img src="{{ asset('screenshots/retainers-dashboard.webp') }}" alt="SimpleTimer retainer balances showing hours left and clients over their allowance" class="marketing-screenshot" loading="lazy" width="700" height="450">
                    <figcaption class="p-6">
                        <h3 class="text-xl font-display text-[var(--color-text)]">{{ __('Know what’s left before saying yes') }}</h3>
                        <p class="mt-2 text-[var(--color-text-secondary)]">{{ __('If a client has 2 hours left and the next task needs 3, you can ask for approval for the extra hour or agree to move the task to next month.') }}</p>
                        <a href="{{ route('blog.show', 'what-to-say-when-prepaid-hours-run-low') }}" class="mt-3 inline-block font-semibold underline underline-offset-4">{{ __('See a copyable client email') }}</a>
                    </figcaption>
                </figure>
            </div>

            <div class="mt-8 grid items-center gap-8 rounded-3xl border-2 border-[var(--color-border)] bg-[var(--color-surface)] p-6 lg:grid-cols-2 lg:p-8">
                <div>
                    <img src="{{ asset('screenshots/reports.png?v=2') }}" alt="SimpleTimer client report with export options" class="marketing-screenshot rounded-2xl" loading="lazy" width="1280" height="1000">
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-[var(--color-primary)]">{{ __('Reports') }}</p>
                    <h3 class="mt-3 text-3xl font-display text-[var(--color-text)]">{{ __('Give clients a clear record of the work') }}</h3>
                    <p class="mt-4 leading-relaxed text-[var(--color-text-secondary)]">{{ __('Filter the period, client, or project, then export a CSV or PDF for the next step in your existing workflow.') }}</p>
                    <a href="https://www.youtube.com/watch?v=iAdK0C3ZuuM" target="_blank" rel="noopener noreferrer" data-landing-event="va-demo-video" class="btn-secondary mt-6 inline-flex items-center rounded-xl px-6 py-3 font-semibold">{{ __('Watch the 30-second demo') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[var(--color-bg)] py-20 lg:py-24">
        <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <h2 class="text-3xl font-display text-[var(--color-text)] sm:text-4xl">{{ __('Your timer is a work log, not a monitoring system') }}</h2>
                <p class="mt-5 text-lg leading-relaxed text-[var(--color-text-secondary)]">{{ __('SimpleTimer records the time and project details you choose to track. It does not require screenshots, activity scores, or surveillance to make a client report.') }}</p>
            </div>
            <div class="rounded-3xl bg-[var(--color-surface)] p-8">
                <ul class="space-y-4 text-[var(--color-text)]">
                    @foreach (['No screenshots', 'No mouse or keyboard monitoring', 'No activity score', 'You decide what to record and export'] as $point)
                        <li class="flex items-center gap-3"><x-icons.check class="h-5 w-5 flex-shrink-0 text-green-600" /> <span>{{ __($point) }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section id="pricing" class="bg-[var(--color-surface)] py-20 lg:py-24">
        <div class="mx-auto max-w-5xl px-6 lg:px-8">
            <div class="rounded-3xl border-2 border-[var(--color-primary)] bg-[var(--color-bg)] p-6 text-center sm:p-12">
                <p class="text-sm font-semibold uppercase tracking-wider text-[var(--color-primary)]">{{ __('One plan for the managed app') }}</p>
                <h2 class="mt-3 text-4xl font-display text-[var(--color-text)]">€59<span class="text-xl text-[var(--color-text-secondary)]">/{{ __('year') }}</span></h2>
                <p class="mx-auto mt-4 max-w-xl text-lg text-[var(--color-text-secondary)]">{{ __('Try the full managed version for 60 days. Use it during real client work before deciding whether it earns its place in your toolkit.') }}</p>
                <a href="{{ $trialUrl }}" data-landing-event="va-pricing-trial-start" class="btn-primary mt-8 inline-flex rounded-xl px-8 py-4 font-semibold">{{ __('Try it on your next client workday') }}</a>
            </div>
        </div>
    </section>

    <section id="fit" class="bg-[var(--color-bg)] py-20 lg:py-24">
        <div class="mx-auto max-w-4xl px-6 lg:px-8">
            <h2 class="text-3xl font-display text-[var(--color-text)] sm:text-4xl">{{ __('A clear fit, and a clear boundary') }}</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl bg-green-50 p-7">
                    <h3 class="text-xl font-display text-green-900">{{ __('A good fit if you...') }}</h3>
                    <ul class="mt-4 space-y-3 text-green-900">
                        <li>• {{ __('Work solo and choose your own tools') }}</li>
                        <li>• {{ __('Bill hourly or track prepaid client hours') }}</li>
                        <li>• {{ __('Need client/project totals and exportable reports') }}</li>
                    </ul>
                </div>
                <div class="rounded-2xl bg-orange-50 p-7">
                    <h3 class="text-xl font-display text-orange-900">{{ __('Not trying to be...') }}</h3>
                    <p class="mt-4 leading-relaxed text-orange-900">{{ __('SimpleTimer tracks time and prepaid balances. It does not manage invoices, client relationships, payments, or approvals.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-[var(--color-border)] bg-white py-12 sm:py-20">
        <div class="mx-auto max-w-3xl px-6 text-center lg:px-8">
            <h2 class="font-display text-3xl text-[var(--color-text)] sm:text-4xl">{{ __('Make your next client workday easier to account for') }}</h2>
            <p class="mt-4 text-lg text-[var(--color-text-secondary)]">{{ __('Start with one client, one project, and one real workday. The useful test is whether you come back to it.') }}</p>
            <a href="{{ $trialUrl }}" data-landing-event="va-final-trial-start" class="btn-primary mt-8 inline-flex rounded-xl px-8 py-4 font-semibold">{{ __('Try it on your next client workday') }}</a>
        </div>
    </section>
</x-layouts.marketing>
