<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#d4af37] tracking-wide">
            Riwayat Check-in
        </h2>
    </x-slot>

    <div class="max-w-6xl mx-auto px-4 py-8">

        @forelse ($history_checkin as $booking)
        <div class="mb-6 bg-[#1c252e] rounded-2xl shadow-lg overflow-hidden border border-white/10">

            <div class="flex flex-col md:flex-row">

                {{-- GAMBAR KAMAR --}}
                <div class="md:w-48 shrink-0 p-4">
                    <img
                        src="{{ asset('storage/' . $booking->kamar->gambar_kamar) }}"
                        alt="{{ $booking->kamar->nama }}"
                        class="w-full h-32 rounded-xl object-cover border border-white/10">
                </div>

                {{-- CONTENT --}}
                <div class="flex-1 p-6 space-y-4">

                    {{-- HEADER --}}
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-white">
                                {{ $booking->kamar->nama }}
                            </h3>
                            <p class="text-sm text-gray-400">
                                Kode Kamar: {{ $booking->kamar->kode_kamar }}
                            </p>
                        </div>

                        {{-- STATUS --}}
                        @php
                        $statusColor = match($booking->status) {
                        'WAITING' => 'bg-yellow-500/20 text-yellow-400',
                        'CHECKIN' => 'bg-green-500/20 text-green-400',
                        'CHECKOUT' => 'bg-gray-500/20 text-gray-300',
                        'CANCEL' => 'bg-red-500/20 text-red-400',
                        default => 'bg-white/10 text-white'
                        };
                        @endphp

                        <span class="px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                            {{ $booking->status }}
                        </span>
                    </div>

                    {{-- TANGGAL --}}
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-300">
                        <div>
                            <p class="text-gray-400">Check-in</p>
                            <p class="font-medium">
                                {{ \Carbon\Carbon::parse($booking->tanggal_checkin)->format('d M Y') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-400">Check-out</p>
                            <p class="font-medium">
                                {{ \Carbon\Carbon::parse($booking->tanggal_checkout)->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- FOOTER --}}
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-4 border-t border-white/10">

                        <div class="text-sm text-gray-400">
                            Total Hari:
                            <span class="text-white font-medium">
                                {{ \Carbon\Carbon::parse($booking->tanggal_checkin)->diffInDays($booking->tanggal_checkout) ?: 1 }}
                                malam
                            </span>
                        </div>

                        <div class="text-[#d4af37] text-lg font-semibold">
                            Rp {{ number_format($booking->total_harga_booking, 0, ',', '.') }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        @empty
        <div class="text-center py-16 text-gray-400">
            <svg class="mx-auto w-12 h-12 mb-4 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <p class="text-lg">Belum ada riwayat check-in</p>
        </div>
        @endforelse

    </div>
</x-app-layout>