<nav x-data="{ open: false }" class="bg-[#0f1419] border-b border-white/10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img
                        src="{{ asset('img/logo-dashboard.jpeg') }}"
                        alt="Logo"
                        class="h-10 w-10 rounded-lg object-cover">
                    <span class="text-white font-semibold tracking-wide">
                        Hotel Cozy
                    </span>
                </a>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-2">
                @php
                $navClass = fn ($active) =>
                $active
                ? 'bg-[#d4af37] text-white'
                : 'text-gray-300 hover:bg-white/10 hover:text-white';
                @endphp

                <a href="{{ route('dashboard') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $navClass(request()->routeIs('dashboard')) }}">
                    Daftar Kamar
                </a>

                <a href="{{route('booking.history')}}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $navClass(request()->routeIs('booking.*')) }}">
                    Riwayat Check In
                </a>
            </div>

            <!-- User Menu -->
            <div class="hidden md:flex items-center gap-4">
                <span class="text-sm text-gray-300">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="px-4 py-2 text-sm rounded-lg border border-[#d4af37] text-[#d4af37] hover:bg-[#d4af37] hover:text-black transition">
                        Logout
                    </button>
                </form>
            </div>

            <!-- Hamburger -->
            <button @click="open = !open"
                class="md:hidden text-gray-300 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition
        class="md:hidden bg-[#0f1419] border-t border-white/10">
        <div class="px-6 py-4 space-y-2">

            <a href="{{ route('dashboard') }}"
                class="block px-4 py-2 rounded-lg text-s {{ $navClass(request()->routeIs('dashboard')) }}">
                Daftar Kamar
            </a>

            <a href="#"
                class="block px-4 py-2 rounded-lg text-sm {{ $navClass(request()->routeIs('')) }}">
                Riwayat Check In
            </a>

            <form method="POST" action="{{ route('logout') }}" class="pt-3">
                @csrf
                <button
                    class="w-full px-4 py-2 rounded-lg text-sm border border-[#d4af37] text-[#d4af37] hover:bg-[#d4af37] hover:text-black transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>