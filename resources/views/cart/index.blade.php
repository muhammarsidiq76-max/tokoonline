@extends('layouts.app')

@section('content')
<div class="container py-3">
    <h4 class="fw-bold mb-3"><i class="fa-solid fa-cart-shopping text-shopee me-2"></i>Keranjang Belanja</h4>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($carts->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5">
            <div class="card-body">
                <i class="fa-solid fa-basket-shopping text-muted display-1 mb-3"></i>
                <h5>Keranjang Belanja Anda Kosong</h5>
                <p class="text-muted">Yuk, cari produk impianmu sekarang!</p>
                <a href="{{ route('landing') }}" class="btn btn-shopee px-4 fw-bold">Mulai Belanja</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold py-3">Daftar Produk</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($carts as $cart)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="{{ $cart->product->image ? asset('storage/' . $cart->product->image) : 'https://via.placeholder.com/80' }}" 
                                                         width="60" class="rounded me-3 object-fit-cover" alt="">
                                                    <div>
                                                        <h6 class="mb-0 text-truncate" style="max-width: 200px;">{{ $cart->product->name }}</h6>
                                                        <small class="text-muted">Stok: {{ $cart->product->stock }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Rp{{ number_format($cart->product->price, 0, ',', '.') }}</td>
                                            <td>{{ $cart->quantity }}</td>
                                            <td class="fw-bold text-shopee">
                                                Rp{{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <form action="{{ route('cart.destroy', $cart->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link text-danger p-0" onclick="return confirm('Hapus item ini?')">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold py-3">Ringkasan Belanja</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Harga ({{ $carts->sum('quantity') }} barang)</span>
                            <span>Rp{{ number_format($carts->sum(fn($c) => $c->product->price * $c->quantity), 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Estimasi Ongkir</span>
                            <span class="text-success fw-bold">Rp10.000</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fw-bold">Total Pembayaran</span>
                            <span class="fw-bold text-shopee fs-5">
                                Rp{{ number_format($carts->sum(fn($c) => $c->product->price * $c->quantity) + 10000, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('checkout.show') }}" class="btn btn-shopee w-100 fw-bold py-2">
                            Checkout Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection