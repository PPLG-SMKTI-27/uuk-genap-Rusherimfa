<?php

namespace App\Http\Controllers;

use App\Models\products;
use App\Models\categories;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PetugasProductController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->get('search');
        $products = products::with('category')
            ->when($search, function ($q, $search) {
                $q->where('product_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.products.index', compact('products', 'search'));
    }

    public function create()
    {
        $categories = categories::all();
        return view('petugas.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'unit'         => ['required', Rule::in(['pcs', 'box', 'kg', 'liter'])],
        ]);

        products::create($validated);
        return redirect()->route('petugas.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(products $product)
    {
        $categories = categories::all();
        return view('petugas.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, products $product)
    {
        $validated = $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'unit'         => ['required', Rule::in(['pcs', 'box', 'kg', 'liter'])],
        ]);

        $product->update($validated);
        return redirect()->route('petugas.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(products $product)
    {
        $product->delete();
        return redirect()->route('petugas.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
