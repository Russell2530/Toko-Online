<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="p-8 max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-white mb-8">Katalog Produk</h1>

        @if ($produk->isEmpty())
            <p class="text-gray-300 text-center">Belum ada produk yang tersedia.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($produk as $item)
                    <div class="bg-gray-800 text-white rounded-xl shadow-lg overflow-hidden hover:scale-105 transition transform duration-300">
                        {{-- Gambar Produk --}}
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" 
                                 alt="{{ $item->nama }}" 
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-700 flex items-center justify-center">
                                <span class="text-gray-400 text-sm">Tidak ada gambar</span>
                            </div>
                        @endif

                        {{-- Isi Produk --}}
                        <div class="p-4">
                            <h2 class="text-lg font-semibold truncate">{{ $item->nama }}</h2>
                            <p class="text-gray-300 text-sm mt-1 line-clamp-2">{{ $item->deskripsi }}</p>
                            <p class="text-blue-400 font-bold mt-3">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>

                            <div class="mt-4 flex justify-between items-center">
                                <span class="text-sm text-gray-400">Stok: {{ $item->stok }}</span>
                                <a href="{{ route('pemesanan.show', $item->id) }}"
                                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-lg text-sm font-medium">
                                   Beli Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>

