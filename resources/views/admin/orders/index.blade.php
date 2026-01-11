@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Daftar Pesanan Masuk</h2>
    <span class="badge bg-primary-custom fs-6 rounded-pill px-3">{{ $orders->count() }} Pesanan</span>
</div>

@if(session('success'))
<div class="alert alert-success rounded-3 mb-4 border-0 shadow-sm">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-secondary">
                <tr>
                    <th class="p-3 border-0">ID & Tanggal</th>
                    <th class="p-3 border-0" width="20%">Pelanggan</th>
                    <th class="p-3 border-0" width="25%">Info Pengiriman</th>
                    <th class="p-3 border-0" width="20%">Menu Dipesan</th>
                    <th class="p-3 border-0">Total</th>
                    <th class="p-3 border-0">Status</th>
                    <th class="p-3 border-0 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="p-3">
                        <span class="fw-bold text-dark">#{{ $order->id }}</span><br>
                        <small class="text-muted">{{ $order->created_at->format('d M, H:i') }}</small>
                    </td>
                    <td class="p-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-white border rounded-circle p-2 me-2 text-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="fas fa-user text-secondary"></i>
                            </div>
                            <div>
                                <span class="fw-bold d-block text-dark">{{ $order->user->name }}</span>
                                <small class="text-muted"><i class="fas fa-envelope me-1"></i> {{ $order->user->email }}</small>
                            </div>
                        </div>
                    </td>

                    {{-- INFO PENGIRIMAN (BARU) --}}
                    <td class="p-3">
                        <div class="small text-muted">
                            <div class="mb-1"><i class="fas fa-phone me-1 text-success"></i> {{ $order->phone ?? '-' }}</div>
                            <div class="mb-1"><i class="fas fa-map-marker-alt me-1 text-danger"></i> {{ Str::limit($order->address, 50) }}</div>
                            @if($order->note)
                            <div class="text-warning fst-italic"><i class="fas fa-sticky-note me-1"></i> "{{ $order->note }}"</div>
                            @endif
                        </div>
                    </td>

                    <td class="p-3">
                        <ul class="list-unstyled mb-0 small text-secondary">
                            @foreach($order->items as $item)
                            <li class="mb-1">
                                <span class="fw-bold text-dark">{{ $item->quantity }}x</span>
                                {{ $item->product ? $item->product->name : 'Produk Dihapus' }}
                            </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="p-3 fw-bold text-dark">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                    <td class="p-3">
                        @if($order->status == 'pending')
                        <span class="badge bg-warning text-dark border border-warning rounded-pill px-3">Menunggu</span>
                        @elseif($order->status == 'paid')
                        <span class="badge bg-info text-white border border-info rounded-pill px-3">Dibayar</span>
                        @elseif($order->status == 'completed')
                        <span class="badge bg-success text-white border border-success rounded-pill px-3">Selesai</span>
                        @else
                        <span class="badge bg-danger text-white border border-danger rounded-pill px-3">Batal</span>
                        @endif
                    </td>
                    <td class="p-3 text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                Proses
                            </button>
                            <ul class="dropdown-menu shadow border-0">
                                <li>
                                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="paid">
                                        <button class="dropdown-item" type="submit"><i class="fas fa-check text-success me-2"></i> Tandai Dibayar</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button class="dropdown-item" type="submit"><i class="fas fa-box text-primary me-2"></i> Tandai Dikirim/Selesai</button>
                                    </form>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="dropdown-item text-danger" type="submit"><i class="fas fa-times me-2"></i> Batalkan</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 opacity-25"></i><br>
                        Belum ada pesanan masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection