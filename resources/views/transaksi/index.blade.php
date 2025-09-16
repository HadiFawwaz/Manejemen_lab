<x-app-layout>
    <h3 class="font-semibold text-lg text-gray-800 dark:text-gray-200 mb-4">Daftar Peminjaman</h3>

    @if(session('success'))
        <div class="mb-4 p-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 dark:border-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">#</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Nama Barang</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Peminjam</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Jumlah</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Tanggal Pinjam</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Tanggal Kembali</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Status</th>
                    <th class="px-4 py-2  text-gray-700 dark:text-gray-200 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-900">
                @forelse($transaksis as $index => $t)
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ $index + 1 }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ $t->barang->nama_barang }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ $t->nama_peminjam }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ $t->jumlah_pinjam }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ $t->tanggal_pinjam }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ $t->tanggal_kembali ?? '-' }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">{{ ucfirst($t->status_transaksi) }}</td>
                        <td class="px-4  text-gray-700 dark:text-gray-200 py-2">
                            @if($t->status_transaksi == 'pending')
                                <form action="{{ route('transaksi.accept', $t->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded">Accept</button>
                                </form>
                                <form action="{{ route('transaksi.decline', $t->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Decline</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-2 text-center text-gray-500">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
