<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-blue-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg"> ANDIXXXX PANELLSSS</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('admin.products.index') }}" class="text-blue-200 hover:text-white transition">Produk</a>
            <a href="{{ route('admin.transactions.index') }}" class="text-blue-200 hover:text-white transition">Transaksi</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-blue-300 hover:text-white transition cursor-pointer">Logout</button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 py-8">

        <div class="bg-white rounded-xl border-l-4 border-blue-600 px-6 py-5 mb-6 shadow-sm">
            <h2 class="text-xl font-bold text-blue-900">Konniciwa Abang Abang, {{ auth()->user()->name }}</h2>
            <p class="text-gray-500 text-sm mt-1">{{ now()->translatedFormat('l, d F Y') }} &mdash; Panel ANDIKSS ADMIN </p>
        </div>


        @if(session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6 text-sm">{{ session('success') }}</div>
        @endif

    
      
        <p class="text-sm font-bold text-gray-600 mb-3">Menu Hayai</p>
        <div class="flex flex-wrap gap-3 mb-8">
            <a href="{{ route('admin.products.index') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                + Kelola Produk
            </a>
            <a href="{{ route('admin.transactions.index') }}"
               class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                + Kelola Transaksi
            </a>
        </div>

        <p class="text-sm font-bold text-gray-600 mb-3">Transaksi Terbaru</p>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 font-semibold">
                    <tr>
                        <th class="px-4 py-3 text-left">No. Transaksi</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentTransactions as $trx)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 font-mono text-gray-700">{{ $trx->transaction_no }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $trx->customer_name }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ \Carbon\Carbon::parse($trx->date)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-gray-700">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if($trx->status === 'completed')
                                    <span class="bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full">Completed</span>
                                @elseif($trx->status === 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 text-xs font-semibold px-2.5 py-1 rounded-full">Pending</span>
                                @else
                                    <span class="bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>

