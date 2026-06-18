<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $carts = Cart::with('product')->where('user_id', $request->user()->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('customer.checkout.create', [
            'carts' => $carts,
            'total' => $carts->sum('subtotal'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'no_hp' => ['required', 'string', 'max:30'],
            'metode_pembayaran' => ['required', 'in:Transfer Bank,COD,E-Wallet'],
        ]);

        $carts = Cart::with('product')->where('user_id', $request->user()->id)->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        foreach ($carts as $cart) {
            if ($cart->qty > $cart->product->stok) {
                return back()->with('error', 'Stok '.$cart->product->nama_sepatu.' tidak mencukupi.');
            }
        }

        $order = DB::transaction(function () use ($request, $data, $carts): Order {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'kode_order' => 'ORD-'.now()->format('YmdHis').'-'.$request->user()->id,
                'total_harga' => $carts->sum('subtotal'),
                'alamat_pengiriman' => $data['nama_penerima']."\n".$data['no_hp']."\n".$data['alamat'],
                'metode_pembayaran' => $data['metode_pembayaran'],
            ]);

            foreach ($carts as $cart) {
                $order->details()->create([
                    'product_id' => $cart->product_id,
                    'qty' => $cart->qty,
                    'harga' => $cart->product->harga,
                    'subtotal' => $cart->subtotal,
                ]);

                $cart->product->decrement('stok', $cart->qty);
            }

            Cart::where('user_id', $request->user()->id)->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Checkout berhasil. Pesanan dibuat.');
    }
}
