<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-green-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg">Petugas Panel</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="/petugas/dashboard" class="text-green-200 hover:text-white">Dashboard</a>
            <a href="{{ route('petugas.products.index') }}" class="text-green-200 hover:text-white">Produk</a>
            <a href="{{ route('petugas.transactions.index') }}" class="text-white font-semibold">Transaksi</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-green-300 hover:text-white cursor-pointer">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto px-4 py-8">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-xl font-bold text-gray-800">Riwayat Transaksi</h1>
            <a href="{{ route('petugas.transactions.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                Transaksi Baru
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('error') }}</div>
        @endif

        <form method="GET" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. transaksi atau nama pelanggan..."
                   class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-green-400">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded-lg">Cari</button>
            @if($search)
                <a href="{{ route('petugas.transactions.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white text-sm px-4 py-2 rounded-lg">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">No. Transaksi</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $i => $trx)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-500">{{ $transactions->firstItem() + $i }}</td>
                            <td class="px-4 py-3 font-medium text-gray-800">{{ $trx->transaction_no }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $trx->customer_name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($trx->date)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-700">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($trx->status === 'completed')
                                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-2 py-0.5 rounded-full">Completed</span>
                                @elseif($trx->status === 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2 py-0.5 rounded-full">Pending</span>
                                @else
                                    <span class="bg-red-100 text-red-700 text-xs font-semibold px-2 py-0.5 rounded-full">Cancelled</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('petugas.transactions.show', $trx) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white text-xs font-semibold px-3 py-1.5 rounded">
                                        Detail
                                    </a>
                                    <a href="{{ route('petugas.transactions.edit', $trx) }}"
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-1.5 rounded">
                                        Edit
                                    </a>
                                    <form action="{{ route('petugas.transactions.destroy', $trx) }}" method="POST"
                                          onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>

    </div>
</body>
</html>
