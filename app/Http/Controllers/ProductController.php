<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    /**
     * Daftar produk untuk pembeli.
     */
    public function buyerIndex()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    /**
     * Penjual menambah produk baru.
     */
    public function sellerStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $data['seller_id'] = Auth::guard('seller')->id();

        $product = Product::create($data);

        return back()->with('status', "Produk {$product->name} berhasil dibuat.");
    }

    /**
     * Penjual mengedit produknya sendiri.
     */
    public function sellerUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->seller_id !== Auth::guard('seller')->id()) {
            return back()->withErrors(['product' => 'Tidak boleh mengedit produk milik penjual lain'])->withInput();
        }

        $product->update($data);

        return back()->with('status', "Produk {$product->name} diperbarui.");
    }

    /**
     * Admin boleh mengedit produk mana pun.
     */
    public function adminUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'seller_id' => ['sometimes', 'nullable', 'integer'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $product->update($data);

        return back()->with('status', "Produk {$product->name} diperbarui oleh admin.");
    }

    /**
     * Admin menghapus produk.
     */
    public function adminDelete(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $product->delete();

        return back()->with('status', 'Produk dihapus.');
    }
}
