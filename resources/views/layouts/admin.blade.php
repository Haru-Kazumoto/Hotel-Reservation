<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .font-playfair {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 z-40 w-64 h-screen bg-white border-r border-gray-200">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-4 border-b border-gray-200">
            <img src="{{ asset('img/logo-dashboard.jpeg') }}" alt="Hotel Cozy" class="w-10 h-10 rounded object-cover">
            <div>
                <h1 class="text-lg font-semibold text-gray-900 font-playfair">Hotel Cozy</h1>
                <p class="text-xs text-gray-500">Admin Panel</p>
            </div>
        </div>

        @php
        $navBase = 'flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-lg transition';
        $navActive = 'bg-[#d4af37] text-white';
        $navInactive = 'text-gray-700 hover:bg-gray-100';
        @endphp

        <nav class="px-3 py-4 space-y-1">

            <a href="{{ route('dashboard-admin') }}"
                class="{{ $navBase }} {{ request()->routeIs('dashboard-admin') ? $navActive : $navInactive }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('booking.index') }}"
                class="{{ $navBase }} {{ request()->routeIs('booking.*') ? $navActive : $navInactive }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                Booking
            </a>

            <a href="{{route('kamar.index')}}"
                class="{{ $navBase }} {{ request()->routeIs('kamar.*') ? $navActive : $navInactive }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                Kamar
            </a>

        </nav>

        <!-- User Menu -->
        <form method="POST" action="{{route('logout')}}" class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200">
            @csrf

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#d4af37] rounded-full flex items-center justify-center text-white font-semibold">
                    P
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{Auth::user()->fullname}}</p>
                </div>
                <button type="submit" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </div>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="ml-64">
        <!-- Top Header -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-900">Dashboard</h2>
                        <p class="text-sm text-gray-500 mt-1">Welcome back, Admin</p>
                    </div>
                    <div class="flex items-center gap-4">

                        <!-- Date -->
                        <div class="text-sm text-gray-600">
                            {{ date('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="p-6">
            <div class="max-w-7xl mx-auto">
                @yield("content")
            </div>
        </main>
    </div>
</body>

</html>