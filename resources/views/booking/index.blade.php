@extends("layouts.admin")

@section("content")
<!-- Booking Terbaru (2 columns) -->
<div class="lg:col-span-2 bg-white rounded-lg border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900">Booking Terbaru</h3>

    </div>
    <div class="h-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Harga</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Metode Pembayaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($data_booking as $booking)
                <tr class="hover:bg-gray-50">

                    {{-- KAMAR --}}
                    <td class="px-6 py-4 whitespace-nowrap flex gap-4 items-center">
                        <img
                            src="{{ asset('storage/' . $booking->kamar->gambar_kamar) }}"
                            alt="{{ $booking->kamar->nama }}"
                            class="w-12 h-12 rounded-lg object-cover border">

                        <div>
                            <p class="text-sm font-semibold text-gray-900">
                                {{ $booking->kamar->nama }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Ruang {{ $booking->kamar->kode_kamar }}
                            </p>
                        </div>
                    </td>

                    {{-- CUSTOMER --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm text-gray-900">
                            {{ $booking->user->fullname }}
                        </p>
                    </td>

                    {{-- TANGGAL --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        <p>Check-in: {{ \Carbon\Carbon::parse($booking->tanggal_checkin)->format('d M Y') }}</p>
                        <p>Check-out: {{ \Carbon\Carbon::parse($booking->tanggal_checkout)->format('d M Y') }}</p>
                    </td>

                    {{-- TOTAL HARGA --}}
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        Rp {{ number_format($booking->total_harga_booking, 0, ',', '.') }}
                    </td>

                    {{-- Metode --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <p class="text-sm text-gray-900">
                            {{ $booking->metode_pembayaran }}
                        </p>
                    </td>

                    {{-- STATUS --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if ($booking->status === 'WAITING')
                        <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">
                            Waiting
                        </span>
                        @elseif ($booking->status === 'APPROVED')
                        <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                            Approved
                        </span>
                        @elseif ($booking->status === 'CHECKED_OUT')
                        <span class="px-3 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                            Check Out
                        </span>
                        @else
                        <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">
                            Cancelled
                        </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex gap-2">

                            @if ($booking->status === 'WAITING' && $booking->status !== 'CHECKED_OUT')
                            <form action="{{route('booking.approve', $booking->id)}}" method="POST"
                                onsubmit="return confirm('Setujui booking ini?')">
                                @csrf
                                @method('PUT')
                                <button
                                    class="px-3 py-2 text-xs font-medium text-green-700 bg-green-100 hover:bg-green-200 rounded-lg">
                                    Approve
                                </button>
                            </form>
                            <form action="{{route('booking.reject', $booking->id)}}" method="POST"
                                onsubmit="return confirm('Batalkan booking ini?')">
                                @csrf
                                @method('PUT')
                                <button
                                    class="px-3 py-2 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 rounded-lg">
                                    Batalkan
                                </button>
                            </form>
                            @elseif($booking->status !== 'CHECKED_OUT')
                            <form action="{{route('booking.checkedOut', $booking->id)}}" method="POST"
                                onsubmit="return confirm('Selesaikan booking ini?')">
                                @csrf
                                @method('PUT')
                                <button
                                    class="px-3 py-2 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 rounded-lg">
                                    Checkout
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-6 text-center text-gray-500">
                        Data booking belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection