@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Laporan Penjualan</h1>
    <div class="h5 mb-0 text-primary">Rp {{ number_format($total, 0, ',', '.') }}</div>
</div>
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form class="row g-2">
            <div class="col-md-5"><input type="date" name="from" value="{{ request('from') }}" class="form-control"></div>
            <div class="col-md-5"><input type="date" name="to" value="{{ request('to') }}" class="form-control"></div>
            <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
        </form>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table class="table align-middle" data-table>
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Tanggal</th></tr></thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->kode_order }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
