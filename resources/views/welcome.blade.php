<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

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

        .gradient-overlay {
            background: linear-gradient(135deg, rgba(15, 20, 25, 0.95) 0%, rgba(15, 20, 25, 0.85) 100%);
        }
    </style>
</head>

<body class="bg-[#0f1419] text-white">
    <div class="min-h-screen">
        <header class="mx-auto w-full max-w-screen-xl px-6 py-6 flex justify-between items-center sticky top-0 z-50 backdrop-blur-md bg-[#0f1419]/80">
            <div class="text-[#d4af37] text-2xl font-bold tracking-wider font-playfair">
                HOTEL COZY
            </div>
            <nav class="hidden md:flex gap-8 text-sm">
                <a href="#home" class="hover:text-[#d4af37] transition-colors">Home</a>
                <a href="#rooms" class="hover:text-[#d4af37] transition-colors">Rooms</a>
                <a href="#about" class="hover:text-[#d4af37] transition-colors">About</a>
            </nav>
            <a href="{{ route('login') }}" class="text-white text-sm hover:text-[#d4af37] transition-colors cursor-pointer">
                Admin
            </a>
        </header>

        <section id="home" class="mx-auto w-full max-w-screen-xl px-6 py-16 flex flex-col lg:flex-row gap-16 items-center min-h-[85vh] animate-fade-in">
            <div class="flex-1 max-w-2xl space-y-8">
                <div class="space-y-4">
                    <div class="inline-block">
                        <span class="text-[#d4af37] text-sm font-medium tracking-widest uppercase border border-[#d4af37]/30 px-4 py-2 rounded-full">
                            Premium Experience
                        </span>
                    </div>
                    <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold font-playfair leading-tight">
                        Luxury Stay,<br>
                        <span class="text-[#d4af37]">Timeless</span> Comfort
                    </h1>
                </div>

                <p class="text-gray-300 text-base md:text-lg leading-relaxed max-w-xl">
                    Sistem penyewaan kamar hotel berbasis web yang dirancang dengan tampilan elegan untuk memberikan pengalaman terbaik bagi pelanggan dan kemudahan pengelolaan bagi admin.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{route('login-user')}}" class="bg-[#d4af37] text-black px-10 py-4 rounded-full font-medium hover:bg-[#c4a037] transition-all hover:shadow-lg hover:shadow-[#d4af37]/30 transform hover:scale-105">
                        Mulai Booking
                    </a>
                    <a href="{{route('register')}}" class="border-2 border-[#d4af37] text-[#d4af37] px-10 py-4 rounded-full font-medium hover:bg-[#d4af37] hover:text-black transition-all">
                        Registrasi
                    </a>
                </div>

                <div class="grid grid-cols-3 gap-6 pt-8">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#d4af37] font-playfair">50+</div>
                        <div class="text-sm text-gray-400 mt-1">Rooms Available</div>
                    </div>
                    <div class="text-center border-x border-gray-700">
                        <div class="text-3xl font-bold text-[#d4af37] font-playfair">24/7</div>
                        <div class="text-sm text-gray-400 mt-1">Service</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#d4af37] font-playfair">4.9</div>
                        <div class="text-sm text-gray-400 mt-1">Rating</div>
                    </div>
                </div>
            </div>

            <div class="flex-1 flex justify-center lg:justify-end">
                <div class="relative w-full max-w-[550px]">
                    <div class="absolute -top-6 -right-6 w-full h-full border-2 border-[#d4af37]/30 rounded-3xl -z-10"></div>

                    <div class="w-full h-[400px] md:h-[500px] rounded-3xl shadow-2xl overflow-hidden hover-scale">
                        <img src="{{ asset('img/logo-dashboard.jpeg') }}" alt="Hotel Cozy Logo" class="w-full h-full object-cover">
                    </div>

                    <div class="absolute -bottom-6 -left-6 bg-[#d4af37] text-black px-8 py-4 rounded-2xl shadow-xl">
                        <div class="text-2xl font-bold font-playfair">Best Choice</div>
                        <div class="text-sm">For Your Stay</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="rooms" class="mx-auto w-full max-w-screen-xl px-6 py-24">
            <div class="text-center mb-16 space-y-4">
                <span class="text-[#d4af37] text-sm font-medium tracking-widest uppercase">Our Collection</span>
                <h2 class="text-4xl md:text-5xl font-bold font-playfair">Featured Rooms</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Pilih kamar yang sesuai dengan kebutuhan Anda, dari suite mewah hingga kamar nyaman dengan fasilitas terlengkap
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 lg:gap-12">
                <div class="group relative overflow-hidden rounded-3xl hover-scale bg-gray-900/50 backdrop-blur">
                    <div class="relative h-[400px] overflow-hidden">
                        <img src="{{ asset('img/kamar-1.jpeg') }}" alt="Deluxe Room" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 gradient-overlay opacity-60"></div>

                        <div class="absolute inset-0 p-8 flex flex-col justify-end">
                            <span class="inline-block w-fit bg-[#d4af37] text-black text-xs font-semibold px-4 py-2 rounded-full mb-4">
                                FEATURED
                            </span>
                            <h3 class="text-3xl font-bold font-playfair mb-2">Deluxe Suite</h3>
                            <p class="text-gray-300 mb-4">Kamar luas dengan pemandangan kota, dilengkapi dengan fasilitas premium dan balkon pribadi</p>

                            <div class="flex items-center justify-between">
                                <div class="flex gap-4 text-sm text-gray-300">
                                    <span>King Bed</span>
                                    <span>2 Guest</span>
                                    <span>45m²</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-700">
                                <div>
                                    <span class="text-2xl font-bold text-[#d4af37] font-playfair">Rp 1.500.000</span>
                                    <span class="text-gray-400 text-sm">/malam</span>
                                </div>
                                <button class="bg-[#d4af37] text-black px-6 py-3 rounded-full font-medium hover:bg-[#c4a037] transition-all transform hover:scale-105">
                                    Book Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group relative overflow-hidden rounded-3xl hover-scale bg-gray-900/50 backdrop-blur">
                    <div class="relative h-[400px] overflow-hidden">
                        <img src="{{ asset('img/kamar-2.jpeg') }}" alt="Executive Room" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 gradient-overlay opacity-60"></div>

                        <div class="absolute inset-0 p-8 flex flex-col justify-end">
                            <span class="inline-block w-fit bg-white text-black text-xs font-semibold px-4 py-2 rounded-full mb-4">
                                POPULAR
                            </span>
                            <h3 class="text-3xl font-bold font-playfair mb-2">Executive Room</h3>
                            <p class="text-gray-300 mb-4">Ruangan elegan dengan workspace modern, ideal untuk business traveler dan extended stay</p>

                            <div class="flex items-center justify-between">
                                <div class="flex gap-4 text-sm text-gray-300">
                                    <span>Queen Bed</span>
                                    <span>2 Guest</span>
                                    <span>38m²</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between mt-6 pt-6 border-t border-gray-700">
                                <div>
                                    <span class="text-2xl font-bold text-[#d4af37] font-playfair">Rp 1.200.000</span>
                                    <span class="text-gray-400 text-sm">/malam</span>
                                </div>
                                <button class="bg-[#d4af37] text-black px-6 py-3 rounded-full font-medium hover:bg-[#c4a037] transition-all transform hover:scale-105">
                                    Book Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <button class="border-2 border-[#d4af37] text-[#d4af37] px-10 py-4 rounded-full font-medium hover:bg-[#d4af37] hover:text-black transition-all">
                    View All Rooms
                </button>
            </div>
        </section>

        <section class="mx-auto w-full max-w-screen-xl px-6 py-24">
            <div class="grid gap-8 md:grid-cols-3">

                <div
                    class="group text-center p-8 rounded-2xl bg-gray-900/30 backdrop-blur border border-white/5 hover:bg-gray-900/50 transition-all duration-300">
                    <div
                        class="mx-auto mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-[#d4af37]/10 text-[#d4af37] group-hover:bg-[#d4af37]/20 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-7 w-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 00-2.846-2.846L2.25 12l2.846-.813a4.5 4.5 0 002.846-2.846L9 5.25l.813 2.846a4.5 4.5 0 002.846 2.846L15.75 12l-2.846.813a4.5 4.5 0 00-2.846 2.846z" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-semibold mb-3 font-playfair">
                        Luxury Amenities
                    </h3>
                    <p class="text-gray-400">
                        Fasilitas premium dengan standar internasional untuk kenyamanan maksimal
                    </p>
                </div>

                <div
                    class="group text-center p-8 rounded-2xl bg-gray-900/30 backdrop-blur border border-white/5 hover:bg-gray-900/50 transition-all duration-300">
                    <div
                        class="mx-auto mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-[#d4af37]/10 text-[#d4af37] group-hover:bg-[#d4af37]/20 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-7 w-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 21h16.5M4.5 3.75h15M5.25 3.75v16.5m13.5-16.5v16.5M9 6.75h6m-6 3h6m-6 3h6" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-semibold mb-3 font-playfair">
                        Fine Dining
                    </h3>
                    <p class="text-gray-400">
                        Restoran dengan menu internasional dan local cuisine yang menggugah selera
                    </p>
                </div>

                <div
                    class="group text-center p-8 rounded-2xl bg-gray-900/30 backdrop-blur border border-white/5 hover:bg-gray-900/50 transition-all duration-300">
                    <div
                        class="mx-auto mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-[#d4af37]/10 text-[#d4af37] group-hover:bg-[#d4af37]/20 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-7 w-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-semibold mb-3 font-playfair">
                        Spa & Wellness
                    </h3>
                    <p class="text-gray-400">
                        Pusat kebugaran dan spa untuk relaksasi dan kesehatan Anda
                    </p>
                </div>

            </div>
        </section>


        <footer class="bg-gray-900/50 backdrop-blur border-t border-gray-800">
            <div class="mx-auto w-full max-w-screen-xl px-6 py-12">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div class="col-span-2">
                        <div class="text-[#d4af37] text-2xl font-bold tracking-wider font-playfair mb-4">
                            HOTEL COZY
                        </div>
                        <p class="text-gray-400 mb-4 max-w-md">
                            Pengalaman menginap terbaik dengan layanan profesional dan fasilitas premium untuk kenyamanan Anda.
                        </p>
                        <div class="flex gap-4">
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#d4af37] hover:text-black transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#d4af37] hover:text-black transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#d4af37] hover:text-black transition-all">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#" class="hover:text-[#d4af37] transition-colors">Home</a></li>
                            <li><a href="#" class="hover:text-[#d4af37] transition-colors">Rooms</a></li>
                            <li><a href="#" class="hover:text-[#d4af37] transition-colors">Facilities</a></li>
                            <li><a href="#" class="hover:text-[#d4af37] transition-colors">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-white font-semibold mb-4">Contact</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li>+62 123 4567 890</li>
                            <li>info@hotelcozy.com</li>
                            <li>Jakarta, Indonesia</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 text-center text-gray-400 text-sm">
                    <p>&copy; 2025 Hotel Cozy. All Rights Reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</body>

</html>