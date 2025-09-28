<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('messages.complete_registration') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-blue-50 flex items-center justify-center">
<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <h1 class="text-2xl font-bold text-center text-blue-600 mb-2">{{ __('messages.welcome') }}</h1>
    <p class="text-sm text-gray-500 text-center mb-6">{{ __('messages.please_complete_form') }}</p>

    <form method="POST" action="{{ route('invitation.register.store', $token) }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">{{ __('messages.full_name') }}</label>
            <input type="text" name="name" id="name" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">{{ __('messages.email') }}</label>
            <input type="email" name="email" id="email" value="{{ $email ?? old('email') }}" readonly class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">{{ __('messages.password') }}</label>
            <input type="password" name="password" id="password" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">{{ __('messages.confirm_password') }}</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" />
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition">
            {{ __('messages.create_account') }}
        </button>
    </form>
</div>
</body>
</html>
