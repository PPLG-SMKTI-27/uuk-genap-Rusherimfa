<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">


    <nav class="bg-blue-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg">&#9632; ANDIKSS PANELL</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ url('/admin/dashboard') }}" class="text-blue-200 hover:text-white transition">Dashboard</a>
            <a href="{{ route('admin.transactions.index') }}" class="text-blue-200 hover:text-white transition">Transaksi</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-blue-300 hover:text-white transition cursor-pointer">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-8">

      
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Kelola Produk</h1>
            <a href="{{ route('admin.products.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition">
                + Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-5 text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left">Harga</th>
                        <th class="px-4 py-3 text-left">Stok</th>
                        <th class="px-4 py-3 text-left">Satuan</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $index => $product)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-500">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $product->product_name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $product->category->category_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-700">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($product->stock == 0)
                                    <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-0.5 rounded-full">Habis</span>
                                @elseif($product->stock <= 5)
                                    <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2 py-0.5 rounded-full">{{ $product->stock }}</span>
                                @else
                                    <span class="text-gray-700">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $product->unit }}</td>
                            <td class="px-4 py-3 flex gap-2">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-400">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
