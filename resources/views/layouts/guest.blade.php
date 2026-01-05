<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login</title>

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

<body class="bg-[#0f1419] text-white antialiased">
    <!-- Simple Header -->
    <header class="bg-[#0f1419] text-[#d4af37]">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="flex items-center gap-2">
                <img src="{{ asset('img/logo-dashboard.jpeg') }}" alt="Hotel Cozy" class="w-10 h-10 rounded object-cover">
                <span class="text-lg font-semibold font-playfair">Hotel Cozy</span>
            </a>

            <a href="/" class="text-sm text-white hover:text-gray-300">
                ← Back to Home
            </a>
        </div>
    </header>

    <div class="flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Login Card -->
            <div class="bg-white/5 rounded-lg shadow-sm border border-gray-900 p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-semibold text-white">Welcome back</h2>
                    <p class="text-sm text-gray-400 mt-1">Please enter your details to sign in</p>
                </div>

                <!-- Form Slot -->
                {{$slot}}
            </div>

            <!-- Sign Up Link -->
            <p class="text-center text-sm text-gray-600 mt-6">
                Don't have an account?
                <a href="/register" class="text-[#d4af37] hover:text-[#c4a037] font-medium">
                    Sign up
                </a>
            </p>
        </div>
    </div>
</body>

</html>