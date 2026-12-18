<x-layouts.app :title="__('Create New Client')">
    <div class="mx-auto max-w-2xl">
        <x-settings.back-link route="clients.index" text="Back to Clients" />

        <div class="card p-4 sm:p-6">
            @include('turbo::clients.create', ['standalone' => true])
        </div>
    </div>
</x-layouts.app>
