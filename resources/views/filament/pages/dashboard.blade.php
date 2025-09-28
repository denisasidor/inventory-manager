<x-filament-panels::page>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.dashboard_title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 rounded bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow">
                    {{ __('messages.welcome') }}
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
