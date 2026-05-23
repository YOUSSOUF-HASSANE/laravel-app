<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CHAD PRID') — Luxe Streetwear</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --gold: #FFD700;
            --gold-dark: #B8960C;
            --black: #0a0a0a;
            --dark: #111111;
            --dark2: #1a1a1a;
            --dark3: #222222;
            --white: #ffffff;
            --gray: #888888;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--black);
            color: var(--white);
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        .navbar-chad {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            padding: 0.8rem 2rem;
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 215, 0, 0.15);
            transition: all 0.3s ease;
        }

        .navbar-chad.scrolled {
            background: rgba(10, 10, 10, 0.98);
            border-bottom-color: rgba(255, 215, 0, 0.3);
        }

        .navbar-brand-chad {
            font-size: 1.6rem;
            font-weight: 900;
            letter-spacing: 4px;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--gold), #fff, var(--gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-decoration: none;
        }

        .nav-link-chad {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0.5rem 1rem !important;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link-chad::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link-chad:hover,
        .nav-link-chad.active {
            color: var(--gold) !important;
        }

        .nav-link-chad:hover::after,
        .nav-link-chad.active::after {
            width: 80%;
        }

        .navbar-toggler-chad {
            border: 1px solid rgba(255,215,0,0.4);
            padding: 0.3rem 0.6rem;
        }

        .navbar-toggler-chad .navbar-toggler-icon {
            filter: invert(1);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            padding-top: 80px;
            min-height: calc(100vh - 80px);
        }

        /* ===== ALERTS ===== */
        .alert-chad {
            border: none;
            border-radius: 0;
            border-left: 4px solid var(--gold);
            background: rgba(255, 215, 0, 0.08);
            color: var(--white);
            font-size: 0.9rem;
        }

        .alert-chad-danger {
            border-left-color: #ff4444;
            background: rgba(255, 68, 68, 0.08);
        }

        /* ===== BUTTONS ===== */
        .btn-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: var(--black);
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-gold::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.4s ease;
        }

        .btn-gold:hover::before { left: 100%; }
        .btn-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
            color: var(--black);
        }

        .btn-outline-gold {
            background: transparent;
            color: var(--gold);
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: 1px solid var(--gold);
            padding: 0.6rem 1.5rem;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .btn-outline-gold:hover {
            background: var(--gold);
            color: var(--black);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
        }

        .btn-outline-danger-chad {
            background: transparent;
            color: #ff4444;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: 1px solid #ff4444;
            padding: 0.5rem 1rem;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .btn-outline-danger-chad:hover {
            background: #ff4444;
            color: white;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: linear-gradient(135deg, var(--dark2) 0%, var(--dark3) 100%);
            border-bottom: 1px solid rgba(255,215,0,0.15);
            padding: 2.5rem 0;
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .page-header h1 span {
            color: var(--gold);
        }

        /* ===== CARDS ===== */
        .card-chad {
            background: var(--dark2);
            border: 1px solid rgba(255,215,0,0.1);
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .card-chad:hover {
            border-color: rgba(255,215,0,0.3);
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }

        /* ===== FORMS ===== */
        .form-control-chad,
        .form-select-chad {
            background: var(--dark3);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--white);
            border-radius: 2px;
            padding: 0.75rem 1rem;
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-control-chad:focus,
        .form-select-chad:focus {
            background: var(--dark3);
            border-color: var(--gold);
            color: var(--white);
            box-shadow: 0 0 0 3px rgba(255,215,0,0.1);
            outline: none;
        }

        .form-control-chad::placeholder { color: var(--gray); }

        .form-label-chad {
            color: rgba(255,255,255,0.7);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 0.5rem;
        }

        .form-select-chad option {
            background: var(--dark3);
            color: var(--white);
        }

        /* ===== TABLE ===== */
        .table-chad {
            color: var(--white);
        }

        .table-chad thead th {
            background: var(--dark3);
            color: var(--gold);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            border-color: rgba(255,215,0,0.15);
            padding: 1rem;
        }

        .table-chad tbody td {
            border-color: rgba(255,255,255,0.05);
            padding: 1rem;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .table-chad tbody tr {
            transition: all 0.3s ease;
        }

        .table-chad tbody tr:hover {
            background: rgba(255,215,0,0.04);
            transform: perspective(500px) translateZ(5px);
        }

        /* ===== BADGES ===== */
        .badge-gold {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: var(--black);
            font-weight: 700;
            font-size: 0.7rem;
            letter-spacing: 1px;
            padding: 0.4rem 0.8rem;
            border-radius: 2px;
        }

        /* ===== FOOTER ===== */
        .footer-chad {
            background: var(--dark2);
            border-top: 1px solid rgba(255,215,0,0.15);
            padding: 2rem 0;
            margin-top: 4rem;
        }

        .footer-brand {
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: 4px;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--gold), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .footer-contact {
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
        }

        .footer-contact a {
            color: var(--gold);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-contact a:hover { color: white; }

        .footer-divider {
            color: rgba(255,215,0,0.3);
            margin: 0 0.5rem;
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--black); }
        ::-webkit-scrollbar-thumb { background: var(--gold-dark); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gold); }

        /* ===== GOLD SEPARATOR ===== */
        .gold-line {
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            border: none;
            margin: 2rem 0;
        }

        @media (max-width: 768px) {
            .navbar-chad { padding: 0.8rem 1rem; }
            .page-header h1 { font-size: 1.4rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar-chad d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="navbar-brand-chad d-flex align-items-center gap-2">
            @if(file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="CHAD PRID" style="height:40px;width:auto;object-fit:contain;filter:brightness(1.1)">
            @else
                CHAD PRID
            @endif
        </a>

        <button class="navbar-toggler-chad d-md-none btn btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-5"></i>
        </button>

        <div class="collapse navbar-collapse d-md-flex justify-content-end" id="navMenu">
            <div class="d-flex flex-column flex-md-row gap-1 mt-3 mt-md-0">
                <a href="{{ route('home') }}" class="nav-link-chad {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi bi-house me-1"></i>Accueil
                </a>
                <a href="{{ route('dashboard') }}" class="nav-link-chad {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid me-1"></i>Dashboard
                </a>
                <a href="{{ route('products.index') }}" class="nav-link-chad {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="bi bi-bag me-1"></i>Produits
                </a>
                <a href="{{ route('clients.index') }}" class="nav-link-chad {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-1"></i>Clients
                </a>
                <a href="{{ route('invoices.index') }}" class="nav-link-chad {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt me-1"></i>Factures
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN -->
    <main class="main-content">
        @if(session('success'))
            <div class="container-fluid px-4 pt-3">
                <div class="alert alert-chad alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2" style="color:var(--gold)"></i>{{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container-fluid px-4 pt-3">
                <div class="alert alert-chad alert-chad-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2" style="color:#ff4444"></i>{{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer-chad">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <div class="footer-brand">CHAD PRID</div>
                    <div class="footer-contact mt-1">Luxe Streetwear</div>
                </div>
                <div class="col-md-8 text-center text-md-end">
                    <div class="footer-contact">
                        <i class="bi bi-whatsapp me-1" style="color:var(--gold)"></i>
                        <a href="https://wa.me/212655258389" target="_blank" rel="noopener">0655258389</a>
                        <span class="footer-divider">|</span>
                        <i class="bi bi-tiktok me-1" style="color:var(--gold)"></i>
                        <a href="https://vt.tiktok.com/ZSHEyvx36/" target="_blank" rel="noopener">chad prid</a>
                        <span class="footer-divider">|</span>
                        <i class="bi bi-instagram me-1" style="color:var(--gold)"></i>
                        <a href="https://www.instagram.com/chad_prid" target="_blank" rel="noopener">chad prid</a>
                        <span class="footer-divider">|</span>
                        <i class="bi bi-envelope me-1" style="color:var(--gold)"></i>
                        <a href="mailto:chadprid@gmail.com">chadprid@gmail.com</a>
                    </div>
                </div>
            </div>
            <hr class="gold-line">
            <div class="text-center footer-contact" style="font-size:0.75rem">
                © {{ date('Y') }} CHAD PRID — Tous droits réservés
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar-chad');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
