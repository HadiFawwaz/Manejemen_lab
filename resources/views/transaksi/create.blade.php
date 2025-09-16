<x-app-layout>
    <h3 class="font-semibold text-lg text-gray-700 dark:text-gray-200 mb-4">Form Peminjaman Barang</h3>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-200">Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-200">Barang</label>
            <select name="barang_id" class="w-full border rounded p-2" required>
                <option value="">Pilih Barang</option>
                @foreach($barangs as $barang)
                    <option value="{{ $barang->id }}">{{ $barang->nama_barang }} ({{ $barang->status_barang }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-200">Jumlah</label>
            <input type="number" name="jumlah_pinjam" min="1" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-200">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 dark:text-gray-200">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="w-full border rounded p-2">
        </div>

        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Pinjam</button>
    </form>
</x-app-layout>
