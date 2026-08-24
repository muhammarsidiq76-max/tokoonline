<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - TokoKita</title>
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

        /* Banner styling */
        .banner-promo {
            background: linear-gradient(135deg, #ee4d2d 0%, #ff7337 100%);
            border: none;
        }

        /* Card Produk Styling */
        .card-product {
            transition: all 0.25s ease;
            border: 1px solid rgba(0,0,0,0.05) !important;
        }
        .card-product:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
        }

        .category-icon {
            width: 52px;
            height: 52px;
            background-color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: transform 0.2s;
            margin: 0 auto 8px;
        }
        .category-item:hover .category-icon {
            transform: scale(1.1);
            background-color: #fff3f0;
        }

        .dropdown-item:active {
            background-color: var(--shopee-orange);
        }
    </style>
</head>
<body>

    <!-- Header Navbar Shopee Style -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-shopee sticky-top shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 d-flex align-items-center" href="/home">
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
                    <!-- Link Keranjang Belanja -->
                    <li class="nav-item">
                        <a class="nav-link text-white position-relative p-2" href="/cart">
                            <i class="fa-solid fa-cart-shopping fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-2 border-danger" style="font-size: 10px;">3</span>
                        </a>
                    </li>
                    
                    <!-- Dropdown Akun Saya -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white fw-semibold d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                     alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm" style="width: 34px; height: 34px; object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ffffff&color=ee4d2d&size=100" 
                                     alt="Foto Profil" class="rounded-circle border border-2 border-white shadow-sm" style="width: 34px; height: 34px; object-fit: cover;">
                            @endif
                            <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2 rounded-3 overflow-hidden">
                            <li>
                                <a class="dropdown-item py-2.5 d-flex align-items-center gap-2" href="/profile">
                                    <i class="fa-solid fa-user text-danger"></i> Profil Saya
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2.5 d-flex align-items-center gap-2" href="/orders">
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

    <!-- Content Utama -->
    <div class="container py-4">
        
        <!-- Banner Promo Ringkas & Menarik -->
        <div class="card banner-promo rounded-4 shadow-sm text-white mb-4 px-4 py-3">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white text-danger rounded-circle p-3 d-none d-sm-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px;">
                        <i class="fa-solid fa-tags fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Promo Spesial Hari Ini! 🎉</h5>
                        <p class="mb-0 small opacity-90">Gunakan voucher diskon 50% khusus belanja produk pilihan pertama kamu hari ini.</p>
                    </div>
                </div>
                <div class="d-none d-md-block ms-3">
                    <button class="btn btn-light text-danger fw-bold px-4 py-2 rounded-pill shadow-sm">Klaim Voucher</button>
                </div>
            </div>
        </div>

        <!-- Section Kategori Pilihan -->
        <div class="card border-0 rounded-4 shadow-sm p-3 mb-4">
            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-layer-group text-shopee me-2"></i>Kategori Populer</h6>
            <div class="row row-cols-3 row-cols-md-6 g-2 text-center">
                <div class="col category-item">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="category-icon text-danger">
                            <i class="fa-solid fa-mobile-screen fs-4"></i>
                        </div>
                        <span class="small fw-semibold">Elektronik</span>
                    </a>
                </div>
                <div class="col category-item">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="category-icon text-primary">
                            <i class="fa-solid fa-shirt fs-4"></i>
                        </div>
                        <span class="small fw-semibold">Pakaian</span>
                    </a>
                </div>
                <div class="col category-item">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="category-icon text-warning">
                            <i class="fa-solid fa-shoe-prints fs-4"></i>
                        </div>
                        <span class="small fw-semibold">Sepatu</span>
                    </a>
                </div>
                <div class="col category-item">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="category-icon text-success">
                            <i class="fa-solid fa-pump-soap fs-4"></i>
                        </div>
                        <span class="small fw-semibold">Kecantikan</span>
                    </a>
                </div>
                <div class="col category-item">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="category-icon text-info">
                            <i class="fa-solid fa-laptop fs-4"></i>
                        </div>
                        <span class="small fw-semibold">Komputer</span>
                    </a>
                </div>
                <div class="col category-item">
                    <a href="#" class="text-decoration-none text-dark">
                        <div class="category-icon text-secondary">
                            <i class="fa-solid fa-couch fs-4"></i>
                        </div>
                        <span class="small fw-semibold">Perabotan</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Section Rekomendasi Produk -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                <i class="fa-solid fa-fire text-shopee me-2"></i>Rekomendasi Minggu Ini
            </h5>
            <!-- Tombol Lihat Semua Aktif (Memunculkan Modal Pop-up) -->
            <button type="button" class="btn btn-link text-shopee text-decoration-none small fw-bold p-0 border-0" data-bs-toggle="modal" data-bs-target="#modalSemuaProduk">
                Lihat Semua <i class="fa-solid fa-chevron-right ms-1"></i>
            </button>
        </div>

        <div class="row g-3">
            @for ($i = 1; $i <= 4; $i++)
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden card-product">
                    <div class="position-relative">
                        <img src="https://picsum.photos/300/220?random={{ $i }}" class="card-img-top" alt="Produk">
                        <span class="position-absolute top-0 end-0 bg-danger text-white fs-7 fw-bold px-2 py-1 rounded-start-bottom" style="font-size: 11px;">
                            50% OFF
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div>
                            <h6 class="card-title text-truncate fw-semibold text-dark mb-1">Produk Unggulan Shopee Style #{{ $i }}</h6>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="text-shopee fw-bold fs-6">Rp {{ number_format($i * 45000, 0, ',', '.') }}</span>
                                <small class="text-muted text-decoration-line-through style-8">Rp {{ number_format($i * 90000, 0, ',', '.') }}</small>
                            </div>
                            <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 11px;">
                                <span><i class="fa-solid fa-star text-warning me-1"></i>4.9</span>
                                <span>Terjual {{ $i * 120 }}+</span>
                            </div>
                        </div>
                        <a href="/cart" class="btn btn-shopee w-100 mt-3 btn-sm fw-semibold rounded-2 d-flex align-items-center justify-content-center gap-1 text-decoration-none">
                            <i class="fa-solid fa-cart-plus"></i> Beli
                        </a>
                    </div>
                </div>
            </div>
            @endfor
        </div>

    </div>

    <!-- Modal Pop-up Lihat Semua Produk -->
    <div class="modal fade" id="modalSemuaProduk" tabindex="-1" aria-labelledby="modalSemuaProdukLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header bg-shopee text-white">
                    <h5 class="modal-title fw-bold" id="modalSemuaProdukLabel">
                        <i class="fa-solid fa-fire me-2"></i>Semua Produk Rekomendasi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="row g-3">
                        @for ($i = 1; $i <= 12; $i++)
                        <div class="col-6 col-md-3">
                            <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden card-product">
                                <div class="position-relative">
                                    <img src="https://picsum.photos/300/220?random={{ $i + 10 }}" class="card-img-top" alt="Produk">
                                    <span class="position-absolute top-0 end-0 bg-danger text-white fs-7 fw-bold px-2 py-1 rounded-start-bottom" style="font-size: 11px;">
                                        50% OFF
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column justify-content-between p-3">
                                    <div>
                                        <h6 class="card-title text-truncate fw-semibold text-dark mb-1">Produk Unggulan Shopee Style #{{ $i }}</h6>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="text-shopee fw-bold fs-6">Rp {{ number_format($i * 35000, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between text-muted" style="font-size: 11px;">
                                            <span><i class="fa-solid fa-star text-warning me-1"></i>4.9</span>
                                            <span>Terjual {{ $i * 110 }}+</span>
                                        </div>
                                    </div>
                                    <a href="/products" class="btn btn-shopee w-100 mt-3 btn-sm fw-semibold rounded-2 d-flex align-items-center justify-content-center gap-1 text-decoration-none">
                                        <i class="fa-solid fa-cart-plus"></i> Beli
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
                <div class="modal-footer bg-white border-top-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>