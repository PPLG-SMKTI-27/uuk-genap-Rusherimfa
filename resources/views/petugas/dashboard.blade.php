<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-green-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg">Petugas Panel</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('petugas.products.index') }}" class="text-green-200 hover:text-white">Produk</a>
            <a href="{{ route('petugas.transactions.index') }}" class="text-green-200 hover:text-white">Transaksi</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-green-300 hover:text-white cursor-pointer">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl border-l-4 border-green-600 px-6 py-5 mb-6 shadow-sm">
            <h2 class="text-xl font-bold text-green-900">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ now()->format('d/m/Y') }} - Panel Petugas</p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 text-sm">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-green-500">
                <p class="text-xs text-gray-500 mb-1">Total Produk</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalProducts }}</p>
                <p class="text-xs text-gray-400 mt-1">produk terdaftar</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-red-500">
                <p class="text-xs text-gray-500 mb-1">Stok Habis</p>
                <p class="text-3xl font-bold text-gray-800">{{ $outOfStock }}</p>
                <p class="text-xs text-gray-400 mt-1">perlu restock</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 border-t-4 border-yellow-500">
                <p class="text-xs text-gray-500 mb-1">Stok Menipis</p>
                <p class="text-3xl font-bold text-gray-800">{{ $lowStock }}</p>
                <p class="text-xs text-gray-400 mt-1">stok kurang dari 5</p>
            </div>
        </div>

        <p class="text-sm font-semibold text-gray-600 mb-3">Menu Cepat</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('petugas.products.index') }}"
               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
                Kelola Produk
            </a>
            <a href="{{ route('petugas.transactions.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
                Buat Transaksi
            </a>
            <a href="{{ route('petugas.transactions.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg">
                Riwayat Transaksi
            </a>
        </div>

    </div>
</body>
</html>
