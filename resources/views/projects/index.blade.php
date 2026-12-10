<x-layouts.app :title="__('Projects')">
    <div class="space-y-6">
        <!-- Page Header -->
        <x-page-header title="Projects" subtitle="Manage your projects and track time" />

        <!-- Search Filter -->
        <div class="card card-padded">
            <form method="GET" action="{{ route('projects.index') }}">
                <div class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <label class="label" for="project-search">{{ __('Search projects') }}</label>
                        <input type="text"
                               id="project-search"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="{{ __('Enter project name or client name...') }}"
                               class="input-field">
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-end space-y-2 sm:space-y-0 sm:space-x-3">
                        <x-icon-button>
                            <x-slot:icon>
                                <svg class="icon-md" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </x-slot:icon>
                            {{ __('Search') }}
                        </x-icon-button>
                        @if(request('search'))
                            <a href="{{ route('projects.index') }}" class="btn-link">
                                {{ __('Clear') }}
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Add Project Section -->
        <div class="card card-padded">
            <turbo-frame id="project-create-form">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
                    <div>
                        <h2 class="card-heading">{{ __('Add New Project') }}</h2>
                        <p class="card-description">{{ __('Create a new project and organize your work') }}</p>
                    </div>
                    <x-icon-link :href="route('projects.create')">
                        {{ __('Add Project') }}
                    </x-icon-link>
                </div>
            </turbo-frame>
        </div>

        <!-- Projects List -->
        <turbo-frame id="projects-lists">
            @include('turbo::projects.list', ['projects' => $projects])
        </turbo-frame>
    </div>
</x-layouts.app>
