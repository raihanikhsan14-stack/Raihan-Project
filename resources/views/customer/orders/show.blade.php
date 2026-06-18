@extends('layouts.customer')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 fw-bold mb-0">{{ $order->kode_order }}</h1>
        <span class="badge text-bg-primary">{{ $order->status }}</span>
    </div>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach($order->details as $detail)
                                <tr>
                                    <td>{{ $detail->product->nama_sepatu }}</td>
                                    <td>{{ $detail->qty }}</td>
                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 fw-bold">Pengiriman</h2>
                    <p class="text-muted" style="white-space:pre-line">{{ $order->alamat_pengiriman }}</p>
                    <div class="d-flex justify-content-between"><span>Pembayaran</span><strong>{{ $order->metode_pembayaran }}</strong></div>
                    <div class="d-flex justify-content-between fs-5 mt-3"><span>Total</span><strong>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
