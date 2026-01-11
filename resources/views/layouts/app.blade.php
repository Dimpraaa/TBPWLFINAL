<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KopiQ - @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --coffee-primary: #6F4E37;
            --coffee-dark: #4B3621;
            --coffee-light: #D2B48C;
            --coffee-accent: #C19A6B;
            --bg-color: #F9F7F2;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: #2C2C2C;
            display: flex;
            flex-direction: column;
            padding-top: 76px;
        }

        .main-content {
            flex: 1 0 auto;
        }

        /* Navbar Styles */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.03);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--coffee-dark) !important;
            letter-spacing: 0.5px;
        }

        .nav-link {
            color: #555 !important;
            font-weight: 500;
            font-size: 0.9rem;
            margin: 0 12px;
            position: relative;
            transition: color 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--coffee-primary) !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background-color: var(--coffee-primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 80%;
        }

        .cart-badge {
            background-color: var(--coffee-primary);
            font-size: 0.65rem;
            padding: 0.3em 0.5em;
            transform: translate(-5px, -8px);
        }

        .user-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 12px 4px 4px;
            border-radius: 50px;
            border: 1px solid #e0e0e0;
            background: white;
            transition: all 0.3s;
            cursor: pointer;
        }

        .user-toggle:hover {
            border-color: var(--coffee-light);
            background: #fffbf7;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: var(--coffee-dark);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .dropdown-menu-custom {
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 8px;
            margin-top: 15px !important;
        }

        .btn-auth-login {
            color: var(--coffee-dark);
            font-weight: 600;
            margin-right: 10px;
        }

        .btn-auth-register {
            background-color: var(--coffee-primary);
            color: white !important;
            border-radius: 50px;
            padding: 8px 25px;
            font-size: 0.9rem;
            border: 2px solid var(--coffee-primary);
            transition: transform 0.2s;
        }

        .btn-auth-register:hover {
            background-color: var(--coffee-dark);
            border-color: var(--coffee-dark);
            transform: translateY(-2px);
        }

        .bg-primary-custom {
            background-color: var(--coffee-primary) !important;
        }

        .btn-primary-custom {
            background-color: var(--coffee-primary);
            border: 2px solid var(--coffee-primary);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: var(--coffee-dark);
            border-color: var(--coffee-dark);
            color: white;
        }

        .btn-outline-custom {
            border: 2px solid var(--coffee-primary);
            color: var(--coffee-primary);
        }

        .btn-outline-custom:hover {
            background-color: var(--coffee-primary);
            color: white;
        }

        .card-product {
            border: none;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-product:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(75, 54, 33, 0.1);
        }

        .price-tag {
            color: var(--coffee-primary);
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.25rem;
        }

        /* Footer Styles */
        .footer-custom {
            background-color: #2b2b2b;
            color: #d2b48c;
            padding-top: 60px;
            padding-bottom: 30px;
            margin-top: auto;
            flex-shrink: 0;
        }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            color: #fff;
            margin-bottom: 20px;
        }

        .footer-link {
            color: #aaa;
            text-decoration: none;
            margin-bottom: 10px;
            display: block;
            transition: 0.3s;
        }

        .footer-link:hover {
            color: var(--coffee-light);
            padding-left: 5px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: white;
            margin-right: 10px;
            transition: 0.3s;
        }

        .social-icon:hover {
            background: var(--coffee-primary);
            transform: translateY(-3px);
        }
            /* Bottom Navigation Styles */
            /* Premium Fixed Bottom Navigation */
            .bottom-nav {
                position: fixed;
                bottom: 0;
                left: 0;
                width: 100%;
                background: rgba(255, 255, 255, 0.9); /* High opacity glass */
                backdrop-filter: blur(20px); /* Heavy blur */
                -webkit-backdrop-filter: blur(20px);
                box-shadow: 0 -4px 20px rgba(0,0,0,0.05); /* Soft upward shadow */
                border-top: 1px solid rgba(255,255,255,0.5);
                display: flex;
                justify-content: space-around;
                align-items: center;
                padding: 12px 0 15px 0; /* Extra padding at bottom for iOS home bar */
                z-index: 1030;
                display: none; /* Hidden by default */
            }
            
            .bottom-nav-item {
                text-align: center;
                color: #A0A0A0; /* Softer inactive color */
                text-decoration: none;
                font-size: 0.7rem;
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                position: relative;
                transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Bouncy transition */
            }
            
            .bottom-nav-item i {
                font-size: 1.3rem;
                margin-bottom: 2px;
                transition: transform 0.3s ease;
            }
            
            .bottom-nav-item span {
                font-weight: 500;
                letter-spacing: 0.3px;
                opacity: 0.8;
                transform: scale(0.9);
                transition: all 0.3s ease;
            }
            
            /* Active State Styles */
            .bottom-nav-item.active {
                color: var(--coffee-dark);
                transform: translateY(-5px);
            }

            .bottom-nav-item.active i {
                color: var(--coffee-primary);
                transform: scale(1.1);
                filter: drop-shadow(0 4px 6px rgba(111, 78, 55, 0.2)); /* Glow effect */
            }
            
            .bottom-nav-item.active span {
                opacity: 1;
                transform: scale(1);
                font-weight: 700;
                color: var(--coffee-dark);
            }

            /* Active Dot Indicator - Adjusted for Fixed Bar */
            .bottom-nav-item.active::after {
                content: '';
                position: absolute;
                top: -12px; /* Move to top edge */
                width: 20px;
                height: 3px;
                background-color: var(--coffee-primary);
                border-radius: 0 0 4px 4px;
                box-shadow: 0 2px 5px rgba(111, 78, 55, 0.3);
            }

            .bottom-nav-cart-badge {
                position: absolute;
                top: 2px;
                right: calc(50% - 18px); /* Center relative to icon */
                background: #FF4D4D; /* Brighter red */
                color: white;
                border-radius: 50%;
                padding: 1px 5px;
                font-size: 0.6rem;
                font-weight: 700;
                box-shadow: 0 2px 5px rgba(255, 77, 77, 0.3);
                border: 2px solid white;
            }

        /* Mobile Responsive Adjustments */
        @media (max-width: 991.98px) {
            /* GENERAL RESETS */
            .navbar-brand {
                font-size: 1.3rem;
            }
            .navbar-custom {
                padding: 8px 0;
            }
            body {
                padding-top: 66px;
            }

            /* --- APP MODE (Standard Pages) --- */
            body:not(.landing-page) {
                padding-bottom: 80px !important; /* Adjusted for fixed nav */
            }
            
            body:not(.landing-page) .bottom-nav {
                display: flex;
            }

            body:not(.landing-page) .navbar-collapse {
                display: none !important;
            }
            
            body:not(.landing-page) .navbar-toggler {
                display: none;
            }

            body:not(.landing-page) .navbar-nav.gap-3 {
                display: none !important;
            }

            body:not(.landing-page) .navbar-brand {
                 margin: 0 auto;
            }

            /* --- LANDING PAGE MODE --- */
            body.landing-page .navbar-toggler {
                display: none !important;
            }

            body.landing-page .navbar-collapse {
                display: none !important;
            }

            body.landing-page .navbar-nav.gap-3 {
                display: flex !important;
                margin-left: auto;
            }
            /* End Landing Page Mode */

            body {
                padding-top: 66px; /* Slightly smaller top padding on mobile */
            }

            .navbar-brand {
                font-size: 1.3rem;
            }
            
            .navbar-custom {
                padding: 8px 0;
            }

            .navbar-collapse {
                background: white;
                padding: 1rem;
                border-radius: 1rem;
                margin-top: 1rem;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                max-height: 80vh;
                overflow-y: auto;
            }

            .nav-link {
                margin: 5px 0;
                padding: 10px 0;
                border-bottom: 1px solid rgba(0,0,0,0.05);
            }

            .nav-link:last-child {
                border-bottom: none;
            }

            .nav-link::after {
                display: none; /* Disable underline animation on mobile */
            }
            
            .user-toggle {
                margin-top: 10px;
                width: 100%;
                justify-content: space-between;
                border: 1px solid #eee;
                padding: 8px 15px;
            }
            
            .dropdown-menu-custom {
                box-shadow: none;
                border: 1px solid #eee;
                margin-top: 5px !important;
                width: 100%;
            }

            /* Adjust Footer for Mobile */
            .footer-custom {
                padding-top: 40px;
                text-align: center;
            }
            
            .footer-heading {
                margin-top: 20px;
            }
            
            .col-lg-2, .col-lg-3 {
                margin-bottom: 30px;
            }
            
            .social-icon {
                margin: 0 5px;
            }
        }
    </style>
</head>

<body class="{{ Request::is('/') ? 'landing-page' : '' }}">

    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="@auth
                    @if(Auth::user()->isAdmin())
                        {{ route('admin.dashboard') }}
                    @elseif(Auth::user()->isBarista())
                        {{ route('barista.dashboard') }}
                    @else
                         {{ route('menu') }}
                    @endif
                @else
                    {{ url('/') }}
                @endauth">
                <i class="fas fa-mug-hot me-2 text-warning"></i> KopiQ
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="fas fa-bars fs-4" style="color: var(--coffee-dark);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                {{-- Menu Navigasi Tengah --}}
                @if (!Request::is('/') && !Request::routeIs('login') && !Request::routeIs('register'))
                    <ul class="navbar-nav mx-auto align-items-center">
                        {{-- LOGIKA NAVIGATION YANG DIPERBARUI --}}

                        @auth
                            {{-- MENU ADMIN --}}
                            @if(Auth::user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">Kelola Menu</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Laporan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Kelola User</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">Ulasan</a>
                                </li>
                            
                            {{-- MENU BARISTA --}}
                            @elseif(Auth::user()->isBarista())
                                <li class="nav-item">
                                    <a class="nav-link {{ Request::routeIs('barista.dashboard') ? 'active' : '' }}" href="{{ route('barista.dashboard') }}">Dashboard Pesanan</a>
                                </li>

                            {{-- MENU CUSTOMER --}}
                            @else
                                <li class="nav-item"><a class="nav-link {{ Request::routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menu Resto</a></li>
                                <li class="nav-item"><a class="nav-link {{ Request::routeIs('orders.index') ? 'active' : '' }}" href="{{ route('orders.index') }}">Riwayat Order</a></li>
                            @endif

                        @else
                            {{-- MENU GUEST --}}
                            <li class="nav-item"><a class="nav-link {{ Request::routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}">Menu Resto</a></li>
                        @endauth
                    </ul>
                @endif

                {{-- Menu Kanan (User/Cart/Auth) --}}
                @if(!Request::routeIs('login') && !Request::routeIs('register') && !Request::routeIs('password.*'))
                <ul
                    class="navbar-nav align-items-center gap-3 mt-3 mt-lg-0 {{ (Request::is('/') || Request::routeIs('login') || Request::routeIs('register')) ? 'ms-auto' : '' }}">
                    @auth
                        @if(!Request::routeIs('login') && !Request::routeIs('register') && !Auth::user()->isAdmin() && !Auth::user()->isBarista())
                            <li class="nav-item position-relative me-2">
                                <a class="nav-link p-0 fs-5 text-dark" href="{{ route('cart.show') }}">
                                    <i class="fas fa-shopping-bag"></i>

                                    <span id="cart-badge"
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill cart-badge border border-light {{ (session('cart') && count(session('cart')) > 0) ? '' : 'd-none' }}">
                                        {{ session('cart') ? count(session('cart')) : 0 }}
                                    </span>
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link p-0 text-decoration-none" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="user-toggle">
                                    <div class="user-avatar overflow-hidden">
                                        @if(Auth::user()->avatar)
                                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar" class="w-100 h-100 object-fit-cover">
                                        @else
                                            {{ substr(Auth::user()->name, 0, 1) }}
                                        @endif
                                    </div>
                                    <span
                                        class="d-none d-lg-block text-dark small fw-semibold me-1">{{ explode(' ', Auth::user()->name)[0] }}</span>
                                    <i class="fas fa-chevron-down text-muted" style="font-size: 0.7rem;"></i>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">
                                <li class="px-3 py-2 text-center border-bottom mb-2 bg-light rounded-top">
                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Signed in as</small>
                                    <strong class="text-truncate d-block text-dark">{{ Auth::user()->email }}</strong>
                                </li>
                                @if(auth()->user()->role === 'admin')
                                    <li><a class="dropdown-item fw-bold text-primary" href="/admin/dashboard"><i
                                                class="fas fa-chart-pie me-2"></i> Admin Panel</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                @endif
                                @if(auth()->user()->role === 'barista')
                                    <li><a class="dropdown-item fw-bold text-primary" href="/barista/dashboard"><i
                                                class="fas fa-coffee me-2"></i> Barista Panel</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                @endif
                                @if(!auth()->user()->isAdmin() && !auth()->user()->isBarista())
                                    <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i
                                                class="fas fa-receipt me-2 text-secondary"></i> Pesanan Saya</a></li>
                                @endif
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i
                                            class="fas fa-user-circle me-2 text-primary"></i> Profil Saya</a></li>
                                <li><a class="dropdown-item text-danger fw-semibold" href="{{ route('logout') }}"><i
                                            class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link btn-auth-login" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item"><a class="nav-link btn-auth-register shadow-sm"
                                href="{{ route('register') }}">Daftar Member</a></li>
                    @endauth
                </ul>
                @endif
            </div>
        </div>
    </nav>

    <div class="main-content">
        @if(Request::is('/'))
            @yield('content')
        @else
            <div class="container py-5">
                @yield('content')
            </div>
        @endif
    </div>

    {{-- BOTTOM NAVIGATION BAR --}}
    @if(!Request::is('/') && !Request::routeIs('login') && !Request::routeIs('register') && !Request::routeIs('password.*'))
    <nav class="bottom-nav">
        @if(Auth::user()->role === 'barista')
            {{-- NAVIGATION KHUSUS BARISTA --}}
            <a href="{{ route('barista.dashboard') }}#pending-section" class="bottom-nav-item {{ Request::fullUrl() == route('barista.dashboard') . '#pending-section' ? 'active' : '' }}">
                <i class="fas fa-inbox"></i>
                <span>Masuk</span>
            </a>
            <a href="{{ route('barista.dashboard') }}#processing-section" class="bottom-nav-item {{ Request::fullUrl() == route('barista.dashboard') . '#processing-section' ? 'active' : '' }}">
                 <i class="fas fa-fire-alt"></i>
                <span>Proses</span>
            </a>
            <a href="{{ route('barista.dashboard') }}#ready-section" class="bottom-nav-item {{ Request::fullUrl() == route('barista.dashboard') . '#ready-section' ? 'active' : '' }}">
                <i class="fas fa-check-circle"></i>
                <span>Siap</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="bottom-nav-item {{ Request::routeIs('profile.edit') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        @else
            {{-- NAVIGATION UNTUK CUSTOMER --}}
            <a href="{{ route('menu') }}" class="bottom-nav-item {{ Request::routeIs('menu') ? 'active' : '' }}">
                <i class="fas fa-utensils"></i>
                <span>Menu</span>
            </a>
            <a href="{{ route('orders.index') }}" class="bottom-nav-item {{ Request::routeIs('orders.index') || Request::routeIs('orders.show') ? 'active' : '' }}">
                 <i class="fas fa-history"></i>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('cart.show') }}" class="bottom-nav-item {{ Request::routeIs('cart.show') ? 'active' : '' }} position-relative">
                <i class="fas fa-shopping-bag"></i>
                <span>Cart</span>
                <span id="cart-badge"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white {{ (session('cart') && count(session('cart')) > 0) ? '' : 'd-none' }}"
                    style="font-size: 0.6rem; top: 5px !important; left: 65% !important;">
                    {{ session('cart') ? count(session('cart')) : 0 }}
                </span>
            </a>
            <a href="{{ route('profile.edit') }}" class="bottom-nav-item {{ Request::routeIs('profile.edit') ? 'active' : '' }}">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        @endif
    </nav>
    @endif


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>