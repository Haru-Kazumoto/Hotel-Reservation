@extends("layouts.admin")

@section("content")
<div class="lg:col-span-2 bg-white rounded-lg border border-gray-200">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900">Daftar Kamar</h3>
        <a href="{{route('kamar.create')}}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg transition">
            <div class="flex gap-2 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 ">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>

                <span class="text-sm">
                    Kamar Baru
                </span>
            </div>
        </a>

    </div>
    <div class="h-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fasilitas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Kamar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tersedia</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($daftar_kamar as $kamar)
                <tr class="hover:bg-gray-50">
                    {{-- Gambar Kamar --}}
                    <td class="px-6 py-4 whitespace-nowrap flex gap-5 items-center">
                        <img
                            src="{{ asset('storage/' . $kamar->gambar_kamar) }}"
                            alt="{{ $kamar->nama }}"
                            class="w-14 h-14 rounded-lg object-cover border">

                        <div class="flex flex-col">
                            <p class="text-xl font-medium text-gray-900">
                                {{ $kamar->nama }}
                            </p>
                            <p class="text-md text-gray-500">
                                {{ $kamar->kode_kamar }}
                            </p>
                        </div>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        {{ $kamar->fasilitas }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        @if ($kamar->tersedia)
                        <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                            Tersedia
                        </span>
                        @else
                        <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">
                            Tidak
                        </span>
                        @endif
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            {{-- Edit --}}
                            <a href="{{route('kamar.edit', $kamar->id)}}"
                                class="inline-flex items-center px-3 py-2 text-xs font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-lg transition">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 9.5-9.5z" />
                                </svg>
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{route('kamar.delete', $kamar->id)}}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-2 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 rounded-lg transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                        Data kamar belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>
@endsection