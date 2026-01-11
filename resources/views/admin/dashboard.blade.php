@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid px-4 pb-5">
    
    {{-- WELCOME BANNER --}}
    <div class="row mb-5">
        <div class="col-12">
            <div class="p-5 rounded-5 text-white position-relative overflow-hidden shadow-lg" 
                 style="background: linear-gradient(120deg, var(--coffee-primary) 0%, #2c2c2c 100%);">
                <div class="position-relative z-index-1">
                    <span class="badge bg-white text-dark rounded-pill px-3 py-2 mb-3 fw-bold shadow-sm">
                        <i class="fas fa-crown text-warning me-1"></i> Admin Panel
                    </span>
                    <h1 class="display-4 fw-bold font-playfair mb-2">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
                    <p class="lead opacity-75 mb-0" style="max-width: 600px;">
                        Pantau performa bisnismu hari ini secara real-time. Semuanya terkendali di sini.
                    </p>
                </div>
                
                {{-- Decoration --}}
                <div class="position-absolute top-0 end-0 p-4" style="opacity: 0.1;">
                    <i class="fas fa-coffee fa-10x"></i>
                </div>
                <div class="position-absolute bottom-0 start-0 p-5" style="transform: translate(-30%, 30%); opacity: 0.1;">
                    <div class="rounded-circle bg-white" style="width: 300px; height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- STATS CARDS --}}
    <div class="row g-4 mb-5">
        {{-- Total Menu --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden hover-scale group">
                <div class="card-body p-4 position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="bg-primary-subtle text-primary p-3 rounded-4">
                            <i class="fas fa-utensils fa-lg"></i>
                        </div>
                        <span class="badge bg-light text-muted border rounded-pill">Total Menu</span>
                    </div>
                    <h3 class="fw-bold display-5 mb-0 text-dark">{{ $totalProducts }}</h3>
                    <p class="text-muted small mb-0">Item tersedia</p>
                </div>
                <div class="position-absolute bottom-0 end-0 opacity-0 group-hover-opacity transition-all p-3">
                    <i class="fas fa-utensils fa-4x text-primary opacity-10 transform-rotate"></i>
                </div>
            </div>
        </div>

        {{-- Total Pesanan --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden hover-scale group">
                <div class="card-body p-4 position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                         <div class="bg-success-subtle text-success p-3 rounded-4">
                            <i class="fas fa-shopping-bag fa-lg"></i>
                        </div>
                        <span class="badge bg-light text-muted border rounded-pill">Pesanan</span>
                    </div>
                    <h3 class="fw-bold display-5 mb-0 text-dark">{{ $totalOrders }}</h3>
                     <p class="text-muted small mb-0">Total masuk</p>
                </div>
                 <div class="position-absolute bottom-0 end-0 opacity-0 group-hover-opacity transition-all p-3">
                    <i class="fas fa-shopping-bag fa-4x text-success opacity-10 transform-rotate"></i>
                </div>
            </div>
        </div>

        {{-- Pendapatan --}}
        <div class="col-md-6 col-lg-3">
             <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden hover-scale group" style="background: linear-gradient(135deg, #FFC107 0%, #FF9800 100%);">
                <div class="card-body p-4 position-relative z-index-1 text-white">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="bg-white bg-opacity-25 text-white p-3 rounded-4">
                            <i class="fas fa-coins fa-lg"></i>
                        </div>
                         <span class="badge bg-white bg-opacity-25 text-white border-0 rounded-pill">Selesai</span>
                    </div>
                     <h3 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                     <p class="text-white text-opacity-75 small mb-0">Total Pendapatan</p>
                </div>
                 <div class="position-absolute bottom-0 end-0 opacity-25 p-3">
                    <i class="fas fa-wallet fa-4x text-white transform-rotate"></i>
                </div>
            </div>
        </div>

        {{-- Pelanggan --}}
        <div class="col-md-6 col-lg-3">
             <div class="card border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden hover-scale group">
                <div class="card-body p-4 position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="bg-info-subtle text-info p-3 rounded-4">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                        <span class="badge bg-light text-muted border rounded-pill">Pelanggan</span>
                    </div>
                    <h3 class="fw-bold display-5 mb-0 text-dark">{{ $totalUsers }}</h3>
                    <p class="text-muted small mb-0">Akun terdaftar</p>
                </div>
                 <div class="position-absolute bottom-0 end-0 opacity-0 group-hover-opacity transition-all p-3">
                    <i class="fas fa-users fa-4x text-info opacity-10 transform-rotate"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- RECENT ORDERS TABLE --}}
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-5 h-100 overflow-hidden">
                <div class="card-header bg-white py-4 px-4 border-bottom-0 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 font-playfair">📦 Pesanan Terbaru</h5>
                        <p class="text-muted small mb-0">5 transaksi terakhir yang masuk.</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm hover-up">
                        Lihat Semua <i class="fas fa-arrow-right ms-2 small"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-table">
                        <thead class="bg-light">
                            <tr>
                                <th class="px-4 py-3 text-secondary text-uppercase small fw-bold ls-1">ID Order</th>
                                <th class="py-3 text-secondary text-uppercase small fw-bold ls-1">Pelanggan</th>
                                <th class="py-3 text-secondary text-uppercase small fw-bold ls-1">Status</th>
                                <th class="py-3 text-secondary text-uppercase small fw-bold ls-1 text-end px-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="px-4">
                                    <span class="fw-bold text-primary-custom">#{{ $order->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-3 bg-gradient-generated text-white fw-bold shadow-sm">
                                            {{ substr($order->user->name ?? 'G', 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="d-block fw-bold text-dark">{{ $order->user->name ?? 'Guest' }}</span>
                                            <small class="text-muted" style="font-size: 0.75rem;">
                                                <i class="far fa-clock me-1"></i> {{ $order->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $statusClass = match($order->status) {
                                            'pending' => 'bg-secondary-subtle text-secondary',
                                            'processing' => 'bg-warning-subtle text-warning',
                                            'ready' => 'bg-info-subtle text-info',
                                            'completed' => 'bg-success-subtle text-success',
                                            default => 'bg-light text-dark'
                                        };
                                        $statusLabel = match($order->status) {
                                            'pending' => 'Menunggu',
                                            'processing' => 'Diproses',
                                            'ready' => 'Siap Diambil',
                                            'completed' => 'Selesai',
                                            default => $order->status
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }} rounded-pill px-3 py-2 fw-bold">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="text-end px-4">
                                    <span class="fw-bold text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="opacity-25 mb-2">
                                        <i class="fas fa-box-open fa-3x"></i>
                                    </div>
                                    <p class="text-muted fw-bold">Belum ada pesanan terbaru.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="col-xl-4">
            <h5 class="fw-bold mb-3 ms-1 font-playfair">⚡ Aksi Cepat</h5>
            <div class="row g-3">
                <div class="col-12">
                     <a href="{{ route('admin.products.index') }}" class="card border-0 shadow-sm rounded-4 text-decoration-none hover-up overflow-hidden h-100">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-primary-custom text-white p-3 rounded-circle me-3 shadow-sm">
                                <i class="fas fa-utensils fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Kelola Menu</h6>
                                <p class="text-muted small mb-0">Tambah, edit, atau hapus menu.</p>
                            </div>
                            <div class="ms-auto">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </a>
                </div>
                 <div class="col-12">
                     <a href="{{ route('admin.reports.index') }}" class="card border-0 shadow-sm rounded-4 text-decoration-none hover-up overflow-hidden h-100">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-success text-white p-3 rounded-circle me-3 shadow-sm">
                                <i class="fas fa-chart-line fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Laporan Keuangan</h6>
                                <p class="text-muted small mb-0">Cek omzet & penjualan.</p>
                            </div>
                             <div class="ms-auto">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </a>
                </div>
                 <div class="col-12">
                     <a href="{{ route('admin.users.index') }}" class="card border-0 shadow-sm rounded-4 text-decoration-none hover-up overflow-hidden h-100">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-info text-white p-3 rounded-circle me-3 shadow-sm">
                                <i class="fas fa-users-cog fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Kelola User</h6>
                                <p class="text-muted small mb-0">Atur akun & hak akses.</p>
                            </div>
                             <div class="ms-auto">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </a>
                </div>
                {{-- NEW: Tombol Ulasan --}}
                 <div class="col-12">
                     <a href="{{ route('admin.reviews.index') }}" class="card border-0 shadow-sm rounded-4 text-decoration-none hover-up overflow-hidden h-100">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-warning text-white p-3 rounded-circle me-3 shadow-sm">
                                <i class="fas fa-star fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Ulasan Masuk</h6>
                                <p class="text-muted small mb-0">Lihat feedback pelanggan.</p>
                            </div>
                             <div class="ms-auto">
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .font-playfair { font-family: 'Playfair Display', serif; }
    .ls-1 { letter-spacing: 1px; }
    
    .hover-scale { transition: transform 0.3s ease, box-shadow 0.3s ease; }
    .hover-scale:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }

    .hover-up { transition: transform 0.2s ease; }
    .hover-up:hover { transform: translateY(-3px); }

    .group-hover-opacity { transition: opacity 0.3s ease; }
    .group:hover .group-hover-opacity { opacity: 0.1 !important; }
    
    .transform-rotate { transform: rotate(-15deg); }

    .avatar-circle {
        width: 40px; height: 40px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .bg-gradient-generated {
        background: linear-gradient(135deg, var(--coffee-primary) 0%, var(--coffee-dark) 100%);
    }

    .custom-table tr td { vertical-align: middle; padding-top: 1rem; padding-bottom: 1rem; }
    .custom-table tr:last-child td { border-bottom: 0; }
</style>
@endsection