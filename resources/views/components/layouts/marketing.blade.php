@props(['title', 'description', 'canonical', 'type' => 'website'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ asset('screenshots/dashboard.png?v=2') }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:type" content="{{ $type }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ tailwindcss('css/app.css') }}@tailwindcssVersion" rel="stylesheet" data-turbo-track="reload">
</head>
<body class="app-ui min-h-screen">
    <nav class="app-nav sticky top-0 z-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex min-h-16 flex-wrap items-center justify-between gap-x-4 gap-y-2 py-2">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-xl font-display text-[var(--color-nav-text)]" aria-label="SimpleTimer home">
                        {{ config('app.name', 'SimpleTimer') }}
                    </a>
                    <div class="hidden items-center gap-2 lg:flex">
                        <a href="{{ route('marketing.simple-time-tracker') }}" class="nav-item text-sm font-medium px-3 py-2 rounded-lg">{{ __('Simple tracker') }}</a>
                        <a href="{{ route('marketing.time-tracker-for-freelancers') }}" class="nav-item text-sm font-medium px-3 py-2 rounded-lg">{{ __('For freelancers') }}</a>
                        <a href="{{ route('marketing.time-tracker-for-virtual-assistants') }}" class="nav-item text-sm font-medium px-3 py-2 rounded-lg">{{ __('For virtual assistants') }}</a>
                        <a href="{{ route('marketing.privacy-friendly-time-tracking') }}" class="nav-item text-sm font-medium px-3 py-2 rounded-lg">{{ __('Privacy') }}</a>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('blog.index') }}" class="nav-item rounded-lg px-3 py-2 text-sm font-medium">{{ __('Blog') }}</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary px-6 py-2.5 rounded-xl text-sm">{{ __('Dashboard') }}</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary px-4 py-2.5 rounded-xl text-xs sm:px-6 sm:text-sm">{{ __('Try SimpleTimer') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>{{ $slot }}</main>

    <footer class="border-t border-[var(--color-border)] bg-white py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <a href="{{ route('home') }}" class="font-display text-2xl text-[var(--color-text)]">{{ config('app.name', 'SimpleTimer') }}</a>
                <p class="mt-3 text-[var(--color-text-secondary)]">{{ __('An app that tracks time, not you.') }}</p>
            </div>
            <div>
                <h2 class="font-display text-sm uppercase tracking-wider mb-4">{{ __('Time tracking') }}</h2>
                <ul class="space-y-2 text-[var(--color-text-secondary)]">
                    <li><a class="hover:text-[var(--color-primary)]" href="{{ route('marketing.simple-time-tracker') }}">{{ __('Simple time tracker') }}</a></li>
                    <li><a class="hover:text-[var(--color-primary)]" href="{{ route('marketing.project-time-tracking') }}">{{ __('Project time tracking') }}</a></li>
                    <li><a class="hover:text-[var(--color-primary)]" href="{{ route('marketing.privacy-friendly-time-tracking') }}">{{ __('Privacy-friendly time tracking') }}</a></li>
                    <li><a class="hover:text-[var(--color-primary)]" href="{{ route('blog.index') }}">{{ __('Blog') }}</a></li>
                </ul>
            </div>
            <div>
                <h2 class="font-display text-sm uppercase tracking-wider mb-4">{{ __('Who it is for') }}</h2>
                <ul class="space-y-2 text-[var(--color-text-secondary)]">
                    <li><a class="hover:text-[var(--color-primary)]" href="{{ route('marketing.time-tracker-for-freelancers') }}">{{ __('Freelancers') }}</a></li>
                    <li><a class="hover:text-[var(--color-primary)]" href="{{ route('marketing.time-tracker-for-small-business') }}">{{ __('Small businesses') }}</a></li>
                    <li><a class="hover:text-[var(--color-primary)]" href="https://github.com/jcergolj/simpletimer">{{ __('Self-host on GitHub') }}</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
