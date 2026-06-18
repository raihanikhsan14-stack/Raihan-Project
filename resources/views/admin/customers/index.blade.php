@extends('layouts.admin')

@section('title', 'Kelola Pelanggan')

@section('content')
<h1 class="h3 fw-bold mb-3">Pelanggan</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table align-middle" data-table>
            <thead><tr><th>Nama</th><th>Email</th><th>No HP</th><th>Alamat</th><th>Pesanan</th></tr></thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->no_hp }}</td>
                        <td>{{ $customer->alamat }}</td>
                        <td>{{ $customer->orders_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
