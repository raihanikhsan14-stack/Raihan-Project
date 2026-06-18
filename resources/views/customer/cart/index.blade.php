@extends('layouts.customer')

@section('title', 'Keranjang')

@section('content')
@php
    $whatsappNumber = config('services.whatsapp.order_number');
    $cartLines = $carts->map(fn ($cart) => '- '.$cart->product->nama_sepatu.' x '.$cart->qty.' = Rp '.number_format($cart->subtotal, 0, ',', '.'))->implode("\n");
    $whatsappMessage = "Halo Raihan Sneakers, saya mau pesan dari keranjang:\n\n".
        ($cartLines ?: '- Keranjang masih kosong')."\n\n".
        "Total: Rp ".number_format($total, 0, ',', '.')."\n".
        "Nama: ".auth()->user()->name."\n".
        "No HP: ".(auth()->user()->no_hp ?? '-')."\n".
        "Alamat: ".(auth()->user()->alamat ?? '-')."\n\n".
        "Mohon diproses ya.";
    $whatsappUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappMessage);
@endphp

<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Keranjang</h1>
    <div class="row g-4">
        <div class="col-lg-8">
            @forelse($carts as $cart)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body d-flex gap-3">
                        <img src="{{ $cart->product->image_url }}" width="110" height="90" class="rounded object-fit-cover" alt="{{ $cart->product->nama_sepatu }}">
                        <div class="flex-grow-1">
                            <h2 class="h6 fw-bold">{{ $cart->product->nama_sepatu }}</h2>
                            <div class="text-primary fw-bold">Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</div>
                            <form action="{{ route('cart.update', $cart) }}" method="POST" class="d-flex gap-2 mt-2">
                                @csrf @method('PATCH')
                                <input type="number" name="qty" value="{{ $cart->qty }}" min="1" max="{{ $cart->product->stok }}" class="form-control form-control-sm" style="max-width:90px">
                                <button class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-repeat"></i></button>
                            </form>
                        </div>
                        <form action="{{ route('cart.destroy', $cart) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="alert alert-light border">Keranjang masih kosong.</div>
            @endforelse
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-bold">Ringkasan</h2>
                    <div class="d-flex justify-content-between mb-3"><span>Total</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                    <div class="d-grid gap-2">
                        <a href="{{ route('checkout.create') }}" class="btn btn-primary @if($carts->isEmpty()) disabled @endif">Checkout</a>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp @if($carts->isEmpty()) disabled @endif">
                            <i class="bi bi-whatsapp me-1"></i>Pesan via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
