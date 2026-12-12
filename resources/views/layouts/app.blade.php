<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="cuci.in — Sistem Informasi Manajemen Laundry Modern">
    <title>@yield('title', 'cuci.in — Manajemen Laundry Modern')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0062FF;
            --primary-hover: #004ecc;
            --primary-light: #EFF6FF;
            --primary-ice: #F0F7FF;
            --bg-canvas: #F8FAFC;
            --card-border: #E2E8F0;
            --text-dark: #0A192F;
            --text-muted: #64748B;
            --font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-canvas);
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styling */
        .navbar-cuci {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--card-border);
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }

        .brand-logo-box {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #0062FF 0%, #0047BA 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(0, 98, 255, 0.25);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .navbar-brand:hover .brand-logo-box {
            transform: scale(1.05) rotate(-3deg);
            box-shadow: 0 6px 16px rgba(0, 98, 255, 0.35);
        }

        .brand-title {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #0A192F;
        }

        .brand-title .dot-accent {
            color: var(--primary-blue);
        }

        .nav-link {
            font-weight: 500;
            font-size: 0.925rem;
            color: #475569;
            padding: 0.5rem 0.85rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-blue) !important;
            background-color: var(--primary-light);
        }

        /* Buttons & Forms */
        .btn {
            font-weight: 600;
            border-radius: 8px;
            padding: 0.55rem 1.15rem;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            box-shadow: 0 2px 8px rgba(0, 98, 255, 0.2);
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(0, 98, 255, 0.3);
        }

        .btn-primary:active {
            transform: scale(0.98);
        }

        .btn-outline-primary {
            color: var(--primary-blue);
            border-color: #BFDBFE;
            background-color: transparent;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-light);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--card-border);
            padding: 0.6rem 0.85rem;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 98, 255, 0.15);
        }

        /* Cards & Lift Animations */
        .card {
            border-radius: 12px;
            border: 1px solid var(--card-border);
            background-color: #FFFFFF;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-lift:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -4px rgba(0, 98, 255, 0.1), 0 4px 10px -2px rgba(0, 0, 0, 0.04);
            border-color: #BFDBFE;
        }

        /* Pulse Animations for Status Badges */
        @keyframes pulseHalo {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 98, 255, 0.5);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(0, 98, 255, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 98, 255, 0);
            }
        }

        .pulse-indicator {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: var(--primary-blue);
            animation: pulseHalo 1.8s infinite;
            margin-right: 5px;
            vertical-align: middle;
        }

        /* Badges */
        .badge-cuci {
            font-weight: 600;
            padding: 0.4em 0.75em;
            border-radius: 9999px;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-status-diterima {
            background-color: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .badge-status-cuci {
            background-color: #EFF6FF;
            color: #0284C7;
            border: 1px solid #BAE6FD;
        }

        .badge-status-kering {
            background-color: #FFFBEB;
            color: #B45309;
            border: 1px solid #FDE68A;
        }

        .badge-status-siap {
            background-color: #ECFDF5;
            color: #047857;
            border: 1px solid #A7F3D0;
        }

        .badge-status-selesai {
            background-color: #F3F4F6;
            color: #6B7280;
            border: 1px solid #E5E7EB;
        }

        /* Stepper Progres Pelanggan */
        .stepper-container {
            position: relative;
            padding: 1.5rem 0;
        }

        .step-item {
            position: relative;
            display: flex;
            align-items: flex-start;
            padding-bottom: 2rem;
        }

        .step-item:last-child {
            padding-bottom: 0;
        }

        .step-line {
            position: absolute;
            left: 17px;
            top: 36px;
            bottom: 0;
            width: 2px;
            background-color: #E2E8F0;
        }

        .step-item.is-completed .step-line {
            background-color: #0062FF;
        }

        .step-icon-bubble {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 700;
            z-index: 2;
            flex-shrink: 0;
            margin-right: 1.25rem;
            background-color: #FFFFFF;
            border: 2px solid #CBD5E1;
            color: #94A3B8;
            transition: all 0.3s ease;
        }

        .step-item.is-completed .step-icon-bubble {
            background-color: #0062FF;
            border-color: #0062FF;
            color: #FFFFFF;
        }

        .step-item.is-active .step-icon-bubble {
            background-color: #EFF6FF;
            border-color: #0062FF;
            color: #0062FF;
            animation: pulseHalo 1.8s infinite;
        }

        footer {
            margin-top: auto;
            background: #FFFFFF;
            border-top: 1px solid var(--card-border);
            padding: 1.5rem 0;
            color: var(--text-muted);
            font-size: 0.875rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-cuci">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                <div class="brand-logo-box">
                    <svg width="22" height="22" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 4C16 4 7 14 7 19.5C7 24.47 11.03 28.5 16 28.5C20.97 28.5 25 24.47 25 19.5C25 14 16 4 16 4Z" fill="white" fill-opacity="0.3"/>
                        <path d="M16 8C16 8 10 15 10 19C10 22.31 12.69 25 16 25C19.31 25 22 22.31 22 19C22 15 16 8 16 8Z" fill="white"/>
                        <circle cx="16" cy="19" r="3" fill="#0062FF"/>
                    </svg>
                </div>
                <span class="brand-title">cuci<span class="dot-accent">.in</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('status.*', 'admin.status.*', 'petugas.status.*') ? 'active' : '' }}" href="{{ \App\Support\RoleRoute::url('status.check') }}">
                            <i class="bi bi-search me-1"></i> Cek Status
                        </a>
                    </li>
                    @auth
                        @if (auth()->user()->isPetugas())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('petugas.transactions.create', 'transactions.create') ? 'active' : '' }} fw-semibold text-primary" href="{{ route('petugas.transactions.create') }}">
                                    <i class="bi bi-calculator me-1"></i> Kasir Baru
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('petugas.transactions.index', 'petugas.transactions.show', 'transactions.index', 'transactions.show') ? 'active' : '' }}" href="{{ route('petugas.transactions.index') }}">
                                    <i class="bi bi-clock-history me-1"></i> Antrean Cucian
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('petugas.customers.*', 'customers.*') ? 'active' : '' }}" href="{{ route('petugas.customers.index') }}">
                                    <i class="bi bi-people me-1"></i> Pelanggan
                                </a>
                            </li>
                        @endif

                        @if (auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                    <i class="bi bi-bar-chart me-1"></i> Laporan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.transactions.*', 'transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">
                                    <i class="bi bi-receipt me-1"></i> Riwayat Transaksi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                                    <i class="bi bi-tag me-1"></i> Layanan & Tarif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.customers.*', 'customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                                    <i class="bi bi-people me-1"></i> Pelanggan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    <i class="bi bi-shield-lock me-1"></i> Pengguna
                                </a>
                            </li>
                        @endif
                        @if (auth()->user()->isPelanggan())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('portal.*') ? 'active' : '' }}" href="{{ route('portal.index') }}">
                                    <i class="bi bi-bag-check me-1"></i> Pesanan Saya
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav mb-2 mb-lg-0 align-items-lg-center gap-2">
                    @auth
                        <li class="nav-item me-lg-2">
                            <span class="badge bg-light text-dark border px-3 py-2 fw-medium">
                                <i class="bi bi-person-circle text-primary me-1"></i> {{ auth()->user()->name }} · <span class="text-primary">{{ auth()->user()->role->label() }}</span>
                            </span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <input type="hidden" name="guard" value="{{ auth()->user()->role->value }}">
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm px-3" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5 text-success"></i>
                <div class="flex-grow-1">{{ session('status') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm" role="alert">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
                    <strong>Mohon periksa kembali input berikut:</strong>
                </div>
                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold text-dark">cuci<span class="text-primary">.in</span></span>
                <span>— Platform Manajemen Laundry Modern, Bersih & Cepat.</span>
            </div>
            <div>
                &copy; {{ date('Y') }} cuci.in. Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
