@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</div>
<form class="mb-3" method="GET">
    <div class="input-group">
        <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Cari produk atau merk">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </div>
</form>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Gambar</th><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td><img src="{{ $product->image_url }}" class="admin-img" alt="{{ $product->nama_sepatu }}"></td>
                        <td><strong>{{ $product->nama_sepatu }}</strong><div class="text-muted small">{{ $product->merk }} - {{ $product->ukuran }} - {{ $product->warna }}</div></td>
                        <td>{{ $product->category->nama_kategori }}</td>
                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>{{ $product->stok }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
