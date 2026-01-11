@extends('layouts.app')

@section('title', 'Checkout Pesanan')

@section('content')
    <div class="container py-4">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('cart.show') }}" class="btn btn-outline-secondary rounded-circle me-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h2 class="fw-bold font-playfair mb-0">Pengiriman & Pembayaran</h2>
        </div>

        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="row g-3 g-lg-4">

                {{-- KOLOM KIRI: Form Data Diri & Pembayaran --}}
                <div class="col-lg-7">

                    {{-- 1. Informasi Pengiriman / Meja --}}
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold">
                                @if(session('order_type') == 'delivery')
                                    <i class="fas fa-map-marker-alt me-2 text-primary-custom"></i> Alamat Pengiriman
                                @else
                                    <i class="fas fa-chair me-2 text-primary-custom"></i> Informasi Meja
                                @endif
                            </h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small">Nama Pemesan</label>
                                    <input type="text" class="form-control bg-light" value="{{ Auth::user()->name }}"
                                        readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Nomor WhatsApp <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" placeholder="Contoh: 08123456789"
                                        required>
                                </div>

                                @if(session('order_type') == 'delivery')
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Alamat Lengkap <span
                                                class="text-danger">*</span></label>
                                        <textarea name="address" class="form-control" rows="3"
                                            placeholder="Nama Jalan, No. Rumah, RT/RW, Kecamatan..." required></textarea>
                                    </div>
                                @else
                                    <div class="col-12">
                                        <label class="form-label fw-bold">Nomor Meja <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="table_number" class="form-control" placeholder="Contoh: 5A" required>
                                    </div>
                                @endif

                                <div class="col-12">
                                    <label class="form-label text-muted small">Catatan Tambahan
                                        (Opsional)</label>
                                    <input type="text" name="note" class="form-control"
                                        placeholder="Contoh: Jangan pedas, minta sendok...">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Metode Pembayaran --}}
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-wallet me-2 text-primary-custom"></i> Metode
                                Pembayaran</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                {{-- Pilihan QRIS --}}
                                <div class="col-6 col-md-4">
                                    <label class="payment-card h-100 w-100">
                                        <input type="radio" name="payment_method" value="qris" class="d-none" required
                                            checked>
                                        <div
                                            class="card-content p-3 text-center border rounded-3 h-100 d-flex flex-column align-items-center justify-content-center transition">
                                            <i class="fas fa-qrcode fa-2x mb-2 text-dark"></i>
                                            <span class="fw-bold small d-block">QRIS</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">Scan & Bayar</small>
                                        </div>
                                    </label>
                                </div>

                                {{-- Pilihan Transfer --}}
                                <div class="col-6 col-md-4">
                                    <label class="payment-card h-100 w-100">
                                        <input type="radio" name="payment_method" value="transfer" class="d-none">
                                        <div
                                            class="card-content p-3 text-center border rounded-3 h-100 d-flex flex-column align-items-center justify-content-center transition">
                                            <i class="fas fa-university fa-2x mb-2 text-dark"></i>
                                            <span class="fw-bold small d-block">Transfer</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">BCA / Mandiri</small>
                                        </div>
                                    </label>
                                </div>

                                {{-- Pilihan COD --}}
                                <div class="col-6 col-md-4">
                                    <label class="payment-card h-100 w-100">
                                        <input type="radio" name="payment_method" value="cod" class="d-none">
                                        <div
                                            class="card-content p-3 text-center border rounded-3 h-100 d-flex flex-column align-items-center justify-content-center transition">
                                            <i class="fas fa-hand-holding-usd fa-2x mb-2 text-dark"></i>
                                            <span class="fw-bold small d-block">COD</span>
                                            <small class="text-muted" style="font-size: 0.7rem;">Bayar di Tempat</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- KOLOM KANAN: Ringkasan Order --}}
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 90px;">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold">Ringkasan Pesanan</h6>
                        </div>
                        <div class="card-body p-4">

                            {{-- List Barang Kecil --}}
                            <div class="order-items mb-4 px-2 pt-2" style="max-height: 300px; overflow-y: auto;">
                                @php $total = 0; @endphp
                                @if(session('cart'))
                                    @foreach(session('cart') as $details)
                                        @php $total += $details['price'] * $details['quantity']; @endphp
                                        <div class="d-flex align-items-center mb-3">

                                            <div class="position-relative me-3">
                                                <img src="{{ asset($details['image']) }}" class="rounded-3 object-fit-cover"
                                                    width="60" height="60">
                                                <span
                                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white shadow-sm"
                                                    style="font-size: 0.6rem;">
                                                    {{ $details['quantity'] }}
                                                </span>
                                            </div>

                                            <div class="flex-grow-1">
                                                <h6 class="mb-0 small fw-bold text-truncate" style="max-width: 150px;">
                                                    {{ $details['name'] }}
                                                </h6>
                                                <p class="mb-0 text-muted" style="font-size: 0.75rem;">Rp
                                                    {{ number_format($details['price'], 0, ',', '.') }}
                                                </p>

                                                @if(isset($details['note']) && $details['note'])
                                                    <small class="text-warning fst-italic d-block" style="font-size: 0.7rem;">
                                                        <i class="fas fa-sticky-note me-1"></i> "{{ $details['note'] }}"
                                                    </small>
                                                @endif
                                            </div>
                                            <div class="text-end">
                                                <span class="fw-bold small">Rp
                                                    {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            {{-- Rincian Biaya --}}
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Subtotal</span>
                                    <span class="fw-bold small">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Ongkos Kirim</span>
                                    <span class="text-success small fw-bold">GRATIS (Promo)</span>
                                </div>
                                <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                                    <span class="fw-bold">Total Bayar</span>
                                    <span class="fw-bold text-primary-custom fs-5">Rp
                                        {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- Tombol Bayar (Gembok Dihapus) --}}
                            <button type="submit"
                                class="btn btn-primary-custom w-100 rounded-pill fw-bold py-3 mt-4 shadow-sm transition-transform">
                                Bayar Sekarang
                            </button>

                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <style>
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        .payment-card {
            cursor: pointer;
        }

        .payment-card .card-content {
            background-color: #fff;
            border: 2px solid #eee !important;
            color: #6c757d;
        }

        .payment-card input:checked+.card-content {
            background-color: #fdf8f3;
            border: 2px solid var(--coffee-primary) !important;
            color: var(--coffee-primary);
            box-shadow: 0 4px 10px rgba(111, 78, 55, 0.15);
        }

        .payment-card input:checked+.card-content i {
            color: var(--coffee-primary) !important;
        }

        .transition-transform:hover {
            transform: translateY(-2px);
        }

        .transition {
            transition: all 0.2s ease;
        }
    </style>
@endsection