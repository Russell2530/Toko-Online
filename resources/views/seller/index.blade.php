<x-app-layout>
    <div class="p-8">
        <div class="p-4 rounded-lg border-2 border-dashed border-gray-200 text-white">
            <h1>Halo, {{ Auth::user()->name }}</h1>
        </div>

        <div class="p-4 rounded-lg border mt-5">
            <div class="flex flex-row justify-between items-center text-white">
                <div>
                    <h1 class="font-bold">Kelola Produk</h1>
                    <p class="text-xs text-gray-400">Klik button di samping untuk menambahkan produk</p>
                </div>
                <a href="{{ route('seller.create') }}" 
                   class="p-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white transition">
                    + Tambah Produk
                </a>
            </div>
        </div>

        <!-- Table Produk -->
        <table class="w-full text-sm text-left text-gray-300 mt-5">
            <thead class="text-xs uppercase bg-gray-700 text-gray-100">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Gambar</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $index => $item)
                    <tr class="border-b border-gray-700">
                        <td class="px-4 py-3">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">{{ $item->nama }}</td>
                        <td class="px-4 py-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $item->stok }}</td>
                        <td class="px-4 py-3">
                            @php
                                $status = ucfirst(strtolower($item->status)); // Kapital di awal
                            @endphp
                            <span class="{{ $status == 'Aktif' ? 'text-green-400' : 'text-red-400' }}">
                                {{ $status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @if ($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" class="w-16 h-16 object-cover rounded">
                            @else
                                <span class="text-gray-400 text-xs">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-5 flex gap-2 justify-center">
                            <a href="{{ route('seller.edit', $item->id) }}" 
                               class="px-5 py-3 rounded-md bg-yellow-500 hover:bg-yellow-400 text-white text-xs transition">
                                Edit
                            </a> 

                            <form action="{{ route('seller.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="px-4 py-3 rounded-md bg-red-600 hover:bg-red-500 text-white text-xs transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-3 text-center text-gray-400">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
