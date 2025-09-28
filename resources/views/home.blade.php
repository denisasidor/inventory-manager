<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Manager</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 relative overflow-hidden">

<!-- Fundal logo -->

<div class="absolute inset-0 bg-center bg-no-repeat bg-[length:80%] opacity-10 z-0"
     style="background-image: url('{{ asset('images/unnamed.png') }}');">
</div>

<div class="relative z-10">
<!-- Navbar -->
<nav class="flex items-center justify-between px-8 py-4 bg-white shadow">
    <div class="flex items-center space-x-2 text-blue-800 font-bold text-xl">
        <img src="{{ asset('/logo-aico.png') }}" alt="Logo" class="h-8 w-auto">

        <span>Inventory Manager</span>
    </div>
    <div class="space-x-6">
        <a href="#features" class="text-gray-600 hover:text-blue-800">Features</a>
        <a href="#about" class="text-gray-600 hover:text-blue-800">About</a>
        <a href="/login" class="text-blue-600 font-semibold">Sign In</a>
    </div>
</nav>

<!-- Hero -->
<section class="text-center py-20 bg-gradient-to-r from-blue-100 via-white to-blue-100">
    <h1 class="text-4xl font-bold mb-4 animate__animated animate__fadeInDown">Manage your inventory efficiently</h1>
    <p class="text-lg text-gray-600 mb-8 animate__animated animate__fadeInUp animate__delay-1s">
        Reduce complexity. Gain full control with a modern solution.
    </p>
    <a href="/register"
       class="bg-blue-600 text-white px-6 py-3 rounded shadow hover:bg-blue-700 transition animate__animated animate__pulse animate__delay-2s animate__infinite">
        Get Started
    </a>

</section>

<!-- Features -->
<section id="features" class="py-16 px-8 bg-white">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 text-center">
        <div>
            <img src="/icons/inventory.svg" alt="Inventory Icon"
                 class="mx-auto mb-4 h-12 transform transition duration-300 hover:scale-110 hover:-translate-y-1 animate-fade-in">

            <h3 class="font-semibold text-xl mb-2">Product Management</h3>
            <p class="text-gray-600">Add, edit, and organize all your stock items easily.</p>
        </div>
        <div>
            <img src="/icons/location.svg" alt="Location Icon"
                 class="mx-auto mb-4 h-12 transform transition duration-300 hover:scale-110 hover:-translate-y-1 animate-fade-in">

            <h3 class="font-semibold text-xl mb-2">Location & Stocks</h3>
            <p class="text-gray-600">Track inventory across different locations and warehouses.</p>
        </div>
        <div>
            <img src="/icons/history.svg" alt="History Icon"
                 class="mx-auto mb-4 h-12 transform transition duration-300 hover:scale-110 hover:-translate-y-1 animate-fade-in">

            <h3 class="font-semibold text-xl mb-2">Stock History</h3>
            <p class="text-gray-600">Monitor all stock changes with full activity logs.</p>
        </div>
        <div>
            <img src="/icons/team.svg" alt="Team Icon"
                 class="mx-auto mb-4 h-12 transform transition duration-300 hover:scale-110 hover:-translate-y-1 animate-fade-in">

            <h3 class="font-semibold text-xl mb-2">Users & Roles</h3>
            <p class="text-gray-600">Control access by company and assign user roles securely.</p>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-8 text-center text-gray-400 text-sm bg-gray-100">
    © 2025 Inventory Manager. All rights reserved.
</footer>
</div>
</body>
</html>
