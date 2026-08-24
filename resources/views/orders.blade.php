<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - TokoKita</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --shopee-orange: #ee4d2d; 
            --shopee-hover: #f53d2d;
        }
        
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .bg-shopee { background-color: var(--shopee-orange) !important; }
        .text-shopee { color: var(--shopee-orange) !important; }
        
        .btn-shopee { 
            background-color: var(--shopee-orange); 
            color: white; 
            border: none; 
            transition: all 0.2s ease-in-out;
        }
        .btn-shopee:hover { 
            background-color: var(--shopee-hover); 
            color: white; 
            transform: translateY(-1px);
        }

        /* Custom Nav Pills for Order Status */
        .order-tabs .nav-link {
            color: #555;
            background-color: #fff;
            border: 1px solid #dee2e6;
            font-weight: 600;
            transition: all 0.2s;
        }
        .order-tabs .nav-link.active {
            color: #fff !important;
            background-color: var(--shopee-orange) !important;
            border-color: var(--shopee-orange) !important;
        }
        .order-tabs .nav-link:hover:not(.active) {
            color: var(--shopee-orange);
            background-color: #fff3f0;
        }

        .order-card {
            transition: all 0.2s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .order-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.08) !important;
        }
    </style>
</head>
<body>

    <!-- Header Navbar Shopee Style -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-shopee sticky-top shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 d-flex align-items-center" href="{{ route('home') }}">
                <i class="fa-solid fa-bag-shopping me-2"></i>TokoKita
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Search Bar -->
                <form class="d-flex mx-auto my-2 my-lg-0 w-50" action="#" method="GET">
                    <div class="input-group">
                        <input class="form-control border-0 rounded-start-pill ps-3" type="search" placeholder="Cari produk, toko, dan barang favoritmu..." aria-label="Search">
                        <button class="btn btn-dark rounded-end-pill px-4" type="submit">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>

                <ul class="navbar-nav ms-auto align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link text-white position-relative p-2" href="{{ route('cart.index') }}">
                            <i class="fa-solid fa-cart-shopping fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-2 border-danger" style="font-size: 10px;">3</span>
                        </a>
                    </li>
                    
                    <!-- Dropdown Akun Saya -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white fw-semibold d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (Auth::user() && Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm" style="width: 34px; height: 34px; object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=ffffff&color=ee4d2d&size=100" alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm" style="width: 34px; height: 34px; object-fit: cover;">
                            @endif
                            <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Admin TokoKita' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 rounded-3 overflow-hidden">
                            <li>
                                <a class="dropdown-item py-2.5 d-flex align-items-center gap-2" href="{{ route('profile.edit') }}">
                                    <i class="fa-solid fa-user text-danger"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2.5 d-flex align-items-center gap-2 active bg-shopee text-white" href="{{ route('orders.index') }}">
                                    <i class="fa-solid fa-receipt text-warning"></i> Pesanan Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger fw-semibold py-2 d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-right-from-bracket"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content Utama Pesanan Saya -->
    <div class="container py-4" style="max-width: 900px;">
        
        <h4 class="fw-bold text-dark mb-4 d-flex align-items-center">
            <i class="fa-solid fa-box-open text-shopee me-2"></i>Daftar Pesanan Saya
        </h4>

        <!-- Tab Status Pesanan -->
        <ul class="nav nav-pills nav-fill order-tabs gap-2 mb-4">
            <li class="nav-item">
                <a class="nav-link active rounded-pill py-2" href="#">Semua</a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill py-2" href="#">Belum Dibayar</a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill py-2" href="#">Dikemas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill py-2" href="#">Dikirim</a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill py-2" href="#">Selesai</a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill py-2" href="#">Dibatalkan</a>
            </li>
        </ul>

        <!-- Search Bar Khusus Pesanan -->
        <div class="card border-0 shadow-sm rounded-3 p-3 mb-4">
            <div class="input-group">
                <input type="text" class="form-control border-0 bg-light rounded-start-pill ps-3" placeholder="Cari berdasarkan Nama Produk atau No. Pesanan...">
                <button class="btn btn-dark rounded-end-pill px-4" type="button">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </div>

        <!-- Daftar List Pesanan -->
        <div class="space-y-3">
            @foreach ($orders as $order)
            <div class="card order-card border-0 shadow-sm rounded-4 mb-3 overflow-hidden">
                <!-- Header Toko & Status -->
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-store text-shopee"></i>
                        <span class="fw-bold text-dark">TokoKita Official Store</span>
                        <span class="badge bg-light text-secondary border small">Kota Jakarta</span>
                    </div>
                    <span class="{{ $order['badge_class'] }} fw-bold small text-uppercase">
                        {{ $order['status'] }}
                    </span>
                </div>

                <!-- Produk dalam Pesanan -->
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        <img src="https://picsum.photos/100/100?random={{ $order['image'] }}" class="rounded-3 border" style="width: 80px; height: 80px; object-fit: cover;" alt="Produk">
                        <div class="flex-grow-1">
                            <h6 class="fw-semibold text-dark mb-1">Produk Unggulan Shopee Style #{{ $order['id'] }}</h6>
                            <p class="text-muted small mb-1">Variasi: Warna Hitam, Ukuran XL</p>
                            <span class="badge bg-light text-dark border">x{{ $order['qty'] }}</span>
                        </div>
                        <div class="text-end">
                            <span class="text-muted text-decoration-line-through small">Rp {{ number_format($order['price'] * 2, 0, ',', '.') }}</span>
                            <div class="fw-bold text-shopee fs-6">Rp {{ number_format($order['price'], 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Footer Total & Tombol Aksi -->
                <div class="card-footer bg-white border-top py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <span class="text-muted small">Total Pesanan:</span>
                        <span class="fw-bold fs-5 text-dark ms-2">Rp {{ number_format($order['price'] + 7000, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex gap-2">
                        @if($order['status'] == 'Belum Dibayar')
                            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">Batalkan Pesanan</button>
                            <button class="btn btn-shopee btn-sm rounded-pill px-4 fw-semibold">Bayar Sekarang</button>
                        @elseif($order['status'] == 'Sedang Dikemas')
                            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">Hubungi Penjual</button>
                            <button class="btn btn-shopee btn-sm rounded-pill px-4 fw-semibold">Lacak Pengiriman</button>
                        @else
                            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">Beli Lagi</button>
                            <button class="btn btn-shopee btn-sm rounded-pill px-4 fw-semibold">Nilai</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>

    <!-- Script Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>