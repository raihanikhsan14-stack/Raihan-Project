@extends('layouts.customer')

@section('title', 'Produk Sepatu')

@section('content')
<div class="container py-4">
    <div class="bg-white border rounded-3 p-3 mb-4">
        <form class="row g-2 align-items-end" method="GET">
            <div class="col-md-5">
                <label class="form-label">Cari Produk</label>
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Nama, merk, warna">
            </div>
            <div class="col-md-4">
                <label class="form-label">Kategori</label>
                <select class="form-select" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button>
            </div>
        </form>
    </div>

    <div class="row g-3">
        @forelse($products as $product)
            <div class="col-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ $product->image_url }}" class="card-img-top product-img" alt="{{ $product->nama_sepatu }}">
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted">{{ $product->merk }} - {{ $product->warna }}</small>
                        <h2 class="h6 fw-bold mt-1">{{ $product->nama_sepatu }}</h2>
                        <div class="text-primary fw-bold">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                        <small class="text-muted mb-3">Stok {{ $product->stok }} - ukuran {{ $product->ukuran }}</small>
                        <div class="d-grid gap-2 mt-auto">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                            @auth
                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    <button class="btn btn-primary btn-sm w-100" @disabled($product->stok < 1)><i class="bi bi-cart-plus me-1"></i>Tambah</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Tambah</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border">Produk tidak ditemukan.</div></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
