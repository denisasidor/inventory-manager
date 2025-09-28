<x-filament::page>
    <div class="space-y-4">
        <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ __('messages.users_last_activity_title') }}</h2>

        <div class="space-y-2">
            @forelse($logs as $log)
                <div class="p-4 border rounded shadow-sm bg-white dark:bg-gray-800 dark:text-gray-100">
                    <p>
                        <strong>{{ $log->user_name }}</strong>
                        {{ __('messages.user_action') }}
                        <strong>{{ $log->action }}</strong>
                        {{ __('messages.user_action_where') }}
                        <strong>{{ $log->model_type }}</strong>
                    </p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                    </p>
                </div>
            @empty
                <p class="text-gray-700 dark:text-gray-300">{{ __('messages.no_recent_activity') }}</p>
            @endforelse
        </div>
    </div>
</x-filament::page>
