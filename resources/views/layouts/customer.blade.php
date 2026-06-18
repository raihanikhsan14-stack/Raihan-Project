<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Raihan Sneakers')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .navbar-brand { font-weight:800; letter-spacing:0; }
        .hero {
            position: relative;
            overflow: hidden;
            min-height: 560px;
            display: flex;
            align-items: center;
            background:
                linear-gradient(105deg, rgba(5, 28, 66, .96) 0%, rgba(13, 110, 253, .86) 48%, rgba(9, 15, 29, .42) 100%),
                url('https://images.unsplash.com/photo-1518002171953-a080ee817e1f?auto=format&fit=crop&w=1800&q=85') center/cover;
            color:#fff;
        }
        .hero::after {
            content: "";
            position: absolute;
            inset: auto -10% -28% auto;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            background: rgba(255, 193, 7, .2);
            filter: blur(2px);
        }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .24);
            color: #fff;
            border-radius: 999px;
            padding: .55rem .85rem;
            font-weight: 700;
            backdrop-filter: blur(8px);
        }
        .hero-title {
            max-width: 760px;
            line-height: 1.02;
            text-wrap: balance;
        }
        .hero-title span { color: #ffc107; }
        .hero-copy { max-width: 650px; color: rgba(255, 255, 255, .86); }
        .hero-stat {
            min-width: 118px;
            border-left: 3px solid #ffc107;
            padding-left: .85rem;
        }
        .hero-shoe-wrap {
            position: relative;
            z-index: 1;
            min-height: 390px;
        }
        .hero-shoe {
            position: absolute;
            right: 0;
            top: 48%;
            width: min(520px, 100%);
            transform: translateY(-50%) rotate(-13deg);
            filter: drop-shadow(0 34px 36px rgba(0, 0, 0, .38));
        }
        .hero-price-tag {
            position: absolute;
            right: 3%;
            bottom: 8%;
            background: #ffc107;
            color: #111827;
            border-radius: 8px;
            padding: .85rem 1rem;
            box-shadow: 0 18px 42px rgba(0, 0, 0, .25);
            font-weight: 800;
        }
        .hero-mini-badge {
            position: absolute;
            left: 4%;
            top: 10%;
            background: #ffffff;
            color: #0d6efd;
            border-radius: 8px;
            padding: .75rem .9rem;
            box-shadow: 0 18px 42px rgba(0, 0, 0, .2);
            font-weight: 800;
        }
        .product-img { height:220px; object-fit:cover; }
        .detail-img { max-height:520px; object-fit:cover; }
        .card { border-radius:8px; }
        .btn, .form-control, .form-select { border-radius:8px; }
        .btn-whatsapp {
            background: #25d366;
            border-color: #25d366;
            color: #fff;
            font-weight: 700;
        }
        .btn-whatsapp:hover,
        .btn-whatsapp:focus {
            background: #1ebe5d;
            border-color: #1ebe5d;
            color: #fff;
        }
        @media (max-width: 991.98px) {
            .hero { min-height: auto; }
            .hero-shoe-wrap { min-height: 300px; }
            .hero-shoe { left: 50%; right: auto; width: min(420px, 92%); transform: translate(-50%, -50%) rotate(-11deg); }
            .hero-price-tag { right: 8%; bottom: 2%; }
        }
        @media (max-width: 575.98px) {
            .hero-title { font-size: 2.55rem; }
            .hero-stat { min-width: 44%; }
            .hero-shoe-wrap { min-height: 245px; }
            .hero-mini-badge { left: 0; top: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-lightning-charge-fill me-1"></i>Raihan Sneakers</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Produk</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('cart.index') }}">Keranjang</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Pesanan</a></li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                        @endif
                    @endauth
                </ul>
                <form class="d-flex me-lg-3 mb-3 mb-lg-0" action="{{ route('products.index') }}" method="GET">
                    <input class="form-control form-control-sm me-2" type="search" name="search" value="{{ request('search') }}" placeholder="Cari sepatu">
                    <button class="btn btn-light btn-sm" aria-label="Cari"><i class="bi bi-search"></i></button>
                </form>
                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-person"></i></a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-light btn-sm" type="submit">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-light btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-top py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <div><strong>Raihan Sneakers</strong><div class="text-muted small">Toko sepatu online modern untuk tugas dan portofolio.</div></div>
            <div class="text-muted small">Bootstrap 5 - Laravel 12 - MySQL</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success') || session('error') || session('status'))
        <script>
            Swal.fire({
                icon: '{{ session('error') ? 'error' : 'success' }}',
                title: '{{ session('error') ? 'Oops' : 'Berhasil' }}',
                text: @json(session('success') ?? session('error') ?? session('status')),
                timer: 2200,
                showConfirmButton: false
            });
        </script>
    @endif
    @stack('scripts')
</body>
</html>
