<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Riwayat Pembelian') }}
        </h2>
    </x-slot>

    <div class="py-8 px-20 my-5">
        @forelse ($riwayat as $item)
            <div class="bg-gray-800 rounded-xl p-5 mb-4 shadow-lg">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('storage/' . $item->produk->gambar) }}" 
                         alt="{{ $item->produk->nama }}" 
                         class="w-24 h-24 object-cover rounded-lg">
                    <div>
                        <h3 class="text-white text-lg font-semibold">{{ $item->produk->nama }}</h3>
                        <p class="text-gray-300">Jumlah: {{ $item->jumlah }}</p>
                        <p class="text-gray-300">Total: Rp{{ number_format($item->total_harga) }}</p>
                        <p class="text-gray-400 text-sm">Kurir: {{ $item->kurir }}</p>
                        <p class="text-gray-400 text-sm">Status: 
                            <span class="font-semibold {{ $item->status == 'pending' ? 'text-yellow-400' : 'text-green-400' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </p>
                        <p class="text-gray-500 text-xs">
                            {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-center mt-10">Belum ada pembelian nih 😢</p>
        @endforelse
    </div>
</x-app-layout>