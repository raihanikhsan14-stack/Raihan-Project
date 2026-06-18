<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $carts = Cart::with('product.category')->where('user_id', $request->user()->id)->latest()->get();

        return view('customer.cart.index', [
            'carts' => $carts,
            'total' => $carts->sum('subtotal'),
        ]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:'.$product->stok],
        ]);

        $cart = Cart::firstOrNew([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        $cart->qty = min(($cart->exists ? $cart->qty : 0) + $data['qty'], $product->stok);
        $cart->subtotal = $cart->qty * $product->harga;
        $cart->save();

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:'.$cart->product->stok],
        ]);

        $cart->update([
            'qty' => $data['qty'],
            'subtotal' => $data['qty'] * $cart->product->harga,
        ]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        abort_unless($cart->user_id === $request->user()->id, 403);

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
