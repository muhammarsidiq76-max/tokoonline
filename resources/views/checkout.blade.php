@extends('layouts.app')

@section('content')
<div class="container py-3">
    <h4 class="fw-bold mb-3"><i class="fa-solid fa-credit-card text-shopee me-2"></i>Pengiriman & Pembayaran</h4>

    <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <!-- Informasi Penerima & Alamat -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white fw-bold py-3">
                        <i class="fa-solid fa-location-dot text-shopee me-2"></i>Alamat Pengiriman
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Penerima</label>
                            <input type="text" name="recipient_name" class="form-control" value="{{ auth()->user()->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">No. WhatsApp / Telepon</label>
                            <input type="text" name="recipient_phone" class="form-control" value="{{ auth()->user()->phone ?? '08123456789' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Lengkap Pengiriman</label>
                            <textarea name="shipping_address" class="form-control" rows="3" required>{{ auth()->user()->address ?? 'Jl. Raya No. 123, Kecamatan, Kota' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold py-3">
                        <i class="fa-solid fa-wallet text-shopee me-2"></i>Metode Pembayaran
                    </div>
                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" checked onchange="toggleTransferProof(false)">
                            <label class="form-check-label fw-semibold" for="cod">
                                <i class="fa-solid fa-hand-holding-dollar me-1 text-success"></i> Cash On Delivery (COD) / Bayar di Tempat
                            </label>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="transfer" onchange="toggleTransferProof(true)">
                            <label class="form-check-label fw-semibold" for="transfer">
                                <i class="fa-solid fa-building-columns me-1 text-primary"></i> Transfer Bank (BCA: 123-456-7890 a/n TokoKita)
                            </label>
                        </div>

                        <!-- Form Upload Bukti Transfer -->
                        <div id="transferProofInput" class="mt-3 p-3 bg-light rounded d-none">
                            <label class="form-label fw-semibold text-danger">Upload Bukti Transfer (Wajib jika pilih Transfer)</label>
                            <input type="file" name="payment_proof" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Rincian Produk -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold py-3">Rincian Pesanan</div>
                    <div class="card-body">
                        @foreach($carts as $cart)
                            <div class="d-flex align-items-center mb-3">
                                <img src="{{ $cart->product->image ? asset('storage/' . $cart->product->image) : 'https://via.placeholder.com/60' }}" 
                                     width="50" class="rounded me-3" alt="">
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 text-truncate" style="max-width: 180px;">{{ $cart->product->name }}</h6>
                                    <small class="text-muted">{{ $cart->quantity }} x Rp{{ number_format($cart->product->price, 0, ',', '.') }}</small>
                                </div>
                                <span class="fw-bold">
                                    Rp{{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal Produk</span>
                            <span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Biaya Pengiriman</span>
                            <span>Rp{{ number_format($shippingFee, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total Pembayaran</span>
                            <span class="fw-bold text-shopee fs-4">Rp{{ number_format($subtotal + $shippingFee, 0, ',', '.') }}</span>
                        </div>
                        <button type="submit" class="btn btn-shopee w-100 fw-bold py-2">Buat Pesanan Sekarang</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleTransferProof(show) {
        const inputDiv = document.getElementById('transferProofInput');
        if (show) {
            inputDiv.classList.remove('d-none');
        } else {
            inputDiv.classList.add('d-none');
        }
    }
</script>
@endsection