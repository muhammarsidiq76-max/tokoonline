<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - TokoKita</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        :root { --shopee-orange: #ee4d2d; }
        body { background-color: #f8fafc; }
        .bg-shopee { background-color: var(--shopee-orange); }
        .btn-shopee { background-color: var(--shopee-orange); color: white; border: none; }
        .btn-shopee:hover { background-color: #f53d2d; color: white; }

        .profile-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            background: #ffffff;
        }

        .avatar-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto;
        }

        .avatar-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        .btn-camera {
            position: absolute;
            bottom: 2px;
            right: 2px;
            background: var(--shopee-orange);
            color: #fff;
            border: 2px solid #fff;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .btn-camera:hover { transform: scale(1.1); color: #fff; }
        .stat-box { background: #f8fafc; border-radius: 12px; padding: 12px; text-align: center; }
    </style>
</head>
<body>

    <!-- Header Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-shopee sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="/home">
                <i class="fa-solid fa-bag-shopping me-2"></i>TokoKita
            </a>
            <a href="/home" class="btn btn-outline-light btn-sm fw-semibold rounded-pill px-3">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali Belanja
            </a>
        </div>
    </nav>

    <!-- Main Profile View -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="card profile-card p-4 p-md-5">
                    
                    <!-- Alert Notifikasi Sukses -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- FORM UTAMA DENGAN METHOD POST DAN ENCTYPE -->
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Top Avatar Section -->
                        <div class="text-center mb-4">
                            <div class="avatar-wrapper mb-3">
                                @if (Auth::user()->avatar)
                                    <img id="avatarPreview" src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Foto Profil" class="avatar-img">
                                @else
                                    <img id="avatarPreview" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ee4d2d&color=ffffff&size=200" alt="Foto Profil" class="avatar-img">
                                @endif
                                
                                <label for="uploadPhoto" class="btn-camera" title="Ubah Foto Profil">
                                    <i class="fa-solid fa-camera fs-6"></i>
                                </label>
                                <input type="file" id="uploadPhoto" name="avatar" class="d-none" accept="image/*" onchange="previewImage(event)">
                            </div>
                            
                            <h4 class="fw-bold mb-1">{{ Auth::user()->name }}</h4>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-3 py-2 rounded-pill fw-semibold">
                                <i class="fa-solid fa-shield-halved me-1"></i> {{ ucfirst(Auth::user()->role ?? 'Pelanggan') }}
                            </span>
                        </div>

                        <!-- Mini Stat Cards -->
                        <div class="row g-3 mb-4">
                            <div class="col-4">
                                <div class="stat-box">
                                    <i class="fa-solid fa-receipt text-danger fs-4 mb-1"></i>
                                    <h6 class="fw-bold mb-0">12</h6>
                                    <small class="text-muted" style="font-size: 11px;">Pesanan</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-box">
                                    <i class="fa-solid fa-ticket text-warning fs-4 mb-1"></i>
                                    <h6 class="fw-bold mb-0">5</h6>
                                    <small class="text-muted" style="font-size: 11px;">Voucher</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-box">
                                    <i class="fa-solid fa-coins text-success fs-4 mb-1"></i>
                                    <h6 class="fw-bold mb-0">2.500</h6>
                                    <small class="text-muted" style="font-size: 11px;">Poin Saya</small>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4 opacity-10">

                        <!-- Information Fields -->
                        <h5 class="fw-bold mb-3"><i class="fa-solid fa-id-card text-danger me-2"></i>Informasi Akun</h5>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
                                    <input type="text" name="name" class="form-control border-start-0" value="{{ old('name', Auth::user()->name) }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Alamat Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-envelope text-muted"></i></span>
                                    <input type="email" class="form-control bg-light border-start-0" value="{{ Auth::user()->email }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Nomor Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-phone text-muted"></i></span>
                                    <input type="text" name="phone" class="form-control border-start-0" value="{{ old('phone', Auth::user()->phone) }}" placeholder="0812xxxxxxx">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">Role Akun</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user-gear text-muted"></i></span>
                                    <input type="text" class="form-control bg-light border-start-0 text-capitalize" value="{{ Auth::user()->role ?? 'Pelanggan' }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 pt-2">
                            <a href="/home" class="btn btn-light border rounded-3 fw-semibold">Batal</a>
                            <!-- TOMBOL SUBMIT AKTIF -->
                            <button type="submit" class="btn btn-shopee px-4 rounded-3 fw-semibold">Simpan Perubahan</button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('avatarPreview');
                output.src = reader.result;
            };
            if(event.target.files[0]){
                reader.readAsDataURL(event.target.files[0]);
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>