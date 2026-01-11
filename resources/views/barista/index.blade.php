@extends('layouts.app')

@section('title', 'Dashboard Barista')

@section('content')
<div class="container-fluid px-4 pb-5">
    
    {{-- HEADER --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold mb-2 shadow-sm">
                <i class="fas fa-coffee me-1"></i> Barista Panel
            </span>
            <h2 class="fw-bold font-playfair text-dark mb-1">Dapur Produksi</h2>
            <p class="text-muted mb-0">Kelola pesanan masuk dengan cepat dan efisien.</p>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <div class="bg-white px-4 py-2 rounded-pill shadow-sm border d-flex align-items-center">
                <div class="spinner-grow spinner-grow-sm text-success me-2" role="status"></div>
                <div>
                   <small class="text-muted d-block" style="font-size: 0.7rem; line-height: 1;">Status</small>
                   <span class="fw-bold text-success small">Live Update</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ORDER COUNTER (Optional Summary) --}}
    <div class="row g-3 mb-4 d-none d-lg-flex">
        <div class="col-4">
            <div class="p-3 rounded-4 bg-white border border-warning border-opacity-25 shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-bold text-uppercase ls-1">Menunggu</small>
                    <h3 class="fw-bold text-dark mb-0">{{ $pendingOrders->count() }}</h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3">
                    <i class="fas fa-inbox fa-lg"></i>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="p-3 rounded-4 bg-white border border-primary border-opacity-25 shadow-sm d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-bold text-uppercase ls-1">Diproses</small>
                    <h3 class="fw-bold text-primary mb-0">{{ $processingOrders->count() }}</h3>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                    <i class="fas fa-blender fa-lg"></i>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="p-3 rounded-4 bg-white border border-success border-opacity-25 shadow-sm d-flex justify-content-between align-items-center">
                <div>
                     <small class="text-muted fw-bold text-uppercase ls-1">Siap</small>
                    <h3 class="fw-bold text-success mb-0">{{ $readyOrders->count() }}</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-circle p-3">
                     <i class="fas fa-check-circle fa-lg"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- KANBAN BOARD --}}
    <div class="row g-4 kanban-container">
        
        {{-- KOLOM 1: PENDING --}}
        <div class="col-lg-4 d-flex flex-column h-100" id="pending-section">
            <div class="kanban-header bg-warning bg-opacity-10 text-warning-emphasis p-3 rounded-top-4 border-bottom border-warning border-opacity-25 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-clock me-2"></i>Pesanan Masuk</span>
                <span class="badge bg-white text-dark shadow-sm">{{ $pendingOrders->count() }}</span>
            </div>
            
            <div class="kanban-body bg-light-subtle rounded-bottom-4 p-3 border border-top-0 flex-grow-1">
                @forelse($pendingOrders as $order)
                    <div class="card card-order border-0 shadow-sm rounded-4 mb-3 position-relative overflow-hidden">
                        <div class="card-status-indicator bg-warning"></div>
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-warning bg-opacity-10 text-warning-emphasis fw-bold border border-warning border-opacity-25 me-1">#{{ $order->id }}</span>
                                    <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.65rem;">{{ $order->payment_method }}</span>
                                </div>
                                <small class="text-muted fw-bold"><i class="far fa-clock me-1"></i> {{ $order->created_at->format('H:i') }}</small>
                            </div>
                            
                            <h6 class="fw-bold text-dark mb-1">{{ $order->user->name ?? 'Guest' }}</h6>
                            <div class="mb-2">
                                @if($order->order_type == 'delivery')
                                    <small class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-motorcycle me-1"></i> Delivery
                                    </small>
                                @elseif($order->table_number)
                                    <small class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-chair me-1"></i> Meja {{ $order->table_number }}
                                    </small>
                                @else
                                    <small class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-utensils me-1"></i> Dine In
                                    </small>
                                @endif
                            </div>
                             
                            <div class="order-items bg-light rounded-3 p-2 mb-3">
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($order->items->take(3) as $item)
                                        <li class="d-flex justify-content-between mb-1">
                                            <span class="text-muted text-truncate">{{ $item->product->name }}</span>
                                            <span class="fw-bold text-dark">x{{ $item->quantity }}</span>
                                        </li>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <li class="text-center text-muted fst-italic" style="font-size: 0.7rem;">+{{ $order->items->count() - 3 }} item lainnya</li>
                                    @endif
                                </ul>
                            </div>

                             <div class="vstack gap-2">
                                <form action="{{ route('barista.orders.update', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="processing">
                                    <button class="btn btn-warning w-100 btn-sm rounded-pill fw-bold shadow-sm py-2">
                                        Terima Pesanan
                                    </button>
                                </form>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button class="btn btn-light w-100 btn-sm rounded-pill border fw-bold text-muted"
                                            data-bs-toggle="modal" data-bs-target="#orderDetailModal"
                                            data-order="{{ $order }}" data-items="{{ $order->items->load('product') }}"
                                            data-date="{{ $order->created_at->format('d M Y, H:i') }}">
                                            Detail
                                        </button>
                                    </div>
                                    <div class="col-6">
                                         <form action="{{ route('barista.orders.update', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pesanan ini?');">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button class="btn btn-outline-danger w-100 btn-sm rounded-pill fw-bold">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada pesanan</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- KOLOM 2: PROCESSING --}}
        <div class="col-lg-4 d-flex flex-column h-100" id="processing-section">
             <div class="kanban-header bg-primary bg-opacity-10 text-primary-emphasis p-3 rounded-top-4 border-bottom border-primary border-opacity-25 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-fire-alt me-2"></i>Sedang Dibuat</span>
                <span class="badge bg-white text-primary shadow-sm">{{ $processingOrders->count() }}</span>
            </div>

             <div class="kanban-body bg-light-subtle rounded-bottom-4 p-3 border border-top-0 flex-grow-1">
                @forelse($processingOrders as $order)
                    <div class="card card-order border-0 shadow-sm rounded-4 mb-3 position-relative overflow-hidden">
                        <div class="card-status-indicator bg-primary"></div>
                        <div class="card-body p-3">
                             <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <span class="badge bg-primary bg-opacity-10 text-primary fw-bold border border-primary border-opacity-25 me-1">#{{ $order->id }}</span>
                                    <span class="badge bg-white border border-primary-subtle text-primary text-uppercase" style="font-size: 0.65rem;">{{ $order->payment_method }}</span>
                                </div>
                                <small class="text-primary fw-bold"><i class="fas fa-circle-notch fa-spin me-1"></i> Cooking</small>
                            </div>
                            
                            <h6 class="fw-bold text-dark mb-1">{{ $order->user->name ?? 'Guest' }}</h6>
                            <div class="mb-2">
                                @if($order->order_type == 'delivery')
                                    <small class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-motorcycle me-1"></i> Delivery
                                    </small>
                                @elseif($order->table_number)
                                    <small class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-chair me-1"></i> Meja {{ $order->table_number }}
                                    </small>
                                @else
                                    <small class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-utensils me-1"></i> Dine In
                                    </small>
                                @endif
                            </div>

                             <div class="order-items bg-primary bg-opacity-10 rounded-3 p-2 mb-3">
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($order->items as $item)
                                        <li class="d-flex justify-content-between mb-1">
                                            <span class="text-dark fw-medium text-truncate">{{ $item->product->name }}</span>
                                            <span class="fw-bold text-primary">x{{ $item->quantity }}</span>
                                        </li>
                                         @if($item->note)
                                            <li class="text-danger small fst-italic ms-2 ps-2 border-start border-danger lh-1 mb-1">{{ $item->note }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>

                             <div class="d-grid gap-2">
                                <form action="{{ route('barista.orders.update', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="ready">
                                    <button class="btn btn-primary w-100 btn-sm rounded-pill fw-bold shadow-sm">
                                        Selesai Masak
                                    </button>
                                </form>
                                 <button class="btn btn-light w-100 btn-sm rounded-pill border fw-bold text-muted"
                                    data-bs-toggle="modal" data-bs-target="#orderDetailModal"
                                    data-order="{{ $order }}" data-items="{{ $order->items->load('product') }}"
                                    data-date="{{ $order->created_at->format('d M Y, H:i') }}">
                                    Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fas fa-mug-hot"></i>
                        <p>Dapur santai...</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- KOLOM 3: READY --}}
        <div class="col-lg-4 d-flex flex-column h-100" id="ready-section">
             <div class="kanban-header bg-success bg-opacity-10 text-success-emphasis p-3 rounded-top-4 border-bottom border-success border-opacity-25 d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-bell me-2"></i>Siap Saji</span>
                <span class="badge bg-white text-success shadow-sm">{{ $readyOrders->count() }}</span>
            </div>

            <div class="kanban-body bg-light-subtle rounded-bottom-4 p-3 border border-top-0 flex-grow-1">
                @forelse($readyOrders as $order)
                    <div class="card card-order border-0 shadow-sm rounded-4 mb-3 position-relative overflow-hidden">
                        <div class="card-status-indicator bg-success"></div>
                        <div class="card-body p-3">
                             <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold border border-success border-opacity-25">#{{ $order->id }}</span>
                                <span class="badge bg-success text-white rounded-pill px-2 py-1" style="font-size: 0.6rem;">READY</span>
                            </div>
                            
                            <h6 class="fw-bold text-dark mb-1">{{ $order->user->name ?? 'Guest' }}</h6>
                            <div class="mb-2">
                                @if($order->order_type == 'delivery')
                                    <small class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-motorcycle me-1"></i> Delivery
                                    </small>
                                @elseif($order->table_number)
                                    <small class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-chair me-1"></i> Meja {{ $order->table_number }}
                                    </small>
                                @else
                                    <small class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2">
                                        <i class="fas fa-utensils me-1"></i> Dine In
                                    </small>
                                @endif
                            </div>

                            <div class="p-2 mb-3 border rounded-3 bg-light text-center">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Metode Bayar</small>
                                <span class="fw-bold text-dark text-uppercase">{{ $order->payment_method }}</span>
                            </div>

                             <div class="d-grid gap-2">
                                <form action="{{ route('barista.orders.update', $order) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="completed">
                                    <button class="btn btn-success w-100 btn-sm rounded-pill fw-bold shadow-sm">
                                        <i class="fas fa-check-double me-1"></i> Antar/Ambil
                                    </button>
                                </form>
                                 <button class="btn btn-light w-100 btn-sm rounded-pill border fw-bold text-muted"
                                    data-bs-toggle="modal" data-bs-target="#orderDetailModal"
                                    data-order="{{ $order }}" data-items="{{ $order->items->load('product') }}"
                                    data-date="{{ $order->created_at->format('d M Y, H:i') }}">
                                    Detail
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                     <div class="empty-state">
                        <i class="fas fa-utensils"></i>
                        <p>Semua tersajikan</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Meta Refresh --}}
<meta http-equiv="refresh" content="30">

{{-- MODAL --}}
<div class="modal fade" id="orderDetailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 p-4">
                <div>
                    <h5 class="modal-title fw-bold font-playfair mb-1">Detail Pesanan #<span id="modalOrderId"></span></h5>
                    <p class="mb-0 opacity-75 small" id="modalOrderDate"></p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                {{-- Customer Info --}}
                <div class="bg-white p-3 rounded-4 shadow-sm mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="bg-light rounded-circle p-2 me-2 text-center" style="width: 40px; height: 40px;">
                            <i class="fas fa-user text-muted"></i>
                        </div>
                        <div>
                             <h6 class="fw-bold text-dark mb-0" id="modalCustomerName"></h6>
                             <small class="text-muted">Pelanggan</small>
                        </div>
                    </div>
                </div>

                {{-- Order Items --}}
                <h6 class="fw-bold text-secondary text-uppercase small ls-1 mb-3">Menu Dipesan</h6>
                <div class="bg-white rounded-4 shadow-sm overflow-hidden mb-3">
                    <ul class="list-group list-group-flush" id="modalItemsList">
                        {{-- JS Injected --}}
                    </ul>
                </div>
                
                {{-- Summary --}}
                 <div class="bg-white p-3 rounded-4 shadow-sm">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Status</span>
                        <span class="fw-bold text-dark text-uppercase" id="modalOrderStatus"></span>
                    </div>
                     <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Pembayaran</span>
                        <span class="fw-bold text-dark text-uppercase" id="modalPaymentMethod"></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Tipe</span>
                        <span class="fw-bold text-dark text-uppercase" id="modalOrderType"></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Lokasi/Alamat</span>
                        <span class="fw-bold text-dark text-end" id="modalOrderLocation" style="max-width: 200px;"></span>
                    </div>
                     <div class="d-flex justify-content-between pt-2 border-top mt-2">
                        <span class="fw-bold text-dark">Total</span>
                        <span class="fw-bold text-primary-custom h5 mb-0" id="modalTotalPrice"></span>
                    </div>
                </div>
                 
                 {{-- Notes --}}
                <div id="modalOrderNoteContainer" class="d-none mt-3 alert alert-warning border-0 small">
                    <i class="fas fa-comment-alt me-1"></i> <strong class="me-1">Catatan:</strong> <span id="modalOrderNote"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const orderDetailModal = document.getElementById('orderDetailModal');
        orderDetailModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const order = JSON.parse(button.getAttribute('data-order'));
            const items = JSON.parse(button.getAttribute('data-items'));
            const date = button.getAttribute('data-date');

            // Set Data
            document.getElementById('modalOrderId').textContent = order.id;
            document.getElementById('modalOrderDate').textContent = date;
            document.getElementById('modalCustomerName').textContent = order.user ? order.user.name : 'Guest';
            document.getElementById('modalOrderStatus').textContent = order.status;
            document.getElementById('modalPaymentMethod').textContent = order.payment_method;
            
            // Order Type & Location
            let type = order.order_type === 'dine_in' ? 'Makan di Tempat' : 'Delivery';
            let location = order.order_type === 'dine_in' ? 'Meja ' + (order.table_number || '-') : (order.address || '-');
            
            document.getElementById('modalOrderType').textContent = type;
            document.getElementById('modalOrderLocation').textContent = location;

            document.getElementById('modalTotalPrice').textContent = 'Rp ' + parseInt(order.total_price).toLocaleString('id-ID');

            // Items List
            const list = document.getElementById('modalItemsList');
            list.innerHTML = '';
            items.forEach(item => {
                let note = item.note ? `<div class="text-danger small fst-italic mt-1"><i class="fas fa-pen me-1"></i> ${item.note}</div>` : '';
                const li = `
                    <li class="list-group-item border-0 border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="me-2">
                                <span class="fw-bold text-dark d-block text-capitalize">${item.product.name}</span>
                                ${note}
                            </div>
                            <div class="text-end" style="min-width: 80px;">
                                <span class="badge bg-light text-dark border me-1">x${item.quantity}</span>
                            </div>
                        </div>
                    </li>
                `;
                list.innerHTML += li;
            });

            // Note
             const noteContainer = document.getElementById('modalOrderNoteContainer');
            if (order.note) {
                document.getElementById('modalOrderNote').textContent = order.note;
                noteContainer.classList.remove('d-none');
            } else {
                noteContainer.classList.add('d-none');
            }
        });
    });
</script>

<style>
    .font-playfair { font-family: 'Playfair Display', serif; }
    .ls-1 { letter-spacing: 1px; }
    
    .card-order { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .card-order:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    
    .card-status-indicator {
        position: absolute;
        top: 0; left: 0; bottom: 0;
        width: 4px;
    }

    .kanban-body {
        min-height: 400px;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #adb5bd;
    }
    .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.5; }
    .empty-state p { font-weight: 500; font-size: 0.9rem; margin: 0; }
</style>
@endsection
