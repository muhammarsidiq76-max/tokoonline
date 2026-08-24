<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TokoKita Shopee Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --shopee-orange: #ee4d2d; 
            --shopee-dark-orange: #f53d2d; 
        }

        body {
            /* Latar Belakang Gambar Paket & Belanja Online dengan Overlay Gradien Shopee */
            background: linear-gradient(135deg, rgba(238, 77, 45, 0.82), rgba(220, 53, 34, 0.78)), 
                        url('https://images.unsplash.com/photo-1526178613552-2b45c6c302f0?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat fixed;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }

        .form-control { 
            border-radius: 10px; 
            padding: 12px; 
            background-color: #f8f9fa; 
            border: 1px solid #e2e8f0;
        }

        .form-control:focus { 
            background-color: #fff; 
            border-color: var(--shopee-orange); 
            box-shadow: 0 0 0 0.25rem rgba(238, 77, 45, 0.15); 
        }

        .btn-shopee { 
            background-color: var(--shopee-orange); 
            color: white; 
            border-radius: 10px; 
            padding: 12px; 
            font-weight: 700; 
            border: none;
            transition: all 0.3s ease;
        }

        .btn-shopee:hover { 
            background-color: var(--shopee-dark-orange); 
            color: white; 
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(238, 77, 45, 0.4);
        }

        .text-shopee { color: var(--shopee-orange) !important; }

        .feature-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 14px;
            padding: 14px 20px;
            color: white;
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateX(6px);
        }
    </style>
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="row w-100 justify-content-center align-items-center">
        
        <!-- Sisi Kiri: Branding & Promo Pengguna Baru -->
        <div class="col-lg-6 text-white text-center text-lg-start mb-4 mb-lg-0 pe-lg-5 d-none d-lg-block">
            <h1 class="display-3 fw-black mb-2 text-white" style="font-weight: 800; letter-spacing: -1px;">
                <i class="fa-solid fa-bag-shopping me-2"></i>TokoKita
            </h1>
            <p class="fs-4 fw-light mb-5 text-white-50">Daftar Sekarang & Nikmati Bonus Eksklusif!</p>

            <div class="d-flex flex-column gap-3">
                <div class="feature-card d-flex align-items-center gap-3">
                    <div class="fs-3"><i class="fa-solid fa-gift"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-6">Voucher Pengguna Baru</h6>
                        <small class="opacity-75">Klaim cashback & diskon belanja hingga 50%</small>
                    </div>
                </div>

                <div class="feature-card d-flex align-items-center gap-3">
                    <div class="fs-3"><i class="fa-solid fa-coins"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-6">Koin TokoKita Gratis</h6>
                        <small class="opacity-75">Dapatkan poin belanja langsung setelah mendaftar</small>
                    </div>
                </div>

                <div class="feature-card d-flex align-items-center gap-3">
                    <div class="fs-3"><i class="fa-solid fa-headset"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-6">Layanan Bantuan 24/7</h6>
                        <small class="opacity-75">Tim support siap membantu kapan saja</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Form Register Card -->
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card auth-card p-4 p-sm-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-shopee"><i class="fa-solid fa-bag-shopping me-1"></i>TokoKita</h3>
                    <h5 class="fw-bold text-dark mt-2">Buat Akun Baru</h5>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-user"></i></span>
                            <input type="text" name="name" class="form-control border-start-0 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nama Lengkap Anda" required>
                        </div>
                        @error('name') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@domain.com" required>
                        </div>
                        @error('email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                        </div>
                        @error('password') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Konfirmasi Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-shield"></i></span>
                            <input type="password" name="password_confirmation" class="form-control border-start-0" placeholder="Ulangi kata sandi" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-shopee w-100 mb-3">DAFTAR SEKARANG</button>
                </form>

                <div class="text-center mt-3 fs-7">
                    <span class="text-muted">Sudah punya akun?</span>
                    <a href="{{ route('login') }}" class="text-shopee text-decoration-none fw-bold ms-1">Log In</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>