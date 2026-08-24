<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - TokoKita Shopee Style</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --shopee-orange: #ee4d2d; 
            --shopee-dark-orange: #f53d2d; 
        }

        body {
            /* Latar Belakang Gambar Shopping/E-Commerce Modern dengan Overlay Gradien Shopee */
            background: linear-gradient(135deg, rgba(238, 77, 45, 0.82), rgba(220, 53, 34, 0.78)), 
                        url('https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=1920&auto=format&fit=crop') center/cover no-repeat fixed;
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
        
        <!-- Sisi Kiri: Branding & Promo Shopee Style -->
        <div class="col-lg-6 text-white text-center text-lg-start mb-4 mb-lg-0 pe-lg-5 d-none d-lg-block">
            <h1 class="display-3 fw-black mb-2 text-white" style="font-weight: 800; letter-spacing: -1px;">
                <i class="fa-solid fa-bag-shopping me-2"></i>TokoKita
            </h1>
            <p class="fs-4 fw-light mb-5 text-white-50">Belanja Murah, Cepat & Terpercaya Setiap Hari</p>
            
            <div class="d-flex flex-column gap-3">
                <div class="feature-card d-flex align-items-center gap-3">
                    <div class="fs-3"><i class="fa-solid fa-truck-fast"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-6">Gratis Ongkir Extra</h6>
                        <small class="opacity-75">Bebas ongkos kirim tanpa minimum belanja</small>
                    </div>
                </div>

                <div class="feature-card d-flex align-items-center gap-3">
                    <div class="fs-3"><i class="fa-solid fa-bolt"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-6">Flash Sale 100% Ori</h6>
                        <small class="opacity-75">Diskon heboh hingga 90% setiap jam</small>
                    </div>
                </div>

                <div class="feature-card d-flex align-items-center gap-3">
                    <div class="fs-3"><i class="fa-solid fa-shield-halved"></i></div>
                    <div>
                        <h6 class="mb-0 fw-bold fs-6">Garansi 100% Uang Kembali</h6>
                        <small class="opacity-75">Jaminan transaksi aman dan terpercaya</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Form Login Card -->
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card auth-card p-4 p-sm-5">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-shopee"><i class="fa-solid fa-bag-shopping me-1"></i>TokoKita</h3>
                    <h5 class="fw-bold text-dark mt-2">Log In Ke Akun Anda</h5>
                </div>

                @if(session('status'))
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Email / Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control border-start-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan email Anda" required autofocus>
                        </div>
                        @error('email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                        </div>
                        @error('password') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" id="remember">
                            <label class="form-check-label text-muted fs-7" for="remember">Ingat Saya</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-shopee text-decoration-none fs-7 fw-semibold">Lupa Password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-shopee w-100 mb-3">LOG IN</button>
                </form>

                <div class="text-center mt-3 fs-7">
                    <span class="text-muted">Baru di TokoKita?</span>
                    <a href="{{ route('register') }}" class="text-shopee text-decoration-none fw-bold ms-1">Daftar Sekarang</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>