<x-layouts.app>
    <div class="text-center">
        <h1 class="text-4xl font-bold tracking-tight text-gray-900">
		    {{ __('Elegant menu builder') }}
        </h1>
        <p class="mt-4 text-lg text-gray-600"></p>
        <div class="mt-8 flex items-center justify-center gap-4">
            <a href="/admin" class="rounded-lg bg-amber-500 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600">
                {{ __('Go to administrator panel') }}
            </a>
            <a href="{{ route('about') }}" class="rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50">
                {{ __('About') }}
            </a>
        </div>
    </div>

    <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h3 class="font-semibold text-gray-900">{{ __('Custom links') }}</h3>
            <p class="mt-2 text-sm text-gray-600">{{ __('Add any URL as a menu item with custom labels and targets.') }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h3 class="font-semibold text-gray-900">{{ __('Named routes') }}</h3>
            <p class="mt-2 text-sm text-gray-600">{{ __('Link menu items to Laravel named routes with parameters.') }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h3 class="font-semibold text-gray-900">{{ __('Model linking') }}</h3>
            <p class="mt-2 text-sm text-gray-600">{{ __('Connect menu items to eloquent models like pages and categories.') }}</p>
        </div>
    </div>
</x-layouts.app>
