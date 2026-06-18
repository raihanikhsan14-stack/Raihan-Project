<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Raihan Sneakers')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .sidebar { min-height:100vh; background:#0d6efd; }
        .sidebar a { color:rgba(255,255,255,.86); text-decoration:none; border-radius:8px; padding:.7rem .85rem; display:block; }
        .sidebar a:hover, .sidebar a.active { background:rgba(255,255,255,.18); color:#fff; }
        .card, .btn, .form-control, .form-select { border-radius:8px; }
        .admin-img { width:64px; height:50px; object-fit:cover; border-radius:8px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 sidebar p-3 position-lg-sticky top-0">
            <a href="{{ route('admin.dashboard') }}" class="fs-5 fw-bold mb-3"><i class="bi bi-lightning-charge-fill me-1"></i>Admin</a>
            <nav class="d-grid gap-1">
                <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a href="{{ route('admin.categories.index') }}"><i class="bi bi-tags me-2"></i>Kategori</a>
                <a href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam me-2"></i>Produk</a>
                <a href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt me-2"></i>Pesanan</a>
                <a href="{{ route('admin.customers.index') }}"><i class="bi bi-people me-2"></i>Pelanggan</a>
                <a href="{{ route('admin.reports.sales') }}"><i class="bi bi-graph-up me-2"></i>Laporan</a>
                <a href="{{ route('home') }}"><i class="bi bi-shop me-2"></i>Lihat Toko</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button class="btn btn-light w-100" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Logout</button>
                </form>
            </nav>
        </aside>
        <main class="col-lg-10 p-4">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
<script>
    document.querySelectorAll('[data-table]').forEach((table) => new DataTable(table));
</script>
@if(session('success') || session('error'))
    <script>
        Swal.fire({
            icon: '{{ session('error') ? 'error' : 'success' }}',
            title: '{{ session('error') ? 'Oops' : 'Berhasil' }}',
            text: @json(session('success') ?? session('error')),
            timer: 2200,
            showConfirmButton: false
        });
    </script>
@endif
@stack('scripts')
</body>
</html>
