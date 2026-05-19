<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Baru</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-green-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg">Petugas Panel</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('petugas.transactions.index') }}" class="text-green-200 hover:text-white">Kembali</a>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 py-8">

        <h1 class="text-xl font-bold text-gray-800 mb-6">Transaksi Baru</h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('error') }}</div>
        @endif

        <form action="{{ route('petugas.transactions.store') }}" method="POST" id="transaction-form">
            @csrf

            {{-- Info Transaksi --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
                <h2 class="text-sm font-bold text-gray-700 mb-4 pb-2 border-b border-gray-100">Informasi Transaksi</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">No. Transaksi</label>
                        <input type="text" name="transaction_no" value="{{ old('transaction_no', $transactionNo) }}" readonly
                               class="w-full border border-gray-200 bg-gray-50 rounded-lg px-3 py-2 text-sm text-gray-500">
                        @error('transaction_no') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal</label>
                        <input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('date') ? 'border-red-400' : '' }}">
                        @error('date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Pelanggan</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Masukkan nama pelanggan"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 {{ $errors->has('customer_name') ? 'border-red-400' : '' }}">
                        @error('customer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Detail Produk --}}
            <div class="bg-white rounded-xl shadow-sm p-6 mb-4">
                <h2 class="text-sm font-bold text-gray-700 mb-4 pb-2 border-b border-gray-100">Detail Produk</h2>

                @error('products') <p class="text-red-500 text-xs mb-3">{{ $message }}</p> @enderror

                <div id="product-list" class="space-y-3 mb-4"></div>

                <button type="button" onclick="addProductRow()"
                        class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                    Tambah Produk
                </button>

                <div class="text-right mt-4 pt-4 border-t border-gray-100">
                    <span class="text-sm text-gray-500">Total: </span>
                    <span class="text-lg font-bold text-gray-800">Rp <span id="grand-total">0</span></span>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('petugas.transactions.index') }}"
                   class="bg-gray-400 hover:bg-gray-500 text-white text-sm font-semibold px-5 py-2 rounded-lg">
                    Batal
                </a>
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-lg">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>

    <script>
        const productData = @json($products->keyBy('id'));
        let rowIndex = 0;

        function addProductRow(selectedId = '', qty = 1) {
            const list = document.getElementById('product-list');
            const div  = document.createElement('div');
            div.className = 'grid grid-cols-12 gap-2 items-end bg-gray-50 border border-gray-200 rounded-lg p-3';
            div.dataset.index = rowIndex;

            let options = '<option value="">-- Pilih Produk --</option>';
            for (const id in productData) {
                const p   = productData[id];
                const sel = (id == selectedId) ? 'selected' : '';
                options  += `<option value="${id}" ${sel} data-price="${p.price}" data-stock="${p.stock}">${p.product_name} (Stok: ${p.stock} ${p.unit})</option>`;
            }

            div.innerHTML = `
                <div class="col-span-5">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Produk</label>
                    <select name="products[${rowIndex}][product_id]" onchange="onProductChange(this)" required
                            class="w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
                        ${options}
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Harga</label>
                    <input type="text" readonly class="unit-price w-full border border-gray-200 bg-white rounded-lg px-2 py-1.5 text-sm text-gray-500" value="">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Qty</label>
                    <input type="number" name="products[${rowIndex}][quantity]" value="${qty}" min="1"
                           class="qty-input w-full border border-gray-300 rounded-lg px-2 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400"
                           oninput="calcRow(this)" required>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Subtotal</label>
                    <input type="text" readonly class="subtotal w-full border border-gray-200 bg-white rounded-lg px-2 py-1.5 text-sm text-gray-500" value="">
                </div>
                <div class="col-span-1 flex items-end">
                    <button type="button" onclick="removeRow(this)"
                            class="w-full bg-red-500 hover:bg-red-600 text-white text-sm font-bold py-1.5 rounded-lg">X</button>
                </div>
            `;

            list.appendChild(div);

            if (selectedId) {
                const sel = div.querySelector('select');
                sel.dispatchEvent(new Event('change'));
                div.querySelector('.qty-input').value = qty;
                calcRow(div.querySelector('.qty-input'));
            }

            rowIndex++;
            updateGrandTotal();
        }

        function onProductChange(sel) {
            const row   = sel.closest('[data-index]');
            const opt   = sel.options[sel.selectedIndex];
            const price = opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
            const stock = opt.dataset.stock ? parseInt(opt.dataset.stock) : 0;
            row.querySelector('.unit-price').value = price > 0 ? 'Rp ' + fmt(price) : '';
            row.querySelector('.qty-input').max    = stock;
            calcRow(row.querySelector('.qty-input'));
        }

        function calcRow(qtyInput) {
            const row   = qtyInput.closest('[data-index]');
            const sel   = row.querySelector('select');
            const opt   = sel.options[sel.selectedIndex];
            const price = opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
            const qty   = parseInt(qtyInput.value) || 0;
            const sub   = price * qty;
            row.querySelector('.subtotal').value = sub > 0 ? 'Rp ' + fmt(sub) : '';
            updateGrandTotal();
        }

        function removeRow(btn) {
            btn.closest('[data-index]').remove();
            updateGrandTotal();
        }

        function updateGrandTotal() {
            let total = 0;
            document.querySelectorAll('[data-index]').forEach(row => {
                const sel   = row.querySelector('select');
                const opt   = sel.options[sel.selectedIndex];
                const price = opt && opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
                const qty   = parseInt(row.querySelector('.qty-input').value) || 0;
                total += price * qty;
            });
            document.getElementById('grand-total').textContent = fmt(total);
        }

        function fmt(n) { return n.toLocaleString('id-ID'); }

        @if(old('products'))
            @foreach(old('products') as $i => $item)
                addProductRow('{{ $item['product_id'] ?? '' }}', {{ $item['quantity'] ?? 1 }});
            @endforeach
        @else
            addProductRow();
        @endif
    </script>

</body>
</html>
