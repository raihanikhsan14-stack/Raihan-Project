@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<h1 class="h3 fw-bold mb-3">Pesanan</h1>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table align-middle" data-table>
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->kode_order }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge text-bg-primary">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary btn-sm">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
