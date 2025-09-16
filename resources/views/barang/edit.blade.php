<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-white">
            Edit Barang
        </h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-16">
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 shadow-2xl rounded-2xl p-8">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Nama Barang --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                </div>

                {{-- Lab --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Lab</label>
                    <select name="barang_lab"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                        <option value="1" {{ $barang->barang_lab == 1 ? 'selected' : '' }}>Lab 1</option>
                        <option value="2" {{ $barang->barang_lab == 2 ? 'selected' : '' }}>Lab 2</option>
                        <option value="3" {{ $barang->barang_lab == 3 ? 'selected' : '' }}>Lab 3</option>
                        {{-- Tambah lab lain sesuai kebutuhan --}}
                    </select>
                </div>

                {{-- Gambar Barang --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Foto Barang</label>
                    <input type="file" name="gambar_barang"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 bg-white file:bg-green-500 file:text-white hover:file:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                    @if($barang->gambar_barang)
                        <img src="{{ asset('storage/'.$barang->gambar_barang) }}" class="mt-3 h-28 w-auto object-contain rounded-lg">
                    @endif
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-white mb-1">Status</label>
                    <select name="status_barang"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-500 shadow-sm">
                        <option value="tersedia" {{ $barang->status_barang == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ $barang->status_barang == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="rusak" {{ $barang->status_barang == 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('barang.index') }}" 
                       class="px-5 py-2 rounded-xl bg-white text-black hover:bg-gray-300 transition">
                       Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-2 rounded-xl bg-black bg-gradient-to-r from-green-500 to-emerald-600 text-white font-semibold shadow-lg hover:scale-105 hover:shadow-green-400/50 transition">
                            Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
