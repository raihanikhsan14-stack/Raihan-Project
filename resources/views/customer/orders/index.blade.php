@extends('layouts.customer')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Riwayat Pesanan</h1>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Kode</th><th>Total</th><th>Status</th><th>Tanggal</th><th></th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $order->kode_order }}</td>
                            <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge text-bg-primary">{{ $order->status }}</span></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td><a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
