<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Barang Dashboard') }}
            </h2>
            <div class="text-sm text-gray-600 dark:text-gray-400">
                Total Barang: {{ $barangs->total() }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <section class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 p-6 rounded-xl shadow-sm">
                <div class="mx-auto max-w-screen-xl">
                    <div class="bg-white dark:bg-gray-800 relative shadow-xl sm:rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
                        
                        {{-- Search & Add --}}
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-800 dark:to-gray-700 border-b border-gray-200 dark:border-gray-600">
                            <div class="flex flex-col md:flex-row items-center justify-between p-6 space-y-4 md:space-y-0">
                                <form action="{{ route('barang.index') }}" method="GET" class="flex items-center w-full md:w-1/2">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Search barang by name or lab..."
                                        class="bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 text-gray-900 dark:text-white text-sm rounded-xl block w-full pl-4 pr-4 py-2 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </form>
                                <a href="{{ route('barang.create') }}" 
                                    class="flex items-center justify-center text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg text-sm">
                                        Add Barang
                                </a>
                            </div>
                        </div>

                        {{-- Table --}}
                        <div class="overflow-x-auto">
                            @if($barangs->count() > 0)
                                <table class="w-full text-sm text-left">
                                    <thead class="text-xs font-semibold text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-600">
                                        <tr>
                                            <th class="px-6 py-4 font-bold">Nama Barang</th>
                                            <th class="px-6 py-4 font-bold">Lab</th>
                                            <th class="px-6 py-4 font-bold">Status</th>
                                            <th class="px-6 py-4 font-bold text-center">Gambar</th>
                                            <th class="px-6 py-4 font-bold text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach ($barangs as $b)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                                                <td class="px-6 py-4">
                                                    <span class="font-semibold text-gray-900 dark:text-white">{{ $b->nama_barang }}</span>
                                                    <p class="text-xs text-gray-900 dark:text-white mt-1">ID: #{{ $b->id }}</p>
                                                </td>
                                                <td class="px-6 py-4 text-gray-900 dark:text-white">
                                                    {{ $b->barang_lab }}
                                                </td>
                                                <td class="px-6 py-4">
                                                    @if($b->status_barang == 'tersedia')
                                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">Tersedia</span>
                                                    @elseif($b->status_barang == 'dipinjam')
                                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">Dipinjam</span>
                                                    @else
                                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">Rusak</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    @if($b->gambar_barang)
                                                        <img src="{{ asset('storage/'.$b->gambar_barang) }}" class="h-20 w-auto object-contain rounded-lg mx-auto">
                                                    @else
                                                        <div class="h-20 w-20 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600 mx-auto">
                                                            No Image
                                                        </div>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex items-center justify-center space-x-2">
                                                        <a href="{{ route('barang.edit', $b->id) }}" 
                                                            class="px-3 py-1 text-sm font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition">
                                                            Edit
                                                        </a>
                                                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-3 py-1 text-sm font-medium bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="p-6">
                                    <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg">
                                        <p class="font-bold">No Results Found</p>
                                        <p>We couldn't find any barang matching your search.</p>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Pagination --}}
                        <div class="bg-gray-50 dark:bg-gray-700 px-6 py-4 border-t border-gray-200 dark:border-gray-600">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-600 dark:text-gray-400">
                                    Showing {{ $barangs->firstItem() ?? 0 }} to {{ $barangs->lastItem() ?? 0 }} of {{ $barangs->total() }} results
                                </div>
                                <div class="pagination-wrapper">
                                    {{ $barangs->links() }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
