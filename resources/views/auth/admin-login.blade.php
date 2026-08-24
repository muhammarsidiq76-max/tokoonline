<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Dashboard Management</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts (Plus Jakarta Sans) -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            /* Gambar Latar Belakang Bertema Modern/E-commerce Overlay */
            background: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)), 
                        url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=2015&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* Glassmorphism Card Effect */
        .admin-card {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.125);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }

        /* Input Custom Styling */
        .form-control {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #f8fafc;
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background-color: rgba(15, 23, 42, 0.8);
            border-color: #ee4d2d;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(238, 77, 45, 0.2);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .input-group-text {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-right: none;
            color: #ee4d2d;
            border-radius: 12px 0 0 12px;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        /* Gradient Button */
        .btn-admin {
            background: linear-gradient(135deg, #ee4d2d 0%, #ff7337 100%);
            color: #ffffff;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: 0.5px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px -5px rgba(238, 77, 45, 0.4);
        }

        .btn-admin:hover {
            background: linear-gradient(135deg, #e03c1b 0%, #ee4d2d 100%);
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(238, 77, 45, 0.5);
            color: #ffffff;
        }

        .icon-badge {
            width: 70px;
            height: 70px;
            background: rgba(238, 77, 45, 0.15);
            border: 1px solid rgba(238, 77, 45, 0.3);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
            
            <div class="card admin-card p-4 p-sm-5">
                
                <!-- Header Card -->
                <div class="text-center mb-4">
                    <div class="icon-badge mb-3">
                        <i class="fa-solid fa-user-shield text-danger fs-2"></i>
                    </div>
                    <h3 class="fw-bold text-white mb-1">Admin Portal</h3>
                    <p class="text-secondary small mb-0">Masuk untuk mengelola sistem & data toko</p>
                </div>

                <!-- Alert Feedback (Error global) -->
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 bg-danger bg-opacity-20 text-danger-emphasis mb-4" role="alert">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Form Login Admin -->
                <form method="POST" action="{{ route('admin.login.post') }}">
                    @csrf
                    
                    <!-- Input Email -->
                    <div class="mb-3">
                        <label class="form-label text-light fw-semibold small">Email Administrator</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" placeholder="admin@tokokita.com" required autofocus>
                        </div>
                        @error('email') 
                            <small class="text-danger mt-1 d-block fw-semibold"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</small> 
                        @enderror
                    </div>

                    <!-- Input Password -->
                    <div class="mb-4">
                        <label class="form-label text-light fw-semibold small">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="••••••••" required>
                        </div>
                        @error('password') 
                            <small class="text-danger mt-1 d-block fw-semibold"><i class="fa-solid fa-circle-exclamation me-1"></i>{{ $message }}</small> 
                        @enderror
                    </div>

                    <!-- Remember Me Option -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" style="cursor: pointer;">
                            <label class="form-check-label text-secondary small" for="remember" style="cursor: pointer;">
                                Ingat Saya
                            </label>
                        </div>
                    </div>

                    <!-- Button Submit -->
                    <button type="submit" class="btn btn-admin w-100 mb-3">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>MASUK KE DASHBOARD
                    </button>
                </form>

                <!-- Footer Back Link -->
                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-secondary text-decoration-none small hover-light">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Login User
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>