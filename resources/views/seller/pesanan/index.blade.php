<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Pesanan') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($pesanan->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400 text-center">Belum ada pesanan masuk.</p>
                @else
                    <table class="min-w-full border border-gray-300 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <tr>
                                <th class="px-4 py-2 border">No</th>
                                <th class="px-4 py-2 border">Nama Pembeli</th>
                                <th class="px-4 py-2 border">Produk</th>
                                <th class="px-4 py-2 border">Gambar</th>
                                <th class="px-4 py-2 border">Jumlah</th>
                                <th class="px-4 py-2 border">Total</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pesanan as $i => $p)
                                <tr class="text-center text-white border-t dark:border-gray-700">
                                    <td class="px-4 py-2">{{ $i+1 }}</td>
                                    <td class="px-4 py-2">{{ $p->user->name ?? '-' }}</td>
                                    <td class="px-4 py-2">{{ $p->produk->nama ?? '-' }}</td>
                                    <td class="px-4 py-2"><img class="w-20 h-20 object-cover" src="{{ asset('./storage/'.$p->produk->gambar) }}" alt="" /></td>
                                    <td class="px-4 py-2">{{ $p->jumlah }}</td>
                                    <td class="px-4 py-2">$ {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-4 py-2 rounded 
                                            {{ $p->status == 'pending' ? 'bg-yellow-400 text-black' : 
                                               ($p->status == 'selesai' ? 'bg-green-500 text-white' : 'bg-gray-400 text-white') }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('pesanan.show', $p->id) }}" 
                                           class="text-white bg-sky-800 hover:bg-sky-900 px-4 py-2 rounded">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>