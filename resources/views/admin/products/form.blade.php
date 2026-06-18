@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
<h1 class="h3 fw-bold mb-3">{{ $product->exists ? 'Edit' : 'Tambah' }} Produk</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
            @csrf
            @if($product->exists) @method('PUT') @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="category_id" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Sepatu</label>
                    <input class="form-control" name="nama_sepatu" value="{{ old('nama_sepatu', $product->nama_sepatu) }}" required>
                </div>
                <div class="col-md-4"><label class="form-label">Merk</label><input class="form-control" name="merk" value="{{ old('merk', $product->merk) }}" required></div>
                <div class="col-md-4"><label class="form-label">Ukuran</label><input class="form-control" name="ukuran" value="{{ old('ukuran', $product->ukuran) }}" required></div>
                <div class="col-md-4"><label class="form-label">Warna</label><input class="form-control" name="warna" value="{{ old('warna', $product->warna) }}" required></div>
                <div class="col-md-6"><label class="form-label">Harga</label><input type="number" class="form-control" name="harga" value="{{ old('harga', $product->harga) }}" required></div>
                <div class="col-md-6"><label class="form-label">Stok</label><input type="number" class="form-control" name="stok" value="{{ old('stok', $product->stok) }}" required></div>
                <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="deskripsi" rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea></div>
                <div class="col-12"><label class="form-label">Gambar</label><input type="file" class="form-control" name="gambar" accept="image/*" @required(! $product->exists)></div>
            </div>
            @if($errors->any())
                <div class="alert alert-danger mt-3">{{ $errors->first() }}</div>
            @endif
            <div class="mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
