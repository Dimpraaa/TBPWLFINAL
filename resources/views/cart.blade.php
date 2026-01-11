@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="container py-4">
        <h2 class="fw-bold font-playfair mb-4"><i class="fas fa-shopping-cart me-2 text-primary-custom"></i> Keranjang Saya
        </h2>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('cart') && count(session('cart')) > 0)
            <div class="row g-4">

                {{-- KOLOM KIRI --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold">Daftar Menu ({{ count(session('cart')) }} item)</h6>
                        </div>
                        <div class="card-body p-0">
                            @php $total = 0; @endphp
                            @foreach(session('cart') as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp

                                <div class="p-3 border-bottom cart-item" data-id="{{ $id }}">
                                    <div class="row">
                                        {{-- Gambar & Nama --}}
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <div class="d-flex">
                                                <img src="{{ asset($details['image']) }}" alt="{{ $details['name'] }}"
                                                    class="rounded-3 object-fit-cover me-3 cart-item-img" width="80" height="80">
                                                <div class="w-100">
                                                    <h6 class="fw-bold text-dark mb-1 cart-item-title">{{ $details['name'] }}</h6>
                                                    <p class="text-muted small mb-2 cart-item-price">Rp
                                                        {{ number_format($details['price'], 0, ',', '.') }}
                                                    </p>

                                                    {{-- INPUT CATATAN BARU --}}
                                                    <div class="form-floating">
                                                        <input type="text"
                                                            class="form-control form-control-sm border-0 bg-light note-input"
                                                            id="note-{{ $id }}" placeholder="Tulis catatan..."
                                                            value="{{ $details['note'] ?? '' }}" style="font-size: 0.85rem;">
                                                        <label for="note-{{ $id }}" class="text-muted"
                                                            style="font-size: 0.85rem;">Catatan (Opsional)</label>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        {{-- Quantity & Subtotal --}}
                                        <div class="col-md-6 d-flex flex-column justify-content-between">
                                            <div class="d-flex justify-content-end align-items-center gap-3">
                                                {{-- Quantity --}}
                                                <div class="input-group input-group-sm rounded-pill border" style="width: 110px;">
                                                    <button class="btn btn-light px-2 update-cart" data-action="decrease">-</button>
                                                    <input type="number" value="{{ $details['quantity'] }}"
                                                        class="form-control text-center border-0 bg-white fw-bold quantity-input"
                                                        readonly>
                                                    <button class="btn btn-light px-2 update-cart" data-action="increase">+</button>
                                                </div>

                                                {{-- Subtotal --}}
                                                <span class="fw-bold text-dark subtotal-text">
                                                    Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                                </span>
                                            </div>

                                            {{-- Tombol Hapus --}}
                                            <div class="text-end mt-2">
                                                <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="id" value="{{ $id }}">
                                                    <button type="submit"
                                                        class="btn btn-link text-danger text-decoration-none p-0 small"
                                                        onclick="return confirm('Hapus menu ini?')">
                                                        <i class="fas fa-trash-alt me-1"></i> Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN (Ringkasan) --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 position-sticky" style="top: 90px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Ringkasan Belanja</h5>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Total Harga</span>
                                <span class="fw-bold grand-total">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-3">
                                <span class="text-muted">Diskon</span>
                                <span class="text-success">Rp 0</span>
                            </div>

                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="fw-bold">Total Tagihan</h5>
                                <h5 class="fw-bold text-primary-custom grand-total">Rp {{ number_format($total, 0, ',', '.') }}
                                </h5>
                            </div>

                            <a href="{{ route('checkout.page') }}"
                                class="btn btn-primary-custom w-100 py-3 rounded-pill fw-bold shadow-sm mb-2">
                                Checkout Sekarang
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-4">
                    <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" alt="Empty Cart" width="150"
                        class="opacity-75">
                </div>
                <h3 class="fw-bold text-dark">Keranjangmu masih kosong nih</h3>
                <p class="text-muted mb-4">Sepertinya kamu belum memesan kopi atau snack apapun.</p>
                <a href="{{ route('menu') }}" class="btn btn-primary-custom px-5 py-3 rounded-pill fw-bold shadow hover-up">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {

            // 1. Update Quantity
            $(".update-cart").click(function (e) {
                e.preventDefault();
                let row = $(this).closest(".cart-item");
                let id = row.data("id");
                let input = row.find(".quantity-input");
                let currentQty = parseInt(input.val());
                let action = $(this).data("action");
                let newQty = currentQty;

                if (action === "increase") newQty++;
                else if (action === "decrease" && currentQty > 1) newQty--;
                else return;

                input.val(newQty); // Update UI
                updateServer(id, newQty, null);
            });

            // 2. Update Note (Otomatis simpan saat selesai mengetik/blur)
            $(".note-input").on("change", function () {
                let row = $(this).closest(".cart-item");
                let id = row.data("id");
                let note = $(this).val();

                // Kirim note ke server
                updateServer(id, null, note);
            });

            // Fungsi AJAX Global
            function updateServer(id, quantity, note) {
                let data = {
                    _token: '{{ csrf_token() }}',
                    id: id
                };

                if (quantity !== null) data.quantity = quantity;
                if (note !== null) data.note = note;

                $.ajax({
                    url: '{{ route('cart.update') }}',
                    method: "patch",
                    data: data,
                    success: function (response) {
                        let row = $(".cart-item[data-id='" + id + "']");
                        row.find(".subtotal-text").text("Rp " + response.subtotal);
                        $(".grand-total").text("Rp " + response.grandTotal);
                    }
                });
            }
        });
    </script>

    <style>
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        .hover-up:hover {
            transform: translateY(-3px);
            transition: 0.3s;
        }

        @media (max-width: 576px) {
            .cart-item-img { width: 60px !important; height: 60px !important; }
            .cart-item-title { font-size: 0.9rem; }
            .cart-item-price { font-size: 0.8rem; }
        }
    </style>
@endsection