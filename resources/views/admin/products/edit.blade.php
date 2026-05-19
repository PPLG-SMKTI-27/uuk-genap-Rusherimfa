<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

</head>
<body>
    <h1>Edit Produk</h1>
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary" style="margin-bottom:16px; display:inline-block;">← Kembali</a>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id" class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->category_name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="product_name">Nama Produk</label>
            <input type="text" name="product_name" id="product_name"
                   value="{{ old('product_name', $product->product_name) }}"
                   class="{{ $errors->has('product_name') ? 'is-invalid' : '' }}">
            @error('product_name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="price">Harga (Rp)</label>
            <input type="number" name="price" id="price"
                   value="{{ old('price', $product->price) }}" min="0" step="100"
                   class="{{ $errors->has('price') ? 'is-invalid' : '' }}">
            @error('price') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="stock">Stok</label>
            <input type="number" name="stock" id="stock"
                   value="{{ old('stock', $product->stock) }}" min="0"
                   class="{{ $errors->has('stock') ? 'is-invalid' : '' }}">
            @error('stock') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="unit">Satuan</label>
            <select name="unit" id="unit" class="{{ $errors->has('unit') ? 'is-invalid' : '' }}">
                <option value="">-- Pilih Satuan --</option>
                @foreach(['pcs', 'box', 'kg', 'liter'] as $unit)
                    <option value="{{ $unit }}" {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                @endforeach
            </select>
            @error('unit') <div class="error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</body>
</html>
