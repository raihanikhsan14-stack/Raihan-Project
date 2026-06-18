@extends('layouts.customer')

@section('title', 'Edit Profil')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Edit Profil</h1>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf @method('PATCH')
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input class="form-control" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control" name="alamat" rows="4">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>
                        @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <button class="btn btn-primary">Simpan Profil</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-bold">Ubah Password</h2>
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf @method('PUT')
                        <div class="mb-3"><label class="form-label">Password Saat Ini</label><input type="password" name="current_password" class="form-control"></div>
                        <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control"></div>
                        <div class="mb-3"><label class="form-label">Konfirmasi</label><input type="password" name="password_confirmation" class="form-control"></div>
                        <button class="btn btn-outline-primary">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
