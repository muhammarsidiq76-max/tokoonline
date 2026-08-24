<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - TokoKita</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --shopee-orange: #ee4d2d;
            --sidebar-width: 250px;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #ffffff;
            border-right: 1px solid #e9ecef;
            z-index: 100;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .nav-link-custom {
            color: #495057;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            background-color: #fff3f0;
            color: var(--shopee-orange);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .bg-shopee { background-color: var(--shopee-orange) !important; }
        .text-shopee { color: var(--shopee-orange) !important; }
        .btn-shopee { background-color: var(--shopee-orange); color: white; border: none; }
        .btn-shopee:hover { background-color: #f53d2d; color: white; }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar p-3 d-flex flex-column justify-content-between">
        <div>
            <!-- Logo Admin -->
            <a href="/admin/dashboard" class="d-flex align-items-center gap-2 text-decoration-none text-dark mb-4 px-2">
                <i class="fa-solid fa-bag-shopping fs-3 text-shopee"></i>
                <span class="fw-bold fs-5">TokoKita <small class="badge bg-danger fs-7">Admin</small></span>
            </a>

            <!-- Menu Navigation -->
            <nav class="nav flex-column">
                <a class="nav-link-custom active" href="/admin/dashboard">
                    <i class="fa-solid fa-chart-line"></i> Dashboard
                </a>
                <a class="nav-link-custom" href="#tabelProduk">
                    <i class="fa-solid fa-box"></i> Kelola Produk
                </a>
                <a class="nav-link-custom" href="/orders">
                    <i class="fa-solid fa-cart-shopping"></i> Pesanan
                </a>
                <a class="nav-link-custom" href="/home" target="_blank">
                    <i class="fa-solid fa-store"></i> Lihat Toko (User)
                </a>
            </nav>
        </div>

        <!-- Profil Admin / Logout -->
        <div class="border-top pt-3">
            <div class="d-flex align-items-center justify-content-between px-2">
                <div class="d-flex align-items-center gap-2">
                    <img src="https://ui-avatars.com/api/?name=Admin+Toko&background=ee4d2d&color=ffffff" class="rounded-circle" style="width: 38px; height: 38px;">
                    <div>
                        <h6 class="mb-0 fw-bold fs-7">Administrator</h6>
                        <small class="text-muted" style="font-size: 11px;">admin@tokokita.com</small>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light text-danger border-0" title="Keluar">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="main-content">
        
        <!-- Header TopBar -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">Ringkasan Performa Toko</h4>
                <p class="text-muted small mb-0">Selamat datang kembali, pantau penjualan dan produkmu di sini.</p>
            </div>
            <!-- Tombol Tambah Produk -->
            <button class="btn btn-shopee rounded-3 px-3 py-2 fw-semibold d-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="fa-solid fa-plus"></i> Tambah Produk Baru
            </button>
        </div>

        <!-- Alert Notifikasi Sederhana -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Card Kartu Statistik -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">Total Pendapatan</span>
                            <h4 class="fw-bold text-dark mb-0 mt-1">Rp 18.450.000</h4>
                        </div>
                        <div class="bg-light-danger text-shopee rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #fff3f0;">
                            <i class="fa-solid fa-wallet fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">Total Pesanan</span>
                            <h4 class="fw-bold text-dark mb-0 mt-1">1.248</h4>
                        </div>
                        <div class="text-primary rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #e7f1ff;">
                            <i class="fa-solid fa-cart-check fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">Total Produk Active</span>
                            <h4 class="fw-bold text-dark mb-0 mt-1">42 Produk</h4>
                        </div>
                        <div class="text-warning rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #fff9e6;">
                            <i class="fa-solid fa-boxes-stacked fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card shadow-sm p-3 bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted small fw-semibold">Pelanggan Aktif</span>
                            <h4 class="fw-bold text-dark mb-0 mt-1">890 User</h4>
                        </div>
                        <div class="text-success rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #e6f9ed;">
                            <i class="fa-solid fa-users fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Produk -->
        <div class="card border-0 shadow-sm rounded-4 p-4" id="tabelProduk">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold text-dark mb-0">Daftar Katalog Produk</h5>
                <div class="w-25">
                    <input type="text" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari produk admin...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Terjual</th>
                            <th scope="col" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item['foto'] }}" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-dark fs-7">{{ $item['nama'] }}</h6>
                                        <small class="text-muted" style="font-size: 11px;">ID: #PRD-00{{ $item['id'] }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $item['kategori'] }}</span></td>
                            <td class="fw-bold text-shopee">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td>
                                @if($item['stok'] < 10)
                                    <span class="badge bg-danger">Hampir Habis ({{ $item['stok'] }})</span>
                                @else
                                    <span class="badge bg-success">{{ $item['stok'] }} Pcs</span>
                                @endif
                            </td>
                            <td>{{ number_format($item['terjual'], 0, ',', '.') }} Pcs</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-outline-secondary" title="Edit"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <button class="btn btn-outline-danger" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Modal Form Tambah Produk Baru -->
    <div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-labelledby="modalTambahProdukLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header bg-shopee text-white">
                    <h5 class="modal-title fw-bold" id="modalTambahProdukLabel"><i class="fa-solid fa-plus me-2"></i>Tambah Produk Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.products.store') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Nama Produk</label>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Sepatu Sneakers Pria" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Sepatu">Sepatu</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Pakaian">Pakaian</option>
                                    <option value="Aksesoris">Aksesoris</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control" placeholder="150000" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jumlah Stok</label>
                                <input type="number" name="stok" class="form-control" placeholder="50" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">URL Foto Produk</label>
                                <input type="url" name="foto" class="form-control" placeholder="https://..." required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-shopee rounded-pill px-4">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>