@extends('layouts.app')

@section('title', 'Menu Kami')

@section('content')

    {{-- HERO SECTION --}}
    <div class="position-relative mb-5" style="background: linear-gradient(135deg, #4B3621 0%, #6F4E37 100%); border-radius: 0 0 50px 50px; margin-top: -50px; padding-top: 100px; padding-bottom: 80px;">
        <div class="container text-center text-white position-relative z-index-1">
            <div class="d-flex justify-content-center align-items-center gap-2 mb-3 anim-fade-in-up">
                <span class="badge bg-white text-warning rounded-pill px-3 py-2 fw-bold shadow-sm">
                    🌟 Premium Coffee & Pastry
                </span>
                <button onclick="showOrderTypeModal()" class="btn bg-white text-dark border-0 rounded-pill px-4 py-2 fw-bold shadow-lg hover-scale cursor-pointer position-relative d-flex align-items-center gap-2" style="font-size: 1rem;">
                    @if(session('order_type') == 'delivery')
                        <i class="fas fa-motorcycle text-primary-custom fa-lg"></i> <span class="text-uppercase ls-1">Delivery</span>
                    @else
                         <i class="fas fa-utensils text-warning fa-lg"></i> <span class="text-uppercase ls-1">Dine In</span>
                    @endif
                     <i class="fas fa-chevron-down ms-2 small opacity-50"></i>
                </button>
            </div>
            <h1 class="fw-bold font-playfair display-4 mb-3 anim-fade-in-up delay-100">Temukan Cita Rasa Sejati</h1>
            <p class="text-white-50 lead mb-4 anim-fade-in-up delay-200" style="max-width: 600px; margin: 0 auto;">
                Nikmati setiap tegukan kopi terbaik yang diracik khusus oleh barista profesional kami.
            </p>
            
            {{-- SEARCH BAR FLOATING --}}
            <div class="row justify-content-center anim-fade-in-up delay-300">
                <div class="col-md-8 col-lg-6">
                    <form action="{{ route('menu') }}" method="GET" class="position-relative">
                        <div class="bg-white p-2 rounded-pill shadow-lg d-flex align-items-center">
                             <i class="fas fa-search text-muted ms-3 fa-lg"></i>
                            <input type="text" name="search"
                                class="form-control form-control-lg border-0 bg-transparent ps-3"
                                placeholder="Cari kopi favoritmu..." value="{{ request('search') }}" style="box-shadow: none;">
                            <button type="submit" class="btn btn-primary-custom rounded-pill px-4 py-2 fw-bold">
                                Cari
                            </button>
                        </div>
                        
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                    </form>
                </div>
            </div>
        </div>

        {{-- Decoration Circles --}}
        {{-- Decoration Circles --}}
        <div class="position-absolute top-0 start-0" style="opacity: 0.1;">
            <svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="100" fill="white" />
            </svg>
        </div>
        <div class="position-absolute bottom-0 end-0" style="transform: translate(30%, 30%); opacity: 0.1;">
             <svg width="300" height="300" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="100" fill="white" />
            </svg>
        </div>
    </div>

    <div class="container pb-5">
        {{-- FILTER BAR --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mb-5 sticky-top bg-white p-3 rounded-4 shadow-sm" style="top: 80px; z-index: 10;">
            <div class="d-flex gap-2 w-100 flex-wrap justify-content-center">
                 <a href="{{ route('menu', array_merge(request()->query(), ['category' => null])) }}"
                    class="filter-pill btn {{ !request('category') ? 'active' : '' }}">
                    <i class="fas fa-th-large me-2"></i>Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('menu', array_merge(request()->query(), ['category' => $cat])) }}"
                        class="filter-pill btn {{ request('category') == $cat ? 'active' : '' }}">
                        @if($cat == 'Minuman') <i class="fas fa-coffee me-2"></i>
                        @elseif($cat == 'Makanan') <i class="fas fa-hamburger me-2"></i>
                        @else <i class="fas fa-tag me-2"></i>
                        @endif
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <div class="dropdown flex-shrink-0">
                <button class="btn btn-light border rounded-pill dropdown-toggle px-4 py-2 fw-medium" type="button"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-sort-amount-down me-2 text-muted"></i>
                    @if(request('sort') == 'termurah') Harga Terendah
                    @elseif(request('sort') == 'termahal') Harga Tertinggi
                    @else Paling Baru
                    @endif
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 p-2">
                    <li><a class="dropdown-item rounded-3 mb-1 {{ request('sort') == 'terbaru' ? 'active' : '' }}"
                            href="{{ route('menu', array_merge(request()->query(), ['sort' => 'terbaru'])) }}">Paling Baru</a></li>
                    <li><a class="dropdown-item rounded-3 mb-1 {{ request('sort') == 'termurah' ? 'active' : '' }}"
                            href="{{ route('menu', array_merge(request()->query(), ['sort' => 'termurah'])) }}">Harga Terendah</a></li>
                    <li><a class="dropdown-item rounded-3 {{ request('sort') == 'termahal' ? 'active' : '' }}"
                            href="{{ route('menu', array_merge(request()->query(), ['sort' => 'termahal'])) }}">Harga Tertinggi</a></li>
                </ul>
            </div>
        </div>

        {{-- PRODUCT GRID --}}
        <div class="row g-3 g-md-4">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card card-product h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative group">
                         {{-- Category Badge --}}
                         <span class="badge bg-white text-dark shadow-sm position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 z-2 fw-bold" style="font-size: 0.7rem;">
                             {{ $product->category }}
                        </span>

                        <div class="position-relative overflow-hidden mb-2">
                            <div class="ratio ratio-1x1 bg-light">
                                <img src="{{ asset($product->image) }}" class="card-img-top object-fit-cover transition-transform" alt="{{ $product->name }}">
                            </div>
                            
                            {{-- Overlay on Hover --}}
                            <div class="card-overlay d-flex align-items-center justify-content-center opacity-0 transition-opacity">
                                <button onclick="quickAdd({{ $product->id }})" class="btn btn-light rounded-circle shadow p-3 text-primary-custom fw-bold">
                                    <i class="fas fa-plus fa-lg"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold text-dark mb-0 text-truncate-2 flex-grow-1" style="min-height: 40px;">{{ $product->name }}</h6>
                            </div>
                            
                            <p class="text-muted small mb-3 text-truncate-2 flex-grow-1" style="font-size: 0.8rem; min-height: 38px;">
                                {{ Str::limit($product->description, 60) }}
                            </p>

                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-end mb-3">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Harga</small>
                                        <h5 class="fw-bold text-primary-custom mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
                                    </div>
                                    <div class="rating text-warning small">
                                        <i class="fas fa-star"></i> 4.8
                                    </div>
                                </div>

                                {{-- FORM ADD TO CART --}}
                                 <form onsubmit="addToCart(event, {{ $product->id }})">
                                    @csrf
                                    <div class="d-flex gap-2">
                                        <div class="input-group input-group-sm rounded-pill border bg-light" style="width: 90px;">
                                            <button type="button" class="btn btn-link text-decoration-none text-dark p-0 ps-2" onclick="decrement({{ $product->id }})">-</button>
                                            <input type="number" name="quantity" id="qty-{{ $product->id }}" value="1" min="1"
                                                class="form-control form-control-sm border-0 bg-transparent text-center p-0 fw-bold" readonly>
                                            <button type="button" class="btn btn-link text-decoration-none text-dark p-0 pe-2" onclick="increment({{ $product->id }})">+</button>
                                        </div>
                                        <button type="submit" class="btn btn-primary-custom rounded-pill w-100 fw-bold shadow-sm btn-add-{{ $product->id }} py-1 small">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="mb-4 text-muted opacity-25">
                        <i class="fas fa-mug-hot fa-6x"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Menu Tidak Ditemukan</h3>
                    <p class="text-muted">Sepertinya kami belum punya menu itu. Coba cari yang lain ya!</p>
                    <a href="{{ route('menu') }}" class="btn btn-outline-primary-custom rounded-pill px-5 py-2 mt-3 fw-bold">Lihat Semua Menu</a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Import SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- MODAL ORDER TYPE --}}
    <div class="modal fade" id="orderTypeModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-5 border-0 shadow-lg overflow-hidden position-relative" style="background-color: #fcfbf8;">
                <div class="modal-body p-5 text-center position-relative z-index-1">
                    <div class="mb-4">
                        <div class="bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center rounded-circle mb-3 border border-warning border-opacity-25" style="width: 80px; height: 80px;">
                            <i class="fas fa-mug-hot fa-3x"></i>
                        </div>
                        <h3 class="fw-bold font-playfair mb-2 text-dark display-6">Mau Pesan Apa Hari Ini?</h3>
                        <p class="text-muted small text-uppercase ls-1">Pilih metode pesananmu</p>
                    </div>

                    <div class="row g-3 justify-content-center">
                        {{-- Dine In Choice --}}
                        <div class="col-6">
                            <button onclick="setOrderType('dine_in')" class="btn btn-outline-light w-100 h-100 p-4 rounded-4 shadow-sm border border-2 position-relative overflow-hidden bg-white text-dark group-hover-border hover-scale transition-all">
                                <div class="mb-3 position-relative">
                                    <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center mb-2 transition-colors nav-icon-bg" style="width: 80px; height: 80px;">
                                        <i class="fas fa-utensils fa-2x text-muted transition-colors nav-icon"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-1">Dine In</h5>
                                <small class="text-muted d-block small">Makan di Cafe</small>
                            </button>
                        </div>

                        {{-- Delivery Choice --}}
                        <div class="col-6">
                            <button onclick="setOrderType('delivery')" class="btn btn-outline-light w-100 h-100 p-4 rounded-4 shadow-sm border border-2 position-relative overflow-hidden bg-white text-dark group-hover-border hover-scale transition-all">
                                <div class="mb-3 position-relative">
                                     <div class="bg-light rounded-circle mx-auto d-flex align-items-center justify-content-center mb-2 transition-colors nav-icon-bg" style="width: 80px; height: 80px;">
                                        <i class="fas fa-motorcycle fa-2x text-muted transition-colors nav-icon"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-1">Delivery</h5>
                                <small class="text-muted d-block small">Diantar Kurir</small>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Check Session Order Type
        document.addEventListener('DOMContentLoaded', function() {
            @if(!session('order_type'))
                showOrderTypeModal();
            @endif
        });

        function showOrderTypeModal() {
            var myModal = new bootstrap.Modal(document.getElementById('orderTypeModal'));
            myModal.show();
        }

        function setOrderType(type) {
            // Show Loading?
            // Optional: Add simple loading state
            
            fetch("{{ route('order.type') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({ type: type })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload(); // Reload to update UI
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // Fungsi Tambah Jumlah (+)
        function increment(id) {
            let input = document.getElementById('qty-' + id);
            input.value = parseInt(input.value) + 1;
        }
        // ... (rest of cart functions) ...

        // Fungsi Kurang Jumlah (-)
        function decrement(id) {
            let input = document.getElementById('qty-' + id);
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }

        // Add to Cart
        function addToCart(event, id) {
            event.preventDefault();

            let quantity = document.getElementById('qty-' + id).value;
            let button = document.querySelector('.btn-add-' + id);
            let originalContent = button.innerHTML;

            // Loading State
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            button.disabled = true;

            fetch("{{ url('/cart/add') }}/" + id, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(response => response.json())
            .then(data => {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                Toast.fire({
                    icon: 'success',
                    title: data.message
                });

                let cartBadge = document.getElementById('cart-badge');
                if (cartBadge) {
                    cartBadge.innerText = data.cartCount;
                    cartBadge.classList.remove('d-none');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Oops...', 'Gagal menambahkan ke keranjang', 'error');
            })
            .finally(() => {
                button.innerHTML = originalContent;
                button.disabled = false;
                document.getElementById('qty-' + id).value = 1;
            });
        }
        
        // Quick Add (Logic shortcut kalo user klik ikon plus di gambar)
        function quickAdd(id) {
            // Simulasi submit form
             document.querySelector('.btn-add-' + id).click();
        }
    </script>

    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        
        /* Hero Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .anim-fade-in-up { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }

        /* Filter Pills */
        .filter-pill {
            border: 1px solid #eee;
            background: white;
            color: #555;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            white-space: nowrap;
            transition: all 0.3s ease;
        }
        .filter-pill:hover, .filter-pill.active {
            background-color: var(--coffee-dark);
            color: white;
            border-color: var(--coffee-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* Product Card */
        .card-product {
            transition: all 0.3s ease;
        }
        .card-product:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.08) !important;
        }
        .card-product .card-img-top {
            transition: transform 0.5s ease;
        }
        .card-product:hover .card-img-top {
            transform: scale(1.05);
        }
        
        /* Overlay */
        .card-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.1);
            z-index: 1;
            pointer-events: none; /* Biar klik tembus ke gambar atau dikasih button sendiri */
        }
        /* Aktifkan overlay button */
        .card-product:hover .card-overlay {
            opacity: 1 !important;
             pointer-events: auto;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .btn-outline-primary-custom {
            border: 2px solid var(--coffee-primary);
            color: var(--coffee-primary);
        }
        .btn-outline-primary-custom:hover {
            background: var(--coffee-primary);
            color: white;
        }

        /* Order Type Button Hover */
        button:hover .nav-icon-bg {
            background-color: var(--coffee-primary) !important;
            color: white !important;
        }
        button:hover .nav-icon {
            color: white !important;
        }
        .group-hover-border:hover {
            border-color: var(--coffee-primary) !important; 
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(75, 54, 33, 0.15) !important;
        }
        .transition-colors { transition: all 0.3s ease; }
        .transition-all { transition: all 0.3s ease; }

        @media (max-width: 576px) {
            .display-4 { font-size: 2rem; }
            .lead { font-size: 0.9rem; }
            .badge { font-size: 0.7rem !important; }
            .card-body { padding: 0.75rem !important; }
        }
    </style>
@endsection