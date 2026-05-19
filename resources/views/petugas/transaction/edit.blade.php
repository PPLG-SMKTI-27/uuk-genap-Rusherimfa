

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi</title>
    
</head>
<body>

<nav class="navbar">
    <div class="brand">&#9632; Admin Panel</div>
    <div>
        <a href="{{ route('admin.transactions.show', $transaction) }}">← Kembali</a>
    </div>
</nav>

<div class="container">
    <h1>Edit Transaksi</h1>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.transactions.update', $transaction) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <h2>Informasi Transaksi</h2>
            <div class="form-row">
                <div class="form-group">
                    <label>No. Transaksi</label>
                    <input type="text" value="{{ $transaction->transaction_no }}" readonly>
                </div>
                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="date" value="{{ old('date', $transaction->date) }}" class="{{ $errors->has('date') ? 'is-invalid' : '' }}">
                    @error('date') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Nama Pelanggan</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $transaction->customer_name) }}" class="{{ $errors->has('customer_name') ? 'is-invalid' : '' }}">
                    @error('customer_name') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
                        @foreach(['pending','completed','cancelled'] as $s)
                            <option value="{{ $s }}" {{ old('status', $transaction->status) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card">
            <h2>Detail Produk</h2>

            @error('products') <div class="error" style="margin-bottom:10px;">{{ $message }}</div> @enderror

            <div id="product-list"></div>

            <button type="button" class="btn-add" onclick="addProductRow()">+ Tambah Produk</button>

            <div class="total-box">
                Total: Rp <span id="grand-total">0</span>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.transactions.show', $transaction) }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Update Transaksi</button>
        </div>
    </form>
</div>

<script>
    const productData = @json($products->keyBy('id'));

    // Data detail transaksi yang sudah ada
    const existingDetails = @json($transaction->transactionDetails->map(fn($d) => [
        'product_id' => $d->product_id,
        'quantity'   => $d->quantity,
    ]));

    let rowIndex = 0;

    function addProductRow(selectedId = '', qty = 1) {
        const list = document.getElementById('product-list');
        const div = document.createElement('div');
        div.className = 'product-row';
        div.dataset.index = rowIndex;

        let options = '<option value="">-- Pilih Produk --</option>';
        for (const id in productData) {
            const p = productData[id];
            const sel = (id == selectedId) ? 'selected' : '';
            options += `<option value="${id}" ${sel} data-price="${p.price}" data-stock="${p.stock}">
                ${p.product_name} (Stok: ${p.stock} ${p.unit})
            </option>`;
        }

        div.innerHTML = `
            <div>
                <label>Produk</label>
                <select name="products[${rowIndex}][product_id]" onchange="onProductChange(this)" required>
                    ${options}
                </select>
            </div>
            <div>
                <label>Harga Satuan</label>
                <input type="text" readonly class="unit-price" value="">
            </div>
            <div>
                <label>Qty</label>
                <input type="number" name="products[${rowIndex}][quantity]" value="${qty}" min="1" class="qty-input" oninput="calcRow(this)" required>
            </div>
            <div>
                <label>Subtotal</label>
                <input type="text" readonly class="subtotal" value="">
            </div>
            <button type="button" class="btn-remove" onclick="removeRow(this)">✕</button>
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
        const row = sel.closest('.product-row');
        const opt = sel.options[sel.selectedIndex];
        const price = opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
        const stock = opt.dataset.stock ? parseInt(opt.dataset.stock) : 0;
        row.querySelector('.unit-price').value = price > 0 ? 'Rp ' + formatNumber(price) : '';
        row.querySelector('.qty-input').max = stock;
        calcRow(row.querySelector('.qty-input'));
    }

    function calcRow(qtyInput) {
        const row = qtyInput.closest('.product-row');
        const sel = row.querySelector('select');
        const opt = sel.options[sel.selectedIndex];
        const price = opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
        const qty   = parseInt(qtyInput.value) || 0;
        const sub   = price * qty;
        row.querySelector('.subtotal').value = sub > 0 ? 'Rp ' + formatNumber(sub) : '';
        updateGrandTotal();
    }

    function removeRow(btn) {
        btn.closest('.product-row').remove();
        updateGrandTotal();
    }

    function updateGrandTotal() {
        let total = 0;
        document.querySelectorAll('.product-row').forEach(row => {
            const sel = row.querySelector('select');
            const opt = sel.options[sel.selectedIndex];
            const price = opt && opt.dataset.price ? parseFloat(opt.dataset.price) : 0;
            const qty   = parseInt(row.querySelector('.qty-input').value) || 0;
            total += price * qty;
        });
        document.getElementById('grand-total').textContent = formatNumber(total);
    }

    function formatNumber(n) {
        return n.toLocaleString('id-ID');
    }

    // Load existing details atau old input
    @if(old('products'))
        @foreach(old('products') as $i => $item)
            addProductRow('{{ $item['product_id'] ?? '' }}', {{ $item['quantity'] ?? 1 }});
        @endforeach
    @else
        existingDetails.forEach(d => addProductRow(d.product_id, d.quantity));
    @endif
</script>

</body>
</html>
