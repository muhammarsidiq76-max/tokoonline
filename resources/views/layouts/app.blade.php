<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online Express - Inspirasi Shopee</title>
    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --shopee-orange: #ee4d2d; --shopee-dark-orange: #f53d2d; }
        body { background-color: #f5f5f5; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .bg-shopee { background-color: var(--shopee-orange) !important; }
        .btn-shopee { background-color: var(--shopee-orange); color: white; border: none; }
        .btn-shopee:hover { background-color: var(--shopee-dark-orange); color: white; }
        .text-shopee { color: var(--shopee-orange) !important; }
        .product-card { transition: transform 0.2s, box-shadow 0.2s; border: none; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important; border: 1px solid var(--shopee-orange); }
        .badge-mall { background-color: #d0011b; color: white; font-size: 10px; padding: 2px 4px; border-radius: 2px; }
    </style>
</head>
<body>

    <!-- Header Navbar Shopee Style -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-shopee sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 me-4" href="{{ route('landing') }}">
                <i class="fa-solid fa-bag-shopping me-2"></i>TokoKita
            </a>

            <div class="flex-grow-1 mx-lg-4 my-2 my-lg-0">
                <form class="d-flex" action="{{ route('landing') }}" method="GET">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-0" placeholder="Cari barang murah di TokoKita..." value="{{ request('search') }}">
                        <button class="btn btn-light text-shopee fw-bold px-4" type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center gap-3">
                @auth
                    @if(auth()->user()->role === 'buyer')
                        <a href="{{ route('cart.index') }}" class="btn text-white position-relative fs-5">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fs-7">
                                {{ \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') }}
                            </span>
                        </a>
                        <a href="{{ route('orders.my') }}" class="btn btn-outline-light btn-sm fw-semibold">Pesanan Saya</a>
                    @else
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-light text-shopee btn-sm fw-bold">Dashboard Admin</a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link text-white text-decoration-none btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-light text-shopee btn-sm fw-bold">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer Shopee Style -->
    <footer class="bg-white border-top mt-5 py-4">
        <div class="container text-center text-muted fs-7">
            <p class="mb-1">© 2026 TokoKita Indonesia. Seluruh hak cipta dilindungi.</p>
            <small>Proyek Pembelajaran E-Commerce MVC Laravel • Garansi Pasti Sampai</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>