@extends('layouts.customer')

@section('title', $product->nama_sepatu)

@section('content')
@php
    $whatsappNumber = config('services.whatsapp.order_number');
    $whatsappMessage = "Halo Raihan Sneakers, saya mau pesan sepatu:\n\n".
        "Produk: {$product->nama_sepatu}\n".
        "Merk: {$product->merk}\n".
        "Ukuran: {$product->ukuran}\n".
        "Warna: {$product->warna}\n".
        "Harga: Rp ".number_format($product->harga, 0, ',', '.')."\n".
        "Link produk: ".route('products.show', $product)."\n\n".
        "Mohon info ketersediaan dan cara pembayarannya.";
    $whatsappUrl = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappMessage);
@endphp

<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-6">
            <img src="{{ $product->image_url }}" class="img-fluid rounded-3 shadow-sm w-100 detail-img" alt="{{ $product->nama_sepatu }}">
        </div>
        <div class="col-lg-6">
            <span class="badge text-bg-primary">{{ $product->category->nama_kategori }}</span>
            <h1 class="h2 fw-bold mt-3">{{ $product->nama_sepatu }}</h1>
            <p class="text-muted">{{ $product->merk }} - {{ $product->warna }} - ukuran {{ $product->ukuran }}</p>
            <div class="display-6 text-primary fw-bold mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
            <p>{{ $product->deskripsi }}</p>
            <div class="alert alert-light border">Stok tersedia: <strong>{{ $product->stok }}</strong></div>
            @auth
                <form action="{{ route('cart.store', $product) }}" method="POST" class="row g-2">
                    @csrf
                    <div class="col-4">
                        <input type="number" class="form-control" name="qty" value="1" min="1" max="{{ $product->stok }}">
                    </div>
                    <div class="col-8 d-grid">
                        <button class="btn btn-primary" @disabled($product->stok < 1)><i class="bi bi-cart-plus me-1"></i>Tambah Keranjang</button>
                    </div>
                </form>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-100 mt-2">
                    <i class="bi bi-whatsapp me-1"></i>Pesan via WhatsApp
                </a>
            @else
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primary">Login untuk Belanja</a>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                        <i class="bi bi-whatsapp me-1"></i>Pesan via WhatsApp
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>
@endsection
