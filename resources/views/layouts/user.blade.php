<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin Login</title>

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

        .gradient-bg {
            background: linear-gradient(135deg, #0f1419 0%, #1a2332 100%);
        }

        .login-card {
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-section {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }
    </style>
</head>

<body class="gradient-bg antialiased">
    <div class="min-h-screen flex">
        <!-- Left Section - Logo & Branding -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(212, 175, 55, 0.1) 35px, rgba(212, 175, 55, 0.1) 70px);"></div>
            </div>

            <!-- Logo Section Content -->
            <div class="logo-section relative z-10 flex flex-col justify-center items-center w-full px-12">
                <!-- Logo Image -->
                <div class="mb-8">
                    <img src="{{ asset('img/logo-dashboard.jpeg') }}" alt="Hotel Cozy Logo" class="w-64 h-64 object-cover rounded-3xl shadow-2xl border-4 border-[#d4af37]/30">
                </div>

                <!-- Brand Text -->
                <div class="text-center space-y-4">
                    <h1 class="text-5xl font-bold text-[#d4af37] font-playfair tracking-wide">
                        HOTEL COZY
                    </h1>
                    <p class="text-xl text-gray-300 font-light max-w-md">
                        Luxury Stay, Timeless Comfort
                    </p>
                    <div class="pt-6">
                        <div class="inline-block px-6 py-2 border border-[#d4af37]/30 rounded-full">
                            <span class="text-[#d4af37] text-sm font-medium tracking-wider">CUSTOMER PANEL</span>
                        </div>
                    </div>
                </div>

                <!-- Decorative Elements -->
                <div class="absolute bottom-12 left-12 right-12">
                    <div class="flex justify-between items-center text-gray-500 text-sm">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="text-gray-400">Secure Login</span>
                        </div>
                        <div class="text-gray-400">© 2025 Hotel Cozy</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Section - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 sm:px-12">
            <div class="login-card w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden text-center mb-8">
                    <h1 class="text-3xl font-bold text-[#d4af37] font-playfair">HOTEL COZY</h1>
                    <p class="text-gray-400 mt-2">Admin Portal</p>
                </div>

                <!-- Login Card -->
                <div class="bg-white/5 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/10 p-8 sm:p-12">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-white font-playfair mb-2">Welcome Back</h2>
                        <p class="text-gray-400">Masukan akun atau buat akun anda</p>
                    </div>

                    <!-- Form Slot -->
                    @yield('content')

                </div>

                <!-- Back to Home -->
                <div class="mt-6 text-center">
                    <a href="{{route('welcome')}}" class="inline-flex items-center gap-2 text-gray-400 hover:text-[#d4af37] transition-colors text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Back to Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>