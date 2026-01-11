@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
    <div class="container py-4">

        {{-- Header & Judul --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <h2 class="fw-bold font-playfair mb-3 mb-md-0">
                <i class="fas fa-history me-2 text-primary-custom"></i> Riwayat Pesanan
            </h2>

            {{-- TAB FILTER STATUS --}}
            <div class="mb-2">
                <div class="nav nav-pills flex-wrap gap-2 justify-content-center" id="pills-tab" role="tablist">
                    <button class="nav-link rounded-pill border shadow-sm active px-4 small fw-bold" id="filter-all" data-filter="all">
                        Semua
                    </button>
                    <button class="nav-link rounded-pill border shadow-sm bg-white px-3 small fw-bold" id="filter-pending" data-filter="pending">
                        <i class="fas fa-clock me-1 small text-secondary"></i> Menunggu
                    </button>
                    <button class="nav-link rounded-pill border shadow-sm bg-white px-3 small fw-bold" id="filter-process" data-filter="processing">
                        <i class="fas fa-spinner fa-spin me-1 small text-warning"></i> Diproses
                    </button>
                    <button class="nav-link rounded-pill border shadow-sm bg-white px-3 small fw-bold" id="filter-ready" data-filter="ready">
                        <i class="fas fa-shipping-fast me-1 small text-info"></i> Siap/Dikirim
                    </button>
                    <button class="nav-link rounded-pill border shadow-sm bg-white px-3 small fw-bold" id="filter-done" data-filter="completed">
                        <i class="fas fa-check-circle me-1 small text-success"></i> Selesai
                    </button>
                </div>
            </div>
        </div>

        {{-- Alert Notifikasi --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            </div>
        @endif

        {{-- LIST ORDER --}}
        <div class="row" id="order-list">
            @forelse($orders as $order)
                <div class="col-12 mb-4 order-item" data-status="{{ $order->status }}">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden transition-hover">

                        {{-- Card Header: Info Dasar --}}
                        <div
                            class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 40px; height: 40px;">
                                    <i class="fas fa-receipt text-secondary"></i>
                                </div>
                                <div>
                                    <span class="fw-bold d-block text-dark">Order #{{ $order->id }}</span>
                                    <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</small>
                                </div>
                            </div>

                            {{-- Badge Status --}}
                            <div>
                                @if($order->status == 'pending')
                                    <span class="badge bg-secondary text-white rounded-pill px-3 py-2">
                                        <i class="fas fa-clock me-1"></i> Menunggu Konfirmasi
                                    </span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                        <i class="fas fa-spinner fa-spin me-1"></i> Sedang Diproses
                                    </span>
                                    {{-- Auto Refresh jika ada order diproses/pending --}}
                                    <script>setTimeout(function () { window.location.reload(); }, 30000);</script>
                                @elseif($order->status == 'ready')
                                    <span class="badge bg-info text-white rounded-pill px-3 py-2">
                                        <i class="fas fa-bell me-1"></i> Siap Disajikan / Dikirim
                                    </span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success text-white rounded-pill px-3 py-2">
                                        <i class="fas fa-check-double me-1"></i> Selesai
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body px-4 py-4">
                            <div class="row">

                                {{-- KOLOM KIRI: Rincian Menu (List Vertikal Lebih Jelas) --}}
                                <div class="col-lg-7 mb-4 mb-lg-0 pe-lg-5">
                                    <h6 class="text-muted small fw-bold mb-3 text-uppercase ls-1">Rincian Menu</h6>

                                    <div class="d-flex flex-column gap-3">
                                        @foreach($order->items as $item)
                                            <div class="d-flex align-items-start">
                                                {{-- Gambar Produk Besar --}}
                                                <div class="position-relative">
                                                    <img src="{{ asset($item->product->image) }}"
                                                        class="rounded-3 object-fit-cover shadow-sm border" width="70" height="70">
                                                    <span
                                                        class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-dark border border-white shadow-sm"
                                                        style="font-size: 0.65rem;">
                                                        {{ $item->quantity }}x
                                                    </span>
                                                </div>

                                                <div class="ms-3 flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <h6 class="fw-bold text-dark mb-1">{{ $item->product->name }}</h6>
                                                            <p class="text-muted small mb-0">
                                                                @ Rp {{ number_format($item->price, 0, ',', '.') }}
                                                            </p>
                                                        </div>
                                                        <span class="fw-bold text-dark">
                                                            Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                                        </span>
                                                    </div>

                                                    {{-- Catatan (Highlight Kuning agar Jelas) --}}
                                                    @if($item->note)
                                                        <div
                                                            class="mt-2 p-2 bg-warning-subtle rounded-3 border border-warning-subtle d-inline-block">
                                                            <small class="text-dark fw-semibold d-flex align-items-center"
                                                                style="font-size: 0.75rem; line-height: 1.2;">
                                                                <i class="fas fa-pen-alt me-2 text-warning-emphasis"></i>
                                                                {{ $item->note }}
                                                            </small>
                                                        </div>
                                                    @endif

                                                    {{-- TOMBOL RATING (Only for Completed Orders) --}}
                                                    @if($order->status == 'completed' && !$item->rating)
                                                        <div class="mt-2">
                                                            <button class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#ratingModal"
                                                                data-name="{{ $item->product->name }}"
                                                                data-url="{{ route('reviews.store', ['order' => $order->id, 'item' => $item->id]) }}">
                                                                <i class="fas fa-star me-1"></i> Beri Ulasan
                                                            </button>
                                                        </div>
                                                    @elseif($item->rating)
                                                        <div class="mt-2 text-warning small fw-bold">
                                                            <i class="fas fa-star"></i> {{ $item->rating }} / 5 (Dinilai)
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            {{-- Garis pemisah antar item --}}
                                            @if(!$loop->last)
                                            <hr class="border-light my-2"> @endif
                                        @endforeach
                                    </div>
                                </div>

                                {{-- KOLOM KANAN: Ringkasan & Tombol --}}
                                <div class="col-lg-5 ps-lg-5 border-start-lg">
                                    <div class="bg-light p-3 rounded-4 mb-4">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted small">Metode Pembayaran</span>
                                            <span
                                                class="fw-bold text-dark small text-uppercase">{{ $order->payment_method }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted small">Total Item</span>
                                            <span class="fw-bold text-dark small">{{ $order->items->sum('quantity') }}
                                                Item</span>
                                        </div>
                                        <hr class="my-2 border-secondary opacity-10">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-dark">Total Tagihan</span>
                                            <h4 class="fw-bold text-primary-custom mb-0">Rp
                                                {{ number_format($order->total_price, 0, ',', '.') }}
                                            </h4>
                                        </div>
                                    </div>

                                    {{-- ACTION BUTTONS --}}
                                    <div class="d-flex flex-column gap-2">
                                        {{-- Tombol Invoice --}}
                                        <a href="{{ route('orders.show', $order->id) }}"
                                            class="btn btn-outline-secondary rounded-pill w-100 fw-bold">
                                            <i class="fas fa-file-invoice me-2"></i> Lihat Invoice / Struk
                                        </a>

                                        {{-- Tombol Status Action --}}
                                        @if($order->status == 'pending')
                                            @if(($order->payment_method == 'qris' || $order->payment_method == 'transfer') && $order->status == 'pending')
                                                <a href="{{ route('orders.payment', $order->id) }}" class="btn btn-primary-custom rounded-pill w-100 py-2 fw-bold shadow-sm mb-2">
                                                    <i class="fas fa-wallet me-2"></i> Bayar Sekarang
                                                </a>
                                                 <button class="btn btn-light text-muted border rounded-pill w-100 py-2" disabled>
                                                    <i class="fas fa-clock me-2"></i> Menunggu Konfirmasi...
                                                </button>
                                            @else
                                                 <button class="btn btn-light text-muted border rounded-pill w-100 py-2" disabled>
                                                    <i class="fas fa-clock me-2"></i> Menunggu Konfirmasi...
                                                </button>
                                            @endif
                                        @elseif($order->status == 'processing')
                                            <button class="btn btn-warning text-dark border rounded-pill w-100 py-2" disabled>
                                                <i class="fas fa-fire me-2"></i> Sedang Dibuat...
                                            </button>
                                        @elseif($order->status == 'ready')

                                            <form action="{{ route('orders.receive', $order->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    class="btn btn-primary-custom rounded-pill w-100 py-2 mt-2 fw-bold shadow-sm"
                                                    onclick="return confirm('Sudah menerima pesanan? Lanjutkan?')">
                                                    <i class="fas fa-check-circle me-2"></i> Konfirmasi Terima
                                                </button>
                                            </form>
                                        @elseif($order->status == 'completed')
                                            <a href="{{ route('menu') }}"
                                                class="btn btn-primary-custom rounded-pill w-100 py-2 fw-bold shadow-sm">
                                                <i class="fas fa-redo me-2"></i> Pesan Lagi
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="mb-3 opacity-25">
                        <i class="fas fa-history fa-4x text-secondary"></i>
                    </div>
                    <h4 class="text-muted fw-bold">Belum ada riwayat pesanan</h4>
                    <p class="text-muted mb-4">Yuk, mulai pesan kopi favoritmu sekarang!</p>
                    <a href="{{ route('menu') }}" class="btn btn-primary-custom rounded-pill px-5 py-2 shadow-sm hover-up">
                        Pesan Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- MODAL RATING --}}
    <div class="modal fade" id="ratingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <form id="ratingForm" method="POST">
                    @csrf
                    <div class="modal-header border-0 bg-primary-custom text-white rounded-top-4">
                        <h5 class="modal-title fw-bold">Beri Ulasan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                         <h6 class="mb-3" id="ratingProductName"></h6>
                         <div class="rating-stars mb-3">
                             @for($i=1; $i<=5; $i++)
                                <i class="fas fa-star fa-2x star-icon text-muted cursor-pointer" data-value="{{ $i }}"></i>
                             @endfor
                             <input type="hidden" name="rating" id="ratingInput" required>
                         </div>
                         <textarea name="review" class="form-control rounded-3 bg-light border-0" rows="3" placeholder="Bagaimana rasanya? Ceritakan sedikit..."></textarea>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold">Kirim Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // ... Logic Tabs lama ...
             const buttons = document.querySelectorAll('.nav-pills .nav-link');
            const items = document.querySelectorAll('.order-item');

            // Fungsi Filter
            function applyFilter(filterValue) {
                items.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-status') === filterValue) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            }

            buttons.forEach(btn => {
                btn.addEventListener('click', function () {
                    buttons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    const filterValue = this.getAttribute('data-filter');
                    applyFilter(filterValue);
                });
            });

             const urlParams = new URLSearchParams(window.location.search);
            const tab = urlParams.get('tab');

            if (tab === 'completed') {
                const doneBtn = document.getElementById('filter-done');
                if (doneBtn) {
                    doneBtn.click();
                }
            }

            // --- LOGIC RATING ---
            const ratingModal = document.getElementById('ratingModal');
            const ratingForm = document.getElementById('ratingForm');
            const ratingProductName = document.getElementById('ratingProductName');
            const stars = document.querySelectorAll('.star-icon');
            const ratingInput = document.getElementById('ratingInput');

            ratingModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const productName = button.getAttribute('data-name');
                const actionUrl = button.getAttribute('data-url');
                
                ratingProductName.textContent = "Ulas " + productName;
                ratingForm.action = actionUrl;
                
                // Reset form
                ratingInput.value = '';
                document.querySelector('textarea[name="review"]').value = '';
                stars.forEach(s => s.classList.replace('text-warning', 'text-muted'));
            });

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const value = this.getAttribute('data-value');
                    ratingInput.value = value;
                    
                    // Highlight stars
                    stars.forEach(s => {
                        if (s.getAttribute('data-value') <= value) {
                            s.classList.replace('text-muted', 'text-warning');
                        } else {
                            s.classList.replace('text-warning', 'text-muted');
                        }
                    });
                });
            });
        });
    </script>


    <style>
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        .ls-1 {
            letter-spacing: 1px;
        }

        .transition-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .transition-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05) !important;
        }

        /* Garis pemisah vertikal khusus desktop */
        @media (min-width: 992px) {
            .border-start-lg {
                border-left: 1px solid #eee;
            }
        }

        .nav-pills .nav-link.active {
            background-color: var(--coffee-primary) !important;
            color: white !important;
        }

        .nav-pills .nav-link {
            color: #555;
            white-space: nowrap; /* Prevent wrapping text inside buttons */
        }

        @media (max-width: 576px) {
            .card-header {
                padding: 1rem !important; /* Reduce padding on mobile header */
            }
            .card-body.px-4.py-4 {
                padding: 1rem !important; /* Reduce padding on mobile body */
            }
            .order-item h6, .order-item .badge {
                font-size: 0.85rem;
            }
        }
    </style>
@endsection