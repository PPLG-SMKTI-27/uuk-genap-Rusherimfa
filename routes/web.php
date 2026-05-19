<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\TransactionsController;
use App\Http\Controllers\PetugasProductController;
use App\Http\Controllers\PetugasTransactionController;
use App\Models\products;
use App\Models\Transaction;


Route::get('/', function () {
  return view('welcome');
});

// Route::get('/dashboard', function () {
//  return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

  Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
      return redirect('/admin/dashboard');
    }

    return redirect('/petugas/dashboard');
  })->name('dashboard');

  Route::get('/admin/dashboard', function () {
    $totalProducts      = products::count();
    $totalTransactions  = Transaction::count();
    $todayTransactions  = Transaction::whereDate('created_at', today())->count();
    $todayRevenue       = Transaction::whereDate('created_at', today())->where('status', 'completed')->sum('total_price');
    $recentTransactions = Transaction::latest()->take(5)->get();

    return view('admin.dashboard', compact(
        'totalProducts', 'totalTransactions',
        'todayTransactions', 'todayRevenue', 'recentTransactions'
    ));
  })->middleware('role:admin');

  Route::get('/petugas/dashboard', function () {
    $totalProducts = products::count();
    $outOfStock    = products::where('stock', 0)->count();
    $lowStock      = products::where('stock', '>', 0)->where('stock', '<=', 5)->count();

    return view('petugas.dashboard', compact('totalProducts', 'outOfStock', 'lowStock'));
  })->middleware('role:petugas');

  Route::get('/petugas/kelola-produk', [ProductsController::class, 'index'])
  ->middleware('role:petugas')->name('petugas.kelola-produk');

  Route::get('/petugas/create', [ProductsController::class, 'create'])
  ->middleware('role:petugas')->name('petugas.create');

   Route::post('/petugas/store', [ProductsController::class, 'store'])
  ->middleware('role:petugas')->name('petugas.store');

  Route::resource('petugas/product', ProductsController::class);

  // Petugas - Produk
  Route::resource('petugas/products', PetugasProductController::class)
    ->middleware('role:petugas')
    ->names([
      'index'   => 'petugas.products.index',
      'create'  => 'petugas.products.create',
      'store'   => 'petugas.products.store',
      'edit'    => 'petugas.products.edit',
      'update'  => 'petugas.products.update',
      'destroy' => 'petugas.products.destroy',
    ])->except(['show']);

  // Petugas - Transaksi
  Route::resource('petugas/transactions', PetugasTransactionController::class)
    ->middleware('role:petugas')
    ->names([
      'index'   => 'petugas.transactions.index',
      'create'  => 'petugas.transactions.create',
      'store'   => 'petugas.transactions.store',
      'show'    => 'petugas.transactions.show',
      'edit'    => 'petugas.transactions.edit',
      'update'  => 'petugas.transactions.update',
      'destroy' => 'petugas.transactions.destroy',
    ]);
  
  Route::resource('admin/transactions', TransactionsController::class)->names([
    'index'   => 'admin.transactions.index',
    'create'  => 'admin.transactions.create',
    'store'   => 'admin.transactions.store',
    'show'    => 'admin.transactions.show',
    'edit'    => 'admin.transactions.edit',
    'update'  => 'admin.transactions.update',
    'destroy' => 'admin.transactions.destroy',
  ]);
  Route::get('/admin/products', [ProductsController::class,'index'])->name('admin.products.index');
  Route::get('/admin/products/create', [ProductsController::class, 'create'])->name('admin.products.create');
  Route::post('/admin/products', [ProductsController::class, 'store'])->name('admin.products.store');
  Route::get('/admin/products/{product}/edit', [ProductsController::class, 'edit'])->name('admin.products.edit');
  Route::put('/admin/products/{product}', [ProductsController::class, 'update'])->name('admin.products.update');
  Route::delete('/admin/products/{product}', [ProductsController::class, 'destroy'])->name('admin.products.destroy');
  

});

Route::middleware('auth')->group(function () {
  Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
  Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
  Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

