<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - TokoKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --shopee-orange: #ee4d2d; }
        .bg-shopee { background-color: var(--shopee-orange) !important; }
        .text-shopee { color: var(--shopee-orange) !important; }
        .btn-shopee { background-color: var(--shopee-orange); color: white; border: none; }
        .btn-shopee:hover { background-color: #f53d2d; color: white; }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-shopee sticky-top shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="/home">
                <i class="fa-solid fa-bag-shopping me-2"></i>TokoKita
            </a>
            <a href="/home" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Home
            </a>
        </div>
    </nav>

    <!-- Content -->
    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-boxes-stacked text-shopee me-2"></i>Semua Produk Rekomendasi</h4>
            <span class="text-muted small">Menampilkan 12 Produk</span>
        </div>

        <!-- Grid Produk Lengkap -->
        <div class="row g-3">
            @for ($i = 1; $i <= 12; $i++)
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="position-relative">
                        <img src="https://picsum.photos/300/220?random={{ $i }}" class="card-img-top" alt="Produk">
                        <span class="position-absolute top-0 end-0 bg-danger text-white fs-7 fw-bold px-2 py-1 rounded-start-bottom">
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
                                <span>Terjual {{ $i * 85 }}+</span>
                            </div>
                        </div>
                        <a href="/cart" class="btn btn-shopee w-100 mt-3 btn-sm fw-semibold rounded-2 d-flex align-items-center justify-content-center gap-1 text-decoration-none">
                            <i class="fa-solid fa-cart-plus"></i> Tambah Keranjang
                        </a>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>