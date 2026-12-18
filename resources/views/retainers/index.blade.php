<x-layouts.app :title="__('Retainers')">
    <div class="mx-auto flex max-w-5xl flex-col gap-6">
        <header>
            <h1 class="text-3xl font-semibold tracking-tight text-gray-900">{{ __('Retainers') }}</h1>
            <p class="mt-2 text-sm">{{ __('Allowances reset each calendar month. Unused hours do not carry over.') }}</p>
            <p class="mt-2 text-sm">
                {{ __('Enable or change a monthly retainer on the client form.') }}
                <a class="underline" href="{{ route('clients.index') }}">{{ __('Manage clients') }}</a>
            </p>
        </header>

        <section class="card p-4 sm:p-6" aria-labelledby="active-retainers-heading">
            <h2 id="active-retainers-heading" class="text-lg font-semibold">{{ __('Active retainers') }}</h2>
            @if($balances->isEmpty())
                <p class="mt-2 text-sm">{{ __('No retainers set up yet.') }}</p>
            @else
                <ul class="mt-2 divide-y divide-[var(--color-border)]">
                    @foreach($balances as $balance)
                        <li class="flex flex-wrap items-baseline justify-between gap-2 py-3">
                            <div><x-retainer-summary :balance="$balance" /></div>
                            <a class="text-sm underline" href="{{ route('clients.edit', $balance->client) }}">
                                {{ __('Edit client') }}<span class="sr-only"> {{ __(':client', ['client' => $balance->client->name]) }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card p-4 sm:p-6" aria-labelledby="retainer-settings-heading">
            <h2 id="retainer-settings-heading" class="text-lg font-semibold">{{ __('Retainer settings') }}</h2>
            <form class="mt-2 space-y-4" action="{{ route('retainers.timezone.update') }}" method="post">
                @csrf
                @method('put')
                <div>
                    <label class="mb-2 block text-sm font-medium" for="retainer_timezone">{{ __('Reset timezone') }}</label>
                    <select class="input w-full max-w-sm" id="retainer_timezone" name="retainer_timezone" aria-describedby="retainer-timezone-help">
                        <option value="">{{ __('Installation default (:timezone)', ['timezone' => $defaultTimezone]) }}</option>
                        @foreach($timezoneOptions as $timezone)
                            <option value="{{ $timezone }}" @selected(old('retainer_timezone', $retainerTimezone) === $timezone)>{{ $timezone }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-sm" id="retainer-timezone-help">{{ __('This timezone only affects retainer month boundaries.') }}</p>
                    <x-form.error for="retainer_timezone" />
                </div>
                <x-form.button.primary type="submit">{{ __('Save timezone') }}</x-form.button.primary>
            </form>
        </section>
    </div>
</x-layouts.app>
