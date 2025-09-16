{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @php
        $hasBuild = file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'));
    @endphp

    @if ($hasBuild)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.4/dist/tailwind.min.css" rel="stylesheet">
    @endif
</head>
<body class="antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <div class="min-h-screen flex flex-col">

     
        @if (Route::has('login'))
            <nav class="flex justify-end p-6">
                <div class="space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-lg bg-gray-200 text-gray-800 hover:bg-gray-300">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>
        @endif 

        {{-- Konten utama --}}
        <main class="flex-1 flex flex-col items-center justify-center px-6 py-12">
            <h1 class="text-4xl font-bold mb-8">
                Selamat Datang di {{ config('app.name', 'Laravel') }}
            </h1>

            {{-- Grid barang --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full max-w-6xl">
                @foreach ($barangs as $barang)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-4">
                        <img src="{{ $barang->gambar_barang ? asset('storage/'.$barang->gambar_barang) : 'https://via.placeholder.com/300' }}"
                             alt="{{ $barang->nama_barang }}"
                             class="rounded-lg mb-3 w-full h-48 object-cover">
                        <h2 class="text-lg font-semibold">{{ $barang->nama_barang }}</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-2">
                            Lab: {{ $barang->barang_lab }}
                        </p>
                        <p class="text-sm mb-3">
                            Status:
                            <span class="font-medium {{ $barang->status_barang == 'tersedia' ? 'text-green-500' : 'text-red-500' }}">
                                {{ ucfirst($barang->status_barang) }}
                            </span>
                        </p>
                        <a href="{{ route('transaksi.create', ['barang' => $barang->id]) }}"
                           class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700
                           {{ $barang->status_barang !== 'tersedia' ? 'opacity-50 pointer-events-none' : '' }}">
                            Pinjam
                        </a>
                    </div>
                @endforeach
            </div>
        </main>
    </div>
</body>
</html>
