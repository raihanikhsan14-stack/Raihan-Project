@extends('layouts.customer')

@section('title', 'Checkout')

@section('content')
@php
    $whatsappNumber = config('services.whatsapp.order_number');
    $orderLines = $carts->map(fn ($cart) => '- '.$cart->product->nama_sepatu.' x '.$cart->qty.' = Rp '.number_format($cart->subtotal, 0, ',', '.'))->implode("\n");
    $whatsappMessage = "Halo Raihan Sneakers, saya mau checkout via WhatsApp:\n\n".
        $orderLines."\n\n".
        "Total: Rp ".number_format($total, 0, ',', '.')."\n".
        "Nama: ".auth()->user()->name."\n".
        "No HP: ".(auth()->user()->no_hp ?? '-')."\n".
        "Alamat: ".(auth()->user()->alamat ?? '-')."\n\n".
        "Metode pembayaran akan saya konfirmasi di chat.";
    $whatsappUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappMessage);
@endphp

<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Checkout</h1>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Penerima</label>
                            <input class="form-control" name="nama_penerima" value="{{ old('nama_penerima', auth()->user()->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input class="form-control" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="4" required>{{ old('alamat', auth()->user()->alamat) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            <select class="form-select" name="metode_pembayaran" required>
                                <option>Transfer Bank</option>
                                <option>COD</option>
                                <option>E-Wallet</option>
                            </select>
                        </div>
                        <button class="btn btn-primary w-100">Buat Pesanan</button>
                        <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-2">
                            <i class="bi bi-whatsapp me-1"></i>Checkout via WhatsApp
                        </a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-bold">Pesanan</h2>
                    @foreach($carts as $cart)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $cart->product->nama_sepatu }} x {{ $cart->qty }}</span>
                            <strong>Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between pt-3 fs-5"><span>Total</span><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
