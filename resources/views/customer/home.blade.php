@extends('layouts.customer')

@section('title', 'Raihan Sneakers - Toko Sepatu Online')

@section('content')
<section class="hero py-5">
    <div class="container position-relative py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 position-relative z-1">
                <div class="hero-kicker mb-3">
                    <i class="bi bi-fire"></i>
                    Drop terbaru minggu ini
                </div>
                <h1 class="display-3 fw-bold hero-title mb-3">Sepatu keren, langkah makin <span>percaya diri.</span></h1>
                <p class="lead hero-copy mb-4">Pilih sneakers, running, basket, casual, sampai futsal dengan stok real-time, harga bersahabat, dan checkout super cepat.</p>
                <div class="d-flex flex-column flex-sm-row gap-2 mb-4">
                    <a href="{{ route('products.index') }}" class="btn btn-warning btn-lg fw-bold text-dark">
                        <i class="bi bi-bag-check me-1"></i>Belanja Sekarang
                    </a>
                    <a href="{{ route('products.index', ['category' => $categories->first()?->id]) }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-stars me-1"></i>Lihat Koleksi
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4">
                    <div class="hero-stat">
                        <div class="h4 fw-bold mb-0">{{ $latestProducts->count() }}+</div>
                        <small class="text-white-50">Produk baru</small>
                    </div>
                    <div class="hero-stat">
                        <div class="h4 fw-bold mb-0">{{ $categories->count() }}</div>
                        <small class="text-white-50">Kategori pilihan</small>
                    </div>
                    <div class="hero-stat">
                        <div class="h4 fw-bold mb-0">24 Jam</div>
                        <small class="text-white-50">Siap checkout</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-shoe-wrap">
                    
                    <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=90" class="hero-shoe" alt="Sneakers promo Raihan Sneakers">
                    <div class="hero-price-tag">
                        Mulai dari<br>
                        <span class="fs-4">Rp 350rb</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 fw-bold mb-0">Produk Terbaru</h2>
        <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
    </div>
    <div class="row g-3">
        @foreach($latestProducts as $product)
            <div class="col-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->nama_sepatu }}">
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-light align-self-start mb-2">{{ $product->category->nama_kategori }}</span>
                        <h3 class="h6 fw-bold">{{ $product->nama_sepatu }}</h3>
                        <div class="text-primary fw-bold mb-2">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-sm mt-auto">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="bg-white py-5">
    <div class="container">
        <h2 class="h4 fw-bold mb-3">Kategori Populer</h2>
        <div class="row g-3">
            @foreach($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a class="card border-0 shadow-sm text-decoration-none text-dark h-100" href="{{ route('products.index', ['category' => $category->id]) }}">
                        <div class="card-body">
                            <i class="bi bi-tag-fill text-primary fs-3"></i>
                            <div class="fw-bold mt-2">{{ $category->nama_kategori }}</div>
                            <small class="text-muted">{{ $category->products_count }} produk</small>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="container py-5">
    <h2 class="h4 fw-bold mb-3">Produk Terlaris</h2>
    <div class="row g-3">
        @foreach($bestProducts as $product)
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->nama_sepatu }}">
                    <div class="card-body">
                        <h3 class="h6 fw-bold">{{ $product->nama_sepatu }}</h3>
                        <p class="text-muted small mb-2">{{ $product->merk }} - stok {{ $product->stok }}</p>
                        <div class="text-primary fw-bold">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
