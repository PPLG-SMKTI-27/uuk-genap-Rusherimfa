<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\Transaction;
use App\Models\TransactionsDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasTransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $transactions = Transaction::when($search, function ($query, $search) {
                $query->where('transaction_no', 'like', "%{$search}%")
                      ->orWhere('customer_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.transaction.index', compact('transactions', 'search'));
    }

    public function create()
    {
        $products = products::with('category')->where('stock', '>', 0)->orderBy('product_name')->get();
        $transactionNo = 'TRX-' . date('Ymd') . '-' . str_pad(
            Transaction::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT
        );
        return view('petugas.transaction.create', compact('products', 'transactionNo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaction_no'                => 'required|string|unique:transactions,transaction_no',
            'date'                          => 'required|date',
            'customer_name'                 => 'required|string|max:255',
            'products'                      => 'required|array|min:1',
            'products.*.product_id'         => 'required|exists:products,id',
            'products.*.quantity'           => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $totalPrice = 0;
            $details    = [];

            foreach ($request->products as $item) {
                $product = products::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return back()->withInput()
                        ->with('error', "Stok produk '{$product->product_name}' tidak mencukupi. Stok tersedia: {$product->stock}");
                }

                $subtotal     = $product->price * $item['quantity'];
                $totalPrice  += $subtotal;
                $details[]    = [
                    'product_id' => $product->id,
                    'quantity'   => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal'   => $subtotal,
                ];

                $product->decrement('stock', $item['quantity']);
            }

            $transaction = Transaction::create([
                'transaction_no' => $request->transaction_no,
                'date'           => $request->date,
                'customer_name'  => $request->customer_name,
                'total_price'    => $totalPrice,
                'status'         => 'completed',
            ]);

            foreach ($details as $detail) {
                $detail['transaction_id'] = $transaction->id;
                TransactionsDetails::create($detail);
            }

            DB::commit();

            return redirect()->route('petugas.transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('transactionDetails.product.category');
        return view('petugas.transaction.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $transaction->load('transactionDetails.product');
        $products = products::with('category')->orderBy('product_name')->get();
        return view('petugas.transaction.edit', compact('transaction', 'products'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'date'                          => 'required|date',
            'customer_name'                 => 'required|string|max:255',
            'status'                        => 'required|in:pending,completed,cancelled',
            'products'                      => 'required|array|min:1',
            'products.*.product_id'         => 'required|exists:products,id',
            'products.*.quantity'           => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // Kembalikan stok lama
            foreach ($transaction->transactionDetails as $detail) {
                $detail->product->increment('stock', $detail->quantity);
            }
            $transaction->transactionDetails()->delete();

            $totalPrice = 0;
            foreach ($request->products as $item) {
                $product = products::findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return back()->withInput()
                        ->with('error', "Stok produk '{$product->product_name}' tidak mencukupi. Stok tersedia: {$product->stock}");
                }

                $subtotal    = $product->price * $item['quantity'];
                $totalPrice += $subtotal;

                TransactionsDetails::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'quantity'       => $item['quantity'],
                    'unit_price'     => $product->price,
                    'subtotal'       => $subtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $transaction->update([
                'date'          => $request->date,
                'customer_name' => $request->customer_name,
                'total_price'   => $totalPrice,
                'status'        => $request->status,
            ]);

            DB::commit();

            return redirect()->route('petugas.transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(Transaction $transaction)
    {
        DB::beginTransaction();
        try {
            foreach ($transaction->transactionDetails as $detail) {
                $detail->product->increment('stock', $detail->quantity);
            }
            $transaction->transactionDetails()->delete();
            $transaction->delete();

            DB::commit();

            return redirect()->route('petugas.transactions.index')
                ->with('success', 'Transaksi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
