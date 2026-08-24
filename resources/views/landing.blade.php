@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Banner Promotional Carousel -->
    <div class="card bg-shopee text-white border-0 rounded-3 mb-4 shadow-sm p-4 text-center">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-bolt me-2"></i>FLASH SALE HARI INI</h2>
        <p class="mb-0">Gratis Ongkir Min. Belanja Rp0 & Cash On Delivery (COD) Ke Seluruh Indonesia</p>
    </div>

    <!-- Grid Produk Shopee Style -->
    <h5 class="fw-bold text-secondary mb-3"><i class="fa-solid fa-fire text-shopee me-2"></i>REKOMENDASI PRODUK</h5>

    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-3">
        @forelse($products as $product)
            <div class="col">
                <div class="card h-100 product-card shadow-sm rounded-2 overflow-hidden">
                    <div class="position-relative">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/300x300?text=Produk' }}" 
                             class="card-img-top object-fit-cover" style="height: 180px;" alt="{{ $product->name }}">
                        <span class="position-absolute top-0 start-0 m-2 badge-mall">Mall</span>
                    </div>

                    <div class="card-body p-2 d-flex flex-column justify-content-between">
                        <div>
                            <p class="card-text text-dark text-truncate-2 mb-2 style-title" style="font-size: 13px; line-height: 1.3;">
                                {{ $product->name }}
                            </p>
                            <div class="d-flex align-items-center gap-1 mb-1" style="font-size: 11px;">
                                <span class="text-warning"><i class="fa-solid fa-star"></i> 4.9</span>
                                <span class="text-muted">| Terjual 100+</span>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-between align-items-baseline mt-2">
                                <span class="fw-bold text-shopee fs-6">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                                <small class="text-muted" style="font-size: 10px;">Stok: {{ $product->stock }}</small>
                            </div>

                            <div class="mt-2">
                                @auth
                                    @if(auth()->user()->role === 'buyer')
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-shopee btn-sm w-100 fw-semibold">
                                                <i class="fa-solid fa-cart-plus me-1"></i>+ Keranjang
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" onclick="alert('Silahkan login terlebih dahulu untuk checkout!')" class="btn btn-shopee btn-sm w-100 fw-semibold">
                                        Beli Sekarang
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-box-open fs-1 text-muted mb-2"></i>
                <p class="text-muted">Belum ada produk yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection