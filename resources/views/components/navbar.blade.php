<nav class="bg-blue-900 text-white px-6 py-4 flex justify-between items-center shadow">
        <span class="font-bold text-lg">&#9632; ANDIXXXX PANELLSSS</span>
        <div class="flex items-center gap-6 text-sm">
            <a href="{{ route('admin.products.index') }}" class="text-blue-200 hover:text-white transition">Produk</a>
            <a href="{{ route('admin.transactions.index') }}" class="text-blue-200 hover:text-white transition">Transaksi</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-blue-300 hover:text-white transition cursor-pointer">Logout</button>
            </form>
        </div>
</nav>