@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container-fluid px-4 pb-5">
    
    {{-- HEADER & FILTER --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end mb-5 gap-3">
        <div>
            <h2 class="fw-bold font-playfair mb-1"><i class="fas fa-chart-line text-primary me-2"></i>Laporan Penjualan</h2>
            <p class="text-muted mb-0">Analisis performa bisnis Anda secara detail.</p>
        </div>
        
        <form action="{{ route('admin.reports.index') }}" method="GET" class="bg-white p-2 rounded-pill shadow-sm d-flex align-items-center border">
            <div class="input-group input-group-sm border-0">
                <span class="input-group-text bg-transparent border-0 text-muted ps-3"><i class="far fa-calendar-alt"></i></span>
                <input type="date" name="start_date" class="form-control border-0 fw-bold text-secondary" value="{{ $startDate }}">
                <span class="input-group-text bg-transparent border-0 text-muted">s/d</span>
                <input type="date" name="end_date" class="form-control border-0 fw-bold text-secondary" value="{{ $endDate }}">
                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 fw-bold ms-2">Filter</button>
            </div>
        </form>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-4 mb-5">
        {{-- Pendapatan Hari Ini --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden position-relative text-white" 
                 style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <div class="card-body p-4 position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <span class="badge bg-white bg-opacity-25 border-0 rounded-pill">Hari Ini</span>
                    </div>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
                    <p class="mb-0 text-white text-opacity-75 small">Pendapatan Real-time</p>
                </div>
                <div class="position-absolute bottom-0 end-0 p-3 opacity-25">
                    <i class="fas fa-coins fa-5x transform-rotate"></i>
                </div>
            </div>
        </div>

        {{-- Total Pendapatan (Filtered) --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden position-relative text-white" 
                 style="background: linear-gradient(135deg, var(--coffee-primary) 0%, #4B3621 100%);">
                <div class="card-body p-4 position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                         <div class="bg-white bg-opacity-25 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-wallet"></i>
                        </div>
                        <span class="badge bg-white bg-opacity-25 border-0 rounded-pill">Total Periode Ini</span>
                    </div>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <p class="mb-0 text-white text-opacity-75 small">Total Pendapatan</p>
                </div>
                 <div class="position-absolute bottom-0 end-0 p-3 opacity-25">
                    <i class="fas fa-chart-bar fa-5x transform-rotate"></i>
                </div>
            </div>
        </div>

        {{-- Total Order (Filtered) --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden position-relative bg-white group">
                <div class="card-body p-4 position-relative z-index-1">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="bg-warning-subtle text-warning rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                         <span class="badge bg-light text-muted border rounded-pill">Terjual</span>
                    </div>
                    <h3 class="fw-bold mb-0 text-dark">{{ $totalOrders }} <small class="fs-6 text-muted fw-normal">Pesanan</small></h3>
                    <p class="mb-0 text-muted small">Total Order Selesai</p>
                </div>
                 <div class="position-absolute bottom-0 end-0 p-3 opacity-10">
                    <i class="fas fa-receipt fa-5x text-warning transform-rotate"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- SALES CHART --}}
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-5 h-100">
                <div class="card-header bg-white py-4 px-4 border-bottom-0">
                    <h5 class="fw-bold mb-0 font-playfair">📈 Tren Penjualan</h5>
                    <p class="text-muted small mb-0">Grafik pendapatan harian dalam periode yang dipilih.</p>
                </div>
                <div class="card-body px-4 pb-4">
                    <canvas id="salesChart" height="300"></canvas>
                </div>
            </div>
        </div>

        {{-- TOP PRODUCTS --}}
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-5 h-100">
                <div class="card-header bg-white py-4 px-4 border-bottom-0">
                    <h5 class="fw-bold mb-0 font-playfair">🏆 Menu Terlaris</h5>
                    <p class="text-muted small mb-0">Produk paling diminati periode ini.</p>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($topProducts as $item)
                            <div class="list-group-item border-0 px-4 py-3 d-flex align-items-center hover-bg-light transition-all">
                                <div class="position-relative me-3">
                                    <img src="{{ asset($item->product->image) }}" class="rounded-3 shadow-sm object-fit-cover" width="50" height="50" alt="{{ $item->product->name }}">
                                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-warning border border-white shadow-sm" style="font-size: 0.6rem;">
                                        #{{ $loop->iteration }}
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 150px;">{{ $item->product->name }}</h6>
                                    <div class="d-flex align-items-center mt-1">
                                        <div class="progress flex-grow-1 me-2" style="height: 6px; background-color: #f0f0f0;">
                                            <div class="progress-bar bg-primary-custom rounded-pill" role="progressbar" 
                                                 style="width: {{ ($item->total_sold / $topProducts->first()->total_sold) * 100 }}%"></div>
                                        </div>
                                        <small class="fw-bold text-primary-custom">{{ $item->total_sold }} terjual</small>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="fas fa-mug-hot fa-3x text-muted opacity-25 mb-3"></i>
                                <p class="text-muted fw-bold">Belum ada data penjualan.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        
        const chartData = @json($salesChart);
        const labels = chartData.map(item => {
            const date = new Date(item.date);
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        });
        const dataValues = chartData.map(item => item.total);

        // Gradient Fill
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(111, 78, 55, 0.2)');
        gradient.addColorStop(1, 'rgba(111, 78, 55, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: dataValues,
                    borderColor: '#6F4E37',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#6F4E37',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2c2c2c',
                        titleFont: { size: 13 },
                        bodyFont: { size: 13, weight: 'bold' },
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f0f0f0' },
                        ticks: {
                            font: { size: 11 },
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID', { notation: "compact", compactDisplay: "short" });
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });
    });
</script>

<style>
    .font-playfair { font-family: 'Playfair Display', serif; }
    .transform-rotate { transform: rotate(-15deg); }
    .hover-bg-light:hover { background-color: #f8f9fa; }
    .transition-all { transition: all 0.2s ease; }
</style>
@endsection
