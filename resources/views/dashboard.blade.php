<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#d4af37] tracking-wide">
            Daftar Kamar
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($data_kamar as $kamar)
            <div
                class="group bg-[#1c252e] rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-500">

                <!-- IMAGE -->
                <div class="relative h-56 overflow-hidden">
                    <img
                        src="{{ asset('storage/' . $kamar->gambar_kamar) }}"
                        alt="{{ $kamar->nama }}"
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-700">

                    <!-- Gradient overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

                    <!-- Status -->
                    <div class="absolute top-4 right-4">
                        @if ($kamar->tersedia)
                        <span class="px-3 py-1 text-xs rounded-full bg-green-500 text-white font-bold">
                            Tersedia
                        </span>
                        @else
                        <span class="px-3 py-1 text-xs rounded-full bg-red-500 text-white font-bold">
                            Tidak tersedia
                        </span>
                        @endif
                    </div>

                    <!-- Title on image -->
                    <div class="absolute bottom-4 left-4">
                        <h3 class="text-xl font-semibold text-white font-serif">
                            {{ $kamar->nama }}
                        </h3>
                        <p class="text-sm text-gray-400">
                            Nomor Kamar {{ $kamar->kode_kamar }}
                        </p>
                    </div>
                </div>

                <!-- CONTENT -->
                <div class="p-6 space-y-4">
                    <!-- Fasilitas -->
                    <p class="text-sm text-gray-400 line-clamp-3 leading-relaxed">
                        {{ $kamar->fasilitas }}
                    </p>

                    <!-- Footer -->
                    <div class="flex items-center justify-between pt-4 border-t border-white/10">
                        <div>
                            <p class="text-xs text-gray-400">Harga / malam</p>
                            <p class="text-lg font-semibold text-[#d4af37]">
                                Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                            </p>
                        </div>

                        @if($kamar->tersedia)
                        <a href="{{route('booking.create',$kamar->id)}}"
                            class="px-5 py-2 text-sm rounded-full border border-[#d4af37] text-[#d4af37] hover:bg-[#d4af37] hover:text-black transition">
                            Booking
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20">
                <p class="text-gray-400 text-lg">
                    Data kamar belum tersedia
                </p>
            </div>
            @endforelse
        </div>
    </div>
</x-app-layout>