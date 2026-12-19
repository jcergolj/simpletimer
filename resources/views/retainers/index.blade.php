<x-layouts.app :title="__('Retainers')">
    <div class="mx-auto flex max-w-5xl flex-col gap-6">
        <header>
            <h1 class="text-3xl font-semibold tracking-tight text-gray-900">{{ __('Retainers') }}</h1>
            <p class="mt-2 text-sm">{{ __('Allowances reset each calendar month. Unused hours do not carry over.') }}</p>
            <p class="mt-2 text-sm text-gray-600">
                {{ __('Resets use :timezone', ['timezone' => $retainerTimezone]) }}
                <span aria-hidden="true"> · </span>
                <a class="underline underline-offset-4" href="{{ route('settings.preferences.edit') }}#retainer-timezone"
                   aria-label="{{ __('Change retainer reset timezone') }}">{{ __('Change') }}</a>
            </p>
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
                <ul class="mt-4 divide-y divide-[var(--color-border)] border-t border-[var(--color-border)]">
                    @foreach($balances as $balance)
                        <li class="py-4">
                            <x-retainer-summary :balance="$balance">
                                <x-slot:actions>
                                    <x-form.button.edit :href="route('clients.edit', $balance->client)"
                                                        :label="__('Edit client')"
                                                        :aria-label="__('Edit client :client', ['client' => $balance->client->name])" />
                                </x-slot:actions>
                            </x-retainer-summary>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

    </div>
</x-layouts.app>
