<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi</title>
    
</head>
<body>

<nav class="navbar">
    <div class="brand">&#9632; ANDIXX LINUXX</div>
    <div>
        <a href="{{ route('admin.products.index') }}">Produk</a>
        <a href="{{ route('admin.transactions.index') }}">Transaksi</a>
        <a href="/admin/dashboard">Dashboard</a>
        <form class="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    <div class="page-header">
        <h1>Kelola Transaksi</h1>
        <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form class="search-bar" method="GET">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. transaksi atau nama pelanggan...">
        <button type="submit">Cari</button>
        @if($search)
            <a href="{{ route('admin.transactions.index') }}" class="btn" style="background:#6b7280;color:#fff;">Reset</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>No. Transaksi</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $i => $trx)
                <tr>
                    <td>{{ $transactions->firstItem() + $i }}</td>
                    <td>{{ $trx->transaction_no }}</td>
                    <td>{{ $trx->customer_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->date)->format('d/m/Y') }}</td>
                    <td>Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $trx->status }}">{{ ucfirst($trx->status) }}</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.transactions.show', $trx) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('admin.transactions.edit', $trx) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.transactions.destroy', $trx) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini? Stok produk akan dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#9ca3af; padding:20px;">Belum ada transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $transactions->links() }}
    </div>
</div>

</body>
</html>
