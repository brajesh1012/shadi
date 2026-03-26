<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <title>Bairagi Vaishnav Samaj Matrimonial</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Your Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    <style>
        /* ── HERO ───────────────────────────── */
        .hero {
            height: 95vh;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .overlay {
            background: rgba(0,0,0,.50);
            position: absolute;
            width: 100%;
            height: 100%;
        }

        /* ── NAVBAR ─────────────────────────── */
        .main-navbar {
            background: #6B0000 !important;
            border-bottom: 3px solid #D4AF37;
            position: sticky;
            top: 0;
            z-index: 9999;
            padding: 0;
        }

        /* Top strip */
        .navbar-topstrip {
            background: #4a0000;
            border-bottom: 1px solid rgba(212,175,55,0.25);
            font-size: 0.78rem;
            color: rgba(255,255,255,0.7);
            padding: 5px 0;
        }
        .navbar-topstrip a {
            color: #D4AF37;
            text-decoration: none;
            margin-left: 1rem;
            font-size: 0.78rem;
        }
        .navbar-topstrip a:hover { color: #f0d060; }

        /* Brand */
        .navbar-brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            text-decoration: none;
        }
        .brand-logo-circle {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: linear-gradient(135deg, #D4AF37, #f0d060);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .brand-text-main {
            font-family: 'Playfair Display', serif;
            font-size: 1.2rem;
            color: #D4AF37;
            line-height: 1.2;
            display: block;
        }
        .brand-text-sub {
            font-size: 0.72rem;
            color: rgba(255,255,255,0.65);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            display: block;
        }

        /* Nav links */
        .main-navbar .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-family: 'Lato', sans-serif;
            font-size: 0.9rem;
            padding: 1.4rem 0.9rem !important;
            position: relative;
            transition: color 0.2s;
        }
        .main-navbar .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%; right: 50%;
            height: 3px;
            background: #D4AF37;
            border-radius: 2px 2px 0 0;
            transition: left 0.25s, right 0.25s;
        }
        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: #D4AF37 !important;
        }
        .main-navbar .nav-link:hover::after,
        .main-navbar .nav-link.active::after {
            left: 0.9rem;
            right: 0.9rem;
        }

        /* Dropdown */
        .main-navbar .dropdown-menu {
            background: #4a0000;
            border: 1px solid rgba(212,175,55,0.3);
            border-radius: 8px;
            margin-top: 0;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
        }
        .main-navbar .dropdown-item {
            color: rgba(255,255,255,0.8);
            font-size: 0.88rem;
            padding: 0.5rem 1.2rem;
            transition: background 0.15s;
        }
        .main-navbar .dropdown-item:hover {
            background: rgba(212,175,55,0.15);
            color: #D4AF37;
        }
        .main-navbar .dropdown-divider {
            border-color: rgba(212,175,55,0.2);
        }

        /* Language btn */
        .btn-lang {
            background: transparent;
            border: 1px solid rgba(212,175,55,0.5);
            color: rgba(255,255,255,0.8) !important;
            border-radius: 20px;
            padding: 0.3rem 0.9rem;
            font-size: 0.82rem;
            transition: all 0.2s;
        }
        .btn-lang:hover {
            border-color: #D4AF37;
            color: #D4AF37 !important;
        }

        /* Register button */
        .btn-navbar-register {
            background: #D4AF37;
            color: #6B0000 !important;
            border: none;
            border-radius: 20px;
            padding: 0.45rem 1.3rem;
            font-weight: 700;
            font-size: 0.88rem;
            font-family: 'Lato', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }
        .btn-navbar-register:hover {
            background: #f0d060;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(212,175,55,0.4);
        }

        /* Login button */
        .btn-navbar-login {
            border: 1.5px solid rgba(212,175,55,0.6);
            color: rgba(255,255,255,0.85) !important;
            border-radius: 20px;
            padding: 0.4rem 1.1rem;
            font-size: 0.88rem;
            font-family: 'Lato', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-block;
        }
        .btn-navbar-login:hover {
            border-color: #D4AF37;
            color: #D4AF37 !important;
        }

        /* Toggler */
        .main-navbar .navbar-toggler {
            border-color: rgba(212,175,55,0.5);
            padding: 6px 10px;
        }
        .main-navbar .navbar-toggler-icon {
            filter: invert(1);
        }

        /* ── FOOTER ─────────────────────────── */
        .main-footer {
            background: #1a0000;
            color: rgba(255,255,255,0.7);
            padding: 3rem 0 0;
            border-top: 3px solid #D4AF37;
            font-family: 'Lato', sans-serif;
        }
        .main-footer h5 {
            font-family: 'Playfair Display', serif;
            color: #D4AF37;
            margin-bottom: 1rem;
            font-size: 1.05rem;
        }
        .main-footer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.88rem;
            display: block;
            margin-bottom: 0.5rem;
            transition: color 0.2s;
        }
        .main-footer a:hover { color: #D4AF37; }
        .main-footer p { font-size: 0.88rem; line-height: 1.8; }
        .footer-bottom {
            background: #0d0000;
            border-top: 1px solid rgba(212,175,55,0.15);
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.4);
        }
        .footer-bottom span { color: #D4AF37; }
        .footer-social a {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: 34px; height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(212,175,55,0.35);
            color: rgba(255,255,255,0.65) !important;
            margin-right: 6px;
            margin-bottom: 0 !important;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .footer-social a:hover {
            background: rgba(212,175,55,0.15);
            border-color: #D4AF37;
            color: #D4AF37 !important;
        }
    </style>
</head>

<body>

    {{-- ══ TOP STRIP ══════════════════════════════════ --}}
    <div class="navbar-topstrip d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <span>🪔 Welcome to Bairagi Vaishnav Samaj Matrimonial Portal</span>
            <div>
                <a href="tel:+919876543210">📞 +91 98765 43210</a>
                <a href="mailto:info@bvmatrimonial.com">✉️ info@bvmatrimonial.com</a>
            </div>
        </div>
    </div>

    {{-- ══ MAIN NAVBAR ════════════════════════════════ --}}
    <nav class="navbar navbar-expand-lg main-navbar">
        <div class="container">

            {{-- Brand --}}
            <a class="navbar-brand-wrap" href="{{ route('home') }}">
                <div class="brand-logo-circle">🪔</div>
                <div>
                    <span class="brand-text-main">Bairagi Vaishnav Samaj</span>
                    <span class="brand-text-sub">Matrimonial Portal</span>
                </div>
            </a>

            {{-- Toggler --}}
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Menu --}}
            <div class="collapse navbar-collapse" id="mainMenu">
                <ul class="navbar-nav mx-auto align-items-lg-center">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">
                            {{ session('lang') == 'hi' ? 'होम' : 'Home' }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('search') ? 'active' : '' }}"
                           href="{{ route('search') }}">
                            {{ session('lang') == 'hi' ? 'प्रोफाइल खोजें' : 'Search Profiles' }}
                        </a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">
                            {{ session('lang') == 'hi' ? 'समाज' : 'Community' }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">🪔 Samaj News</a></li>
                            <li><a class="dropdown-item" href="#">💑 Success Stories</a></li>
                            <li><a class="dropdown-item" href="#">📸 Gallery</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">📅 Events</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            {{ session('lang') == 'hi' ? 'हमारे बारे में' : 'About Us' }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            {{ session('lang') == 'hi' ? 'संपर्क' : 'Contact' }}
                        </a>
                    </li>

                </ul>

                {{-- Right side --}}
                <ul class="navbar-nav align-items-lg-center gap-2">

                    {{-- Language Switcher --}}
                    <li class="nav-item dropdown">
                        <a class="btn-lang dropdown-toggle nav-link" data-bs-toggle="dropdown" href="#">
                            🌐 {{ session('lang') == 'hi' ? 'हिंदी' : 'EN' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('lang.switch', 'en') }}">🇮🇳 English</a></li>
                            <li><a class="dropdown-item" href="{{ route('lang.switch', 'hi') }}">🇮🇳 हिंदी</a></li>
                        </ul>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="btn-navbar-login dropdown-toggle" data-bs-toggle="dropdown" href="#">
                                👤 My Account
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">My Profile</a></li>
                                <li><a class="dropdown-item" href="#">Interests Received</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn-navbar-login" href="#">
                                Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn-navbar-register" href="#">
                                ❤ Register Free
                            </a>
                        </li>
                    @endauth

                </ul>
            </div>

        </div>
    </nav>

    {{-- ══ PAGE CONTENT ═══════════════════════════════ --}}
    @yield('content')

    {{-- ══ FOOTER ═════════════════════════════════════ --}}
    <footer class="main-footer">
        <div class="container">
            <div class="row">

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="brand-logo-circle" style="width:38px;height:38px;font-size:1.1rem;">🪔</div>
                        <h5 class="mb-0">Bairagi Vaishnav Samaj</h5>
                    </div>
                    <p>Trusted matrimonial platform for the Bairagi Vaishnav community. Helping families find the perfect life partner since 2010.</p>
                    <div class="footer-social mt-3">
                        <a href="#">f</a>
                        <a href="#">in</a>
                        <a href="#">tw</a>
                        <a href="#">yt</a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 col-6 mb-4">
                    <h5>Quick Links</h5>
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('search') }}">Browse Profiles</a>
                    <a href="#">Register Free</a>
                    <a href="#">Login</a>
                    <a href="#">About Us</a>
                </div>

                <div class="col-lg-2 col-md-3 col-6 mb-4">
                    <h5>Community</h5>
                    <a href="#">Samaj News</a>
                    <a href="#">Success Stories</a>
                    <a href="#">Events & Sammelan</a>
                    <a href="#">Media Gallery</a>
                    <a href="#">Mass Marriage</a>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <h5>Contact Us</h5>
                    <a href="tel:+919876543210">📞 +91 98765 43210</a>
                    <a href="mailto:info@bvmatrimonial.com">✉️ info@bvmatrimonial.com</a>
                    <a href="#">📍 Indore, Madhya Pradesh</a>
                    <div class="mt-3" style="font-size:0.82rem;color:rgba(255,255,255,0.45);">
                        Mon – Sat &nbsp;|&nbsp; 10:00 AM – 6:00 PM
                    </div>
                </div>

            </div>
        </div>

        <div class="footer-bottom">
            &copy; {{ date('Y') }} <span>Bairagi Vaishnav Samaj Matrimonial</span>.
            All Rights Reserved. &nbsp;|&nbsp;
            <a href="#" style="color:rgba(255,255,255,0.4);text-decoration:none;font-size:0.82rem;">Privacy Policy</a> &nbsp;|&nbsp;
            <a href="#" style="color:rgba(255,255,255,0.4);text-decoration:none;font-size:0.82rem;">Terms of Use</a>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>