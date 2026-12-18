@props(['transitions' => true, 'scalable' => false, 'title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', [
            'transitions' => $transitions,
            'scalable' => $scalable,
            'title' => $title,
        ])

        <meta name="turbo-refresh-method" content="morph">
        <meta name="turbo-refresh-scroll" content="preserve">

        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    <body @class(["app-ui min-h-screen", "hotwire-native" => Turbo::isHotwireNativeVisit()]) data-controller="session-recovery" data-session-recovery-session-lifetime-value="{{ config('session.lifetime') }}" style="background: var(--color-bg);">
        <nav class="app-nav sticky top-0 z-50">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Left side - Logo and main navigation -->
                    <div class="flex items-center">
                        <!-- Logo -->
                        <a href="{{ route('dashboard') }}" class="flex items-center mr-8">
                            <x-app-logo variant="light" />
                        </a>

                        <!-- Desktop Navigation -->
                        <div class="hidden space-x-1 lg:flex">
                            <x-navbar.nav-item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')">
                                {{ __('Dashboard') }}
                            </x-navbar.nav-item>
                            <x-navbar.nav-item icon="user-group" :href="route('clients.index')" :current="request()->routeIs('clients.*')">
                                {{ __('Clients') }}
                            </x-navbar.nav-item>
                            <x-navbar.nav-item icon="briefcase" :href="route('projects.index')" :current="request()->routeIs('projects.*')">
                                {{ __('Projects') }}
                            </x-navbar.nav-item>
                            <x-navbar.nav-item icon="clock" :href="route('time-entries.index')" :current="request()->routeIs('time-entries.*')">
                                {{ __('Time Entries') }}
                            </x-navbar.nav-item>
                            <x-navbar.nav-item icon="chart-bar" :href="route('reports.index')" :current="request()->routeIs('reports.*')">
                                {{ __('Reports') }}
                            </x-navbar.nav-item>
                            <x-navbar.nav-item :href="route('retainers.index')" :current="request()->routeIs('retainers.*')">
                                {{ __('Retainers') }}
                            </x-navbar.nav-item>
                        </div>
                    </div>

                    <!-- Right side - User menu -->
                    <div class="flex items-center space-x-4">
                        <!-- Settings link -->
                        <a href="{{ route('settings') }}" aria-label="{{ __('Settings') }}" class="nav-user-link flex items-center space-x-2 px-3 py-2 text-sm font-medium rounded-md transition-colors">
                            <x-profile :initials="auth()->user()->initials()" class="p-0!" />
                            <span class="hidden sm:block">{{ auth()->user()->username }}</span>
                        </a>

                        <x-navbar.nav-item :href="route('documentation')" :current="request()->routeIs('documentation')">
                            {{ __('Documentation') }}
                        </x-navbar.nav-item>

                        <!-- Mobile menu button -->
                        <div class="lg:hidden" data-controller="mobile-menu">
                            <button type="button" class="mobile-menu-btn inline-flex items-center justify-center rounded-md p-2" aria-controls="mobile-menu" aria-expanded="false" aria-label="Open main menu" data-mobile-menu-target="button" data-action="mobile-menu#toggle">
                                <span class="sr-only" data-mobile-menu-target="label">Open main menu</span>
                                <svg data-mobile-menu-target="openIcon" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                                <svg data-mobile-menu-target="closeIcon" class="hidden h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>

                            <!-- Mobile menu -->
                            <div data-mobile-menu-target="menu" class="absolute right-4 top-full mt-2 hidden w-56 rounded-xl border border-[var(--color-border)] bg-white shadow-sm lg:hidden" id="mobile-menu">
                                <div class="px-2 pt-2 pb-3 space-y-1">
                                    <x-navbar.nav-item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" class="block w-full text-left" data-action="click->mobile-menu#close">
                                        {{ __('Dashboard') }}
                                    </x-navbar.nav-item>
                                    <x-navbar.nav-item icon="user-group" :href="route('clients.index')" :current="request()->routeIs('clients.*')" class="block w-full text-left" data-action="click->mobile-menu#close">
                                        {{ __('Clients') }}
                                    </x-navbar.nav-item>
                                    <x-navbar.nav-item icon="briefcase" :href="route('projects.index')" :current="request()->routeIs('projects.*')" class="block w-full text-left" data-action="click->mobile-menu#close">
                                        {{ __('Projects') }}
                                    </x-navbar.nav-item>
                                    <x-navbar.nav-item icon="clock" :href="route('time-entries.index')" :current="request()->routeIs('time-entries.*')" class="block w-full text-left" data-action="click->mobile-menu#close">
                                        {{ __('Time Entries') }}
                                    </x-navbar.nav-item>
                                    <x-navbar.nav-item icon="chart-bar" :href="route('reports.index')" :current="request()->routeIs('reports.*')" class="block w-full text-left" data-action="click->mobile-menu#close">
                                        {{ __('Reports') }}
                                    </x-navbar.nav-item>
                                    <x-navbar.nav-item :href="route('retainers.index')" :current="request()->routeIs('retainers.*')" class="block w-full text-left" data-action="click->mobile-menu#close">
                                        {{ __('Retainers') }}
                                    </x-navbar.nav-item>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <x-in-app-notifications::notification />

        <!-- Main Content -->
        <main style="background: var(--color-bg); min-height: calc(100vh - 64px);">
            {{ $slot }}
        </main>
    </body>
</html>
