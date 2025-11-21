<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    /**
     * Pembeli menambahkan produk ke keranjang (menambah kuantitas jika sudah ada).
     */
    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ]);

        $buyerId = Auth::guard('buyer')->id();
        $quantity = $data['quantity'] ?? 1;
        $productId = $data['product_id'];

        $cartItem = Cart::firstOrNew([
            'buyer_id' => $buyerId,
            'product_id' => $productId,
        ]);

        $cartItem->quantity = ($cartItem->exists ? $cartItem->quantity : 0) + $quantity;
        $cartItem->save();

        return back()->with('status', 'Produk ditambahkan ke keranjang.');
    }

    /**
     * Pembeli melihat isi keranjang.
     */
    public function index()
    {
        $items = Cart::with('product')->where('buyer_id', Auth::guard('buyer')->id())->get();
        return view('cart.index', compact('items'));
    }
}
