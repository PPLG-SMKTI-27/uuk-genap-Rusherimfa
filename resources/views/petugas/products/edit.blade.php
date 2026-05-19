<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-green-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg">Petugas Panel</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('petugas.products.index') }}" class="text-green-200 hover:text-white">Kembali</a>
        </div>
    </nav>

    <div class="max-w-xl mx-auto px-4 py-8">

        <h1 class="text-xl font-bold text-gray-800 mb-6">Edit Produk</h1>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <form action="{{ route('petugas.products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="category_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('category_id') ? 'border-red-400' : '' }}">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('product_name') ? 'border-red-400' : '' }}">
                    @error('product_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="100"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('price') ? 'border-red-400' : '' }}">
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Stok</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('stock') ? 'border-red-400' : '' }}">
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Satuan</label>
                    <select name="unit"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('unit') ? 'border-red-400' : '' }}">
                        <option value="">-- Pilih Satuan --</option>
                        @foreach(['pcs', 'box', 'kg', 'liter'] as $unit)
                            <option value="{{ $unit }}" {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                        @endforeach
                    </select>
                    @error('unit') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-lg">
                        Update
                    </button>
                    <a href="{{ route('petugas.products.index') }}"
                       class="bg-gray-400 hover:bg-gray-500 text-white text-sm font-semibold px-5 py-2 rounded-lg">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>
</body>
</html>
