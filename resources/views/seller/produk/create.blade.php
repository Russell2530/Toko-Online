<x-app-layout>
    <div class="p-8 max-w-3xl mx-auto">
        <div class="p-6 bg-gray-800 rounded-2xl shadow-lg text-white">
            <h1 class="text-2xl font-bold mb-6">Tambah Produk Baru</h1>

            <form action="{{ route('seller.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="nama" class="block font-medium mb-1">Nama Produk</label>
                    <input type="text" id="nama" name="nama"
                        class="w-full rounded-lg border border-gray-300 text-black p-2"
                        placeholder="Masukkan nama produk" required>
                </div>

                <div>
                    <label for="harga" class="block font-medium mb-1">Harga Produk</label>
                    <input type="number" id="harga" name="harga"
                        class="w-full rounded-lg border border-gray-300 text-black p-2"
                        placeholder="Masukkan harga" required>
                </div>

                <div>
                    <label for="stok" class="block font-medium mb-1">Stok Produk</label>
                    <input type="number" id="stok" name="stok"
                        class="w-full rounded-lg border border-gray-300 text-black p-2"
                        placeholder="Masukkan jumlah stok" required>
                </div>

                <div>
                    <label for="status" class="block font-medium mb-1">Status Produk</label>
                    <select id="status" name="status"
                        class="w-full rounded-lg border border-gray-300 text-black p-2" required>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Non Aktif</option>
                    </select>
                </div>

                <div>
                    <label for="gambar" class="block font-medium mb-1">Gambar Produk</label>
                    <input type="file" id="gambar" name="gambar"
                        class="w-full rounded-lg border border-gray-300 p-2 text-black">
                </div>

                <div>
                    <label for="deskripsi" class="block font-medium mb-1">Deskripsi Produk</label>
                    <textarea id="deskripsi" name="deskripsi"
                        class="w-full rounded-lg border border-gray-300 text-black p-2"
                        placeholder="Masukkan deskripsi produk"></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('seller.index') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg">
                        Batal
                    </a>
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
