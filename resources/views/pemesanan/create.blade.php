<x-app-layout>
    <div class="max-w-5xl mx-auto py-10 grid grid-cols-1 md:grid-cols-2 gap-8">

        {{-- Gambar Produk --}}
        <div class="bg-gray-800 rounded-2xl p-6 text-white">
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" 
                class="rounded-xl mb-4 w-full h-64 object-cover">
            
            <h1 class="text-2xl font-bold">{{ $produk->nama }}</h1>
            <p class="text-blue-400 text-xl font-semibold mt-2">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </p>
            <p class="text-sm text-gray-400 mt-1">Sisa Stok: {{ $produk->stok }}</p>
            
            <div class="mt-4 border-t border-gray-600 pt-4">
                <p class="text-gray-300">{{ $produk->deskripsi }}</p>
            </div>
        </div>

        {{-- Form Pemesanan --}}
        <div class="bg-gray-800 rounded-2xl p-6 text-white">
            <h2 class="text-xl font-bold mb-4">Form Pemesanan</h2>
            <p class="text-gray-400 mb-4">Masukkan detail pengiriman dan metode pembayaran pilihanmu.</p>

            <form method="POST" action="{{ route('produk.pemesanan.store', $produk->id) }}">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                {{-- Nama Pemesan--}}
                <div class="mb-3">
                    <label class="block mb-1">Nama Pemesan</label>
                    <input 
                        type="text" 
                        name="nama_pemesan" 
                        value="{{ Auth::user()->name }}" 
                        readonly 
                        class="w-full rounded-lg text-black p-2 bg-gray-200 cursor-not-allowed"
                    >
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label class="block mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" class="w-full rounded-lg text-black p-2" required></textarea>
                </div>

                {{-- Kurir --}}
                <div class="mb-4">
                    <label class="block mb-1">Kurir Pengiriman</label>
                    <select name="kurir" class="w-full rounded-lg text-black p-2" required>
                        <option value="" disabled selected hidden>Pilih Kurir Pengiriman</option>
                        <option value="JNE">JNE</option>
                        <option value="J&T">J&T</option>
                        <option value="SiCepat">SiCepat</option>
                        <option value="AnterAja">AnterAja</option>
                        <option value="NinjaXpress">NinjaXpress</option>
                    </select>
                </div>

                {{-- Jumlah & Total --}}
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex-1">
                        <label class="block mb-1">Jumlah</label>
                        <input 
                            type="number" 
                            name="jumlah" 
                            id="jumlah" 
                            value="1" 
                            min="1" 
                            max="{{ $produk->stok }}"
                            class="w-full rounded-lg text-black p-2" 
                            required
                        >
                    </div>

                    <div class="flex-1">
                        <label class="block mb-1">Total Harga</label>
                        <input 
                            type="text" 
                            id="total-harga" 
                            readonly
                            value="Rp {{ number_format($produk->harga, 0, ',', '.') }}"
                            class="w-full rounded-lg text-black p-2 bg-gray-200 cursor-not-allowed"
                        >
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="mb-4">
                    <label class="block mb-1">Metode Pembayaran</label>
                    <div class="border border-gray-600 rounded-lg">
                        <label class="flex items-center gap-3 p-3 border-b border-gray-600 cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="COD" checked>
                            <span>Bayar di Tempat (COD) — Bayar langsung saat kurir tiba</span>
                        </label>
                        <label class="flex items-center gap-3 p-3 cursor-pointer">
                            <input type="radio" name="metode_pembayaran" value="Transfer">
                            <span>Transfer Bank</span>
                        </label>
                    </div>
                </div>

            

                {{-- Tombol --}}
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold">
                    Checkout Sekarang
                </button>
            </form>
        </div>
    </div>

    {{-- Script Interaktif --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const metodeRadios = document.querySelectorAll('input[name="metode_pembayaran"]');
            const rekeningField = document.getElementById('rekening-field');
            const jumlahInput = document.getElementById('jumlah');
            const totalHargaInput = document.getElementById('total-harga');
            const hargaSatuan = {{ $produk->harga }};

            // ✅ Toggle kolom rekening
            metodeRadios.forEach(radio => {
                radio.addEventListener('change', function () {
                    rekeningField.classList.toggle('hidden', this.value !== 'Transfer');
                });
            });

            // ✅ Kalkulasi total harga real-time
            jumlahInput.addEventListener('input', function () {
                const jumlah = parseInt(this.value) || 1;
                const total = hargaSatuan * jumlah;
                totalHargaInput.value = 'Rp ' + total.toLocaleString('id-ID');
            });
        });
    </script>
</x-app-layout>
