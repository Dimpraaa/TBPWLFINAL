@extends('layouts.app')

@section('title', 'Best Coffee in Town')

@section('content')

    {{-- 1. HERO SECTION (CAROUSEL) --}}
    <section class="mb-5 container mt-4">
        <div id="heroCarousel" class="carousel slide rounded-4 overflow-hidden shadow-lg" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="5000">
                    <div class="position-relative hero-carousel-item">
                        <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=1471&auto=format&fit=crop"
                            class="d-block w-100 h-100 object-fit-cover" alt="Coffee 1">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.4);"></div>
                        <div class="carousel-caption d-block text-start"
                            style="bottom: 20%; left: 10%; right: 10%;">
                            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">BEST SELLER</span>
                            <h1 class="display-3 fw-bold font-playfair mb-3">Nikmati Aroma Kopi <br> Asli Nusantara</h1>
                            <p class="lead mb-4">Disangrai dengan sempurna untuk menemani setiap cerita Anda.</p>
                            <a href="{{ route('menu') }}"
                                class="btn btn-primary-custom rounded-pill px-5 py-3 fw-bold">Pesan Sekarang</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <div class="position-relative hero-carousel-item">
                        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=1374&auto=format&fit=crop"
                            class="d-block w-100 h-100 object-fit-cover" alt="Coffee 2">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.4);"></div>
                        <div class="carousel-caption d-block text-center" style="bottom: 25%;">
                            <h1 class="display-3 fw-bold font-playfair mb-3">Suasana Nyaman & <br> Rasa Tak Terlupakan</h1>
                            <p class="lead mb-4">Tempat terbaik untuk bekerja, bersantai, atau sekadar menikmati waktu.</p>
                            <a href="{{ route('menu') }}" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold">Lihat
                                Menu</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item" data-bs-interval="5000">
                    <div class="position-relative hero-carousel-item">
                        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1470&auto=format&fit=crop"
                            class="d-block w-100 h-100 object-fit-cover" alt="Coffee 3">
                        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.4);"></div>
                        <div class="carousel-caption d-block text-end" style="bottom: 20%; right: 10%;">
                            <h1 class="display-3 fw-bold font-playfair mb-3">Freshly Brewed <br> Every Morning</h1>
                            <p class="lead mb-4">Kami menjamin kesegaran dalam setiap tegukan.</p>
                            <a href="{{ route('register') }}"
                                class="btn btn-primary-custom rounded-pill px-5 py-3 fw-bold">Gabung Member</a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
    </section>

    {{-- 2. FEATURES SECTION (UX) --}}
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100 hover-up transition">
                        <div class="mb-3 text-warning"><i class="fas fa-coffee fa-3x"></i></div>
                        <h4 class="fw-bold mb-2">Biji Kopi Premium</h4>
                        <p class="text-muted small">Kami hanya menggunakan biji kopi pilihan (Arabica & Robusta) dari petani
                            lokal terbaik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100 hover-up transition">
                        <div class="mb-3 text-warning"><i class="fas fa-shipping-fast fa-3x"></i></div>
                        <h4 class="fw-bold mb-2">Pengiriman Cepat</h4>
                        <p class="text-muted small">Pesanan Anda akan dikirim secepat kilat dengan kemasan yang aman dan
                            higienis.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 rounded-4 h-100 hover-up transition">
                        <div class="mb-3 text-warning"><i class="fas fa-heart fa-3x"></i></div>
                        <h4 class="fw-bold mb-2">Dibuat dengan Cinta</h4>
                        <p class="text-muted small">Setiap cangkir diseduh oleh barista berpengalaman untuk rasa yang
                            konsisten.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PROMO BANNER --}}
    <section class="my-5 py-5 position-relative overflow-hidden shadow container rounded-4"
        style="background-color: #4B3621;">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25"
            style="background-image: url('https://www.transparenttextures.com/patterns/coffee.png');"></div>
        <div class="container position-relative z-1 text-center text-white">
            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill">LIMITED OFFER</span>
            <h2 class="display-5 fw-bold font-playfair mb-3">Diskon 20% Untuk Member Baru!</h2>
            <p class="lead mb-4 text-white-50">Daftar sekarang dan dapatkan promo spesial untuk pembelian pertamamu.</p>
            @guest
                <a href="{{ route('register') }}" class="btn btn-light text-dark rounded-pill px-5 py-3 fw-bold shadow">Daftar
                    Sekarang</a>
            @else
                <a href="{{ route('menu') }}" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold">Pesan Sekarang</a>
            @endguest
        </div>
    </section>

    <style>
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .object-fit-cover {
            object-fit: cover;
        }

        .hover-up:hover {
            transform: translateY(-10px);
        }

        .transition {
            transition: all 0.3s ease;
        }

        /* Hero Responsive Styles */
        .hero-carousel-item {
            height: 500px;
        }

        @media (max-width: 768px) {
            .hero-carousel-item {
                height: 100vh;
                max-height: 600px;
                min-height: 500px; 
            }
            
            .carousel-caption {
                bottom: 15% !important;
                left: 5% !important;
                right: 5% !important;
                padding-bottom: 0;
                background: rgba(0,0,0,0.5); /* Add background for readability on mobile */
                padding: 20px;
                border-radius: 15px;
            }
            
            .display-3 {
                font-size: 2rem; /* Scale down heading */
            }
            
            .lead {
                font-size: 0.95rem;
                margin-bottom: 1rem !important;
            }
            
            .btn {
                padding: 10px 25px !important;
                font-size: 0.9rem;
            }
        }
    </style>

    {{-- FOOTER KHUSUS UNTUK HALAMAN HOME --}}
    <footer class="footer-custom">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="footer-heading"><i class="fas fa-mug-hot me-2"></i>KopiQ</h4>
                    <p class="text-secondary small lh-lg">
                        Menghadirkan cita rasa kopi terbaik nusantara langsung ke cangkir Anda.
                        Dibuat dengan sepenuh hati oleh barista profesional untuk menemani setiap momen berharga Anda.
                    </p>
                    <div class="mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2 offset-lg-1">
                    <h5 class="text-white mb-3" style="font-size: 1.1rem;">Navigasi</h5>
                    <a href="{{ url('/') }}" class="footer-link">Beranda</a>
                    <a href="{{ route('menu') }}" class="footer-link">Menu Kami</a>
                    <a href="#" class="footer-link">Tentang Kami</a>
                    <a href="#" class="footer-link">Karir</a>
                </div>

                <div class="col-6 col-lg-2">
                    <h5 class="text-white mb-3" style="font-size: 1.1rem;">Bantuan</h5>
                    <a href="#" class="footer-link">Cara Pesan</a>
                    <a href="#" class="footer-link">FAQ</a>
                    <a href="#" class="footer-link">Kebijakan Privasi</a>
                    <a href="#" class="footer-link">Hubungi Kami</a>
                </div>

                <div class="col-lg-3">
                    <h5 class="text-white mb-3" style="font-size: 1.1rem;">Jam Operasional</h5>
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2 d-flex justify-content-between"><span>Senin - Jumat</span> <span>08:00 -
                                22:00</span></li>
                        <li class="mb-2 d-flex justify-content-between"><span>Sabtu - Minggu</span> <span>09:00 -
                                23:00</span></li>
                    </ul>
                    <div class="mt-3">
                        <span class="d-block text-white mb-1"><i class="fas fa-map-marker-alt me-2 text-warning"></i>
                            Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>

            <hr class="border-secondary my-4 opacity-25">

            <div class="text-center text-secondary small">
                &copy; {{ date('Y') }} KopiQ. All rights reserved. Design with ❤️.
            </div>
        </div>
    </footer>
@endsection