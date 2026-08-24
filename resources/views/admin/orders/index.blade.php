@extends('layouts.main')

@section('title', 'Kelola Pesanan - Admin TokoKita')

@section('content')
<div class="container py-4">
    <!-- Header Halaman -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Kelola Pesanan Pelanggan</h4>
            <p class="text-muted small mb-0">Verifikasi bukti transfer dan kelola status pembayaran pesanan.</p>
        </div>
        <button onclick="window.location.reload()" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
            <i class="fa-solid fa-rotate me-1"></i> Refresh Data
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filter Tab Status -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-2">
            <ul class="nav nav-pills gap-2">
                <li class="nav-item">
                    <a class="nav-link rounded-pill fw-semibold small {{ request('status', 'menunggu_konfirmasi') == 'menunggu_konfirmasi' ? 'active bg-danger text-white' : 'text-dark' }}" 
                       href="{{ route('admin.orders.index', ['status' => 'menunggu_konfirmasi']) }}">
                        Menunggu Konfirmasi 
                        <span class="badge bg-light text-danger rounded-circle ms-1">{{ $countMenunggu ?? 0 }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill fw-semibold small {{ request('status') == 'dibayar' ? 'active bg-danger text-white' : 'text-dark' }}" 
                       href="{{ route('admin.orders.index', ['status' => 'dibayar']) }}">
                        Sudah Dikonfirmasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill fw-semibold small {{ request('status') == 'ditolak' ? 'active bg-danger text-white' : 'text-dark' }}" 
                       href="{{ route('admin.orders.index', ['status' => 'ditolak']) }}">
                        Pembayaran Ditolak
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill fw-semibold small {{ request('status') == null ? 'active bg-danger text-white' : 'text-dark' }}" 
                       href="{{ route('admin.orders.index') }}">
                        Semua Pesanan
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Tabel Pesanan -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-4">Kode / Tanggal</th>
                        <th scope="col">Pelanggan</th>
                        <th scope="col">Total Pembayaran</th>
                        <th scope="col">Bukti Transfer</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <!-- Kode & Tanggal -->
                            <td class="ps-4">
                                <span class="fw-bold text-danger">#{{ $order->code }}</span>
                                <div class="text-muted" style="font-size: 11px;">
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </div>
                            </td>

                            <!-- Pelanggan -->
                            <td>
                                <div class="fw-semibold text-dark">{{ $order->user->name ?? 'User Non-Aktif' }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $order->user->email ?? '-' }}</div>
                            </td>

                            <!-- Total -->
                            <td>
                                <div class="fw-bold text-dark">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</div>
                                <span class="badge bg-light text-secondary border" style="font-size: 10px;">{{ $order->payment_method ?? 'Transfer Bank' }}</span>
                            </td>

                            <!-- Bukti Transfer -->
                            <td>
                                @if($order->payment_proof)
                                    <button type="button" 
                                            onclick="openProofModal('{{ asset('storage/' . $order->payment_proof) }}', '{{ $order->code }}')"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 text-decoration-none" style="font-size: 12px;">
                                        <i class="fa-regular fa-image me-1"></i> Lihat Bukti
                                    </button>
                                @else
                                    <span class="text-muted italic" style="font-size: 12px;">Belum Diunggah</span>
                                @endif
                            </td>

                            <!-- Status Badge -->
                            <td>
                                @if($order->status === 'menunggu_konfirmasi')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Menunggu Konfirmasi</span>
                                @elseif($order->status === 'dibayar')
                                    <span class="badge bg-success rounded-pill px-3 py-1">Sudah Dikonfirmasi</span>
                                @elseif($order->status === 'ditolak')
                                    <span class="badge bg-danger rounded-pill px-3 py-1">Pembayaran Ditolak</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-1">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="text-end pe-4">
                                @if($order->status === 'menunggu_konfirmasi')
                                    <!-- Form Terima -->
                                    <form action="{{ route('admin.orders.confirm', $order->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                onclick="return confirm('Apakah Anda yakin ingin mengonfirmasi pembayaran pesanan ini?')"
                                                class="btn btn-sm btn-success fw-semibold rounded-pill px-3">
                                            <i class="fa-solid fa-check me-1"></i> Terima
                                        </button>
                                    </form>

                                    <!-- Form Tolak -->
                                    <form action="{{ route('admin.orders.reject', $order->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                onclick="return confirm('Apakah Anda yakin ingin menolak pembayaran pesanan ini?')"
                                                class="btn btn-sm btn-outline-danger fw-semibold rounded-pill px-3">
                                            <i class="fa-solid fa-xmark me-1"></i> Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">Selesai Ditinjau</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-2 mb-2 d-block"></i>
                                Tidak ada data pesanan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($orders, 'hasPages') && $orders->hasPages())
            <div class="card-footer bg-white border-top-0 py-3">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Pop-up Lihat Bukti Transfer -->
<div class="modal fade" id="proofModal" tabindex="-1" aria-labelledby="proofModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title fw-bold" id="proofModalLabel">
                    <i class="fa-regular fa-image me-2"></i>Bukti Transfer <span id="modalOrderCode"></span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light p-3">
                <img id="modalProofImage" src="" alt="Bukti Transfer" class="img-fluid rounded-3 shadow-sm" style="max-height: 70vh; object-fit: contain;">
            </div>
            <div class="modal-footer bg-white border-top-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Script Modal Bootstrap 5 -->
<script>
    function openProofModal(imageUrl, orderCode) {
        document.getElementById('modalProofImage').src = imageUrl;
        document.getElementById('modalOrderCode').innerText = '#' + orderCode;
        var modal = new bootstrap.Modal(document.getElementById('proofModal'));
        modal.show();
    }
</script>
@endsection