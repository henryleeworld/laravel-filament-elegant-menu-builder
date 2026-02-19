<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? __('Elegant menu builder') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased flex flex-col">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-gray-900">
                {{ __('Elegant menu builder') }}
            </a>
            <nav>
                <x-filament-menu-builder::menu slug="main-menu" view="filament-menu-builder::components.tailwind.menu" />
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-6 py-12 flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-5xl px-6 py-8">
            <nav class="mb-6">
                <x-filament-menu-builder::menu slug="footer-menu" view="filament-menu-builder::components.tailwind.footer-menu" />
            </nav>
            <p class="text-center text-sm text-gray-500">
            </p>
        </div>
    </footer>
    @vite(['resources/js/app.js'])
</body>
</html>
