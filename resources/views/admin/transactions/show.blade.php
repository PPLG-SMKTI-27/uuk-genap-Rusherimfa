<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi</title>
</head>
<body>

<nav class="navbar">
    <div class="brand">&#9632; ANDIXSS LINUXX</div>
    <div>
        <a href="{{ route('admin.transactions.index') }}">← Kembali ke Daftar</a>
    </div>
</nav>

<div class="container">

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="page-header">
        <h1>Detail Transaksi</h1>
        <div class="actions">
            <a href="{{ route('admin.transactions.edit', $transaction) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('admin.transactions.destroy', $transaction) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    <div class="card">
        <h2>Informasi Transaksi</h2>
        <div class="info-grid">
            <div class="info-item">
                <label>No. Transaksi</label>
                <span>{{ $transaction->transaction_no }}</span>
            </div>
            <div class="info-item">
                <label>Tanggal</label>
                <span>{{ \Carbon\Carbon::parse($transaction->date)->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <label>Nama Pelanggan</label>
                <span>{{ $transaction->customer_name }}</span>
            </div>
            <div class="info-item">
                <label>Status</label>
                <span><span class="badge badge-{{ $transaction->status }}">{{ ucfirst($transaction->status) }}</span></span>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Detail Produk</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga Satuan</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->transactionDetails as $i => $detail)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $detail->product->product_name ?? '-' }}</td>
                        <td>{{ $detail->product->category->category_name ?? '-' }}</td>
                        <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                        <td>{{ $detail->quantity }} {{ $detail->product->unit ?? '' }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="5" style="text-align:right;">Total</td>
                    <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
