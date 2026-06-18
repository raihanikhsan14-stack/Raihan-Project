@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="h3 fw-bold mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
    @foreach([
        ['Total Produk', $totalProduk, 'box-seam'],
        ['Total Kategori', $totalKategori, 'tags'],
        ['Total Pesanan', $totalPesanan, 'receipt'],
        ['Total Pelanggan', $totalPelanggan, 'people'],
        ['Total Pendapatan', 'Rp '.number_format($totalPendapatan, 0, ',', '.'), 'cash-stack'],
    ] as [$label, $value, $icon])
        <div class="col-md-6 col-xl">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">{{ $label }}</div>
                            <div class="h4 fw-bold mb-0">{{ $value }}</div>
                        </div>
                        <i class="bi bi-{{ $icon }} fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5 fw-bold">Pesanan Terbaru</h2>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Kode</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->kode_order }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-primary">{{ $order->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
