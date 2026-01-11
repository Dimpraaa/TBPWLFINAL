@extends('layouts.app')

@section('title', 'Admin - Ulasan Pelanggan')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <h2 class="fw-bold font-playfair mb-0"><i class="fas fa-star text-warning me-2"></i>Ulasan Pelanggan</h2>
        
        <form action="{{ route('admin.reviews.index') }}" method="GET" class="d-flex gap-2">
            {{-- Filter Menu --}}
            <select name="product_id" class="form-select rounded-pill shadow-sm border-0" onchange="this.form.submit()" style="min-width: 200px;">
                <option value="">Semua Menu</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>

            {{-- Filter Rating --}}
            <select name="rating" class="form-select rounded-pill shadow-sm border-0" onchange="this.form.submit()" style="min-width: 150px;">
                <option value="">Semua Bintang</option>
                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5)</option>
                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ (4)</option>
                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>⭐⭐⭐ (3)</option>
                <option value="2" {{ request('rating') == '2' ? 'selected' : '' }}>⭐⭐ (2)</option>
                <option value="1" {{ request('rating') == '1' ? 'selected' : '' }}>⭐ (1)</option>
            </select>
            
            @if(request('product_id') || request('rating'))
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-light rounded-circle shadow-sm" data-bs-toggle="tooltip" title="Reset Filter">
                    <i class="fas fa-undo text-secondary"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3">Pelanggan</th>
                            <th class="py-3">Menu</th>
                            <th class="py-3">Rating</th>
                            <th class="py-3" style="width: 40%;">Ulasan</th>
                            <th class="py-3 text-end pe-4">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white small fw-bold" style="width: 35px; height: 35px;">
                                            {{ substr($item->order->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $item->order->user->name }}</div>
                                            <small class="text-muted">Order #{{ $item->order_id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ asset($item->product->image) }}" class="rounded shadow-sm" width="40" height="40" style="object-fit: cover;">
                                        <span class="fw-semibold">{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-warning small">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= $item->rating)
                                                <i class="fas fa-star"></i>
                                            @else
                                                <i class="far fa-star text-muted opacity-25"></i>
                                            @endif
                                        @endfor
                                        <span class="fw-bold text-dark ms-1">({{ $item->rating }})</span>
                                    </div>
                                </td>
                                <td>
                                    @if($item->review)
                                        <p class="mb-0 text-muted small fst-italic">"{{ Str::limit($item->review, 100) }}"</p>
                                    @else
                                        <span class="text-muted opacity-50 small">- Tidak ada ulasan tertulis -</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4 text-muted small">
                                    {{ $item->updated_at->format('d M Y, H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-comment-slash fa-3x mb-3 opacity-25"></i>
                                    <p class="fw-bold mb-0">Belum ada ulasan masuk.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reviews->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
