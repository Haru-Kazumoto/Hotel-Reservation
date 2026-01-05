<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#d4af37] tracking-wide">
            Booking Kamar
        </h2>
    </x-slot>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- FORM BOOKING --}}
            <div class="lg:col-span-2 bg-[#1c252e] rounded-3xl p-8 shadow-xl">
                <h3 class="text-2xl font-semibold text-[#d4af37] mb-6">
                    {{ $kamar->nama }}
                </h3>

                <form method="POST" action="{{route('booking.store', $kamar->id)}}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- CHECK-IN --}}
                        <div>
                            <label class="block text-sm text-gray-400 mb-2">
                                Tanggal Check-in
                            </label>
                            <input
                                type="date"
                                id="checkin"
                                name="tanggal_checkin"
                                class="w-full bg-[#0f1419] border border-white/10 rounded-full px-5 py-3 text-white focus:outline-none focus:ring-2 focus:ring-[#d4af37]"
                                required>
                        </div>

                        {{-- CHECK-OUT --}}
                        <div>
                            <label class="block text-sm text-gray-400 mb-2">
                                Tanggal Check-out
                            </label>
                            <input
                                type="date"
                                id="checkout"
                                name="tanggal_checkout"
                                class="w-full bg-[#0f1419] border border-white/10 rounded-full px-5 py-3 text-white focus:outline-none focus:ring-2 focus:ring-[#d4af37]"
                                required>
                        </div>
                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="mt-6">
                        <label class="block text-sm text-gray-400 mb-2">
                            Metode Pembayaran
                        </label>
                        <select
                            class="w-full bg-[#0f1419] border border-white/10 rounded-full px-5 py-3 text-white focus:outline-none focus:ring-2 focus:ring-[#d4af37]"
                            name="metode_pembayaran"
                            required>
                            <option value="">-- Pilih Bank --</option>
                            <option>BCA</option>
                            <option>BNI</option>
                            <option>Mandiri</option>
                        </select>
                    </div>

                    {{-- BUTTON --}}
                    <div class="mt-8">
                        <button
                            type="submit"
                            class="px-8 py-3 rounded-full bg-[#d4af37] text-black font-semibold hover:brightness-110 transition">
                            Konfirmasi Booking
                        </button>
                    </div>
                </form>
            </div>

            {{-- INVOICE --}}
            <div class="bg-[#1c252e] rounded-3xl p-8 shadow-xl">
                <h3 class="text-xl font-semibold text-[#d4af37] mb-6">
                    Invoice
                </h3>

                <div class="space-y-4 text-sm">
                    <div class="flex justify-between text-gray-300">
                        <span>Kamar</span>
                        <span>{{ $kamar->nama }}</span>
                    </div>

                    <div class="flex justify-between text-gray-300">

                        <span>Harga / Malam</span>
                        <span>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between text-gray-300">
                        <span>Jumlah Hari</span>
                        <span id="jumlahHari">0</span>
                    </div>

                    <hr class="border-white/10">

                    <div class="flex justify-between text-lg font-semibold">
                        <span class="text-white">Total Bayar</span>
                        <span class="text-[#d4af37]" id="totalBayar">
                            Rp 0
                        </span>
                    </div>
                </div>

                <p class="text-xs text-gray-400 mt-6 leading-relaxed">
                    * Pembayaran dilakukan melalui transfer bank.
                    Admin akan memverifikasi booking Anda.
                </p>
                <div id="booking"
                    data-harga="{{ $kamar->harga }}">
                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPT HITUNG HARI --}}
    <script>
        const bookingEl = document.getElementById('booking');
        const harga = Number(bookingEl.dataset.harga);
        const checkin = document.getElementById('checkin');
        const checkout = document.getElementById('checkout');
        const jumlahHariEl = document.getElementById('jumlahHari');
        const totalBayarEl = document.getElementById('totalBayar');

        function hitungHari() {
            if (!checkin.value || !checkout.value) return;

            const inDate = new Date(checkin.value);
            const outDate = new Date(checkout.value);

            let diffTime = outDate - inDate;
            let days = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            if (days < 1) days = 0;

            jumlahHariEl.innerText = days;
            totalBayarEl.innerText = 'Rp ' + (days * harga).toLocaleString('id-ID');
        }

        checkin.addEventListener('change', hitungHari);
        checkout.addEventListener('change', hitungHari);
    </script>
</x-app-layout>