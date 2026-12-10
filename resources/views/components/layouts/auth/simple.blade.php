@props(['transitions' => true, 'scalable' => false, 'title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', [
            'transitions' => $transitions,
            'scalable' => $scalable,
            'title' => $title,
        ])
    </head>
    <body @class(["app-ui min-h-screen antialiased", "hotwire-native" => Turbo::isHotwireNativeVisit()]) style="background: var(--color-bg);">
        <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
            <x-in-app-notifications::notification />

            <div class="w-full max-w-md">
                <div class="mb-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                        <x-icons.clock class="h-5 w-5 text-[var(--color-primary-hover)]" aria-hidden="true" />
                        <x-app-logo />
                    </a>
                </div>

                <div class="card p-5 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </main>
    </body>
</html>
