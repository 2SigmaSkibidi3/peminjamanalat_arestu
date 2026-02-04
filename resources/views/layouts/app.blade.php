<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Peminjaman Alat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        html, body {
            height: 100%;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #FFFBF7;
            color: #1a1a1a;
        }

        /* Navbar Styling */
        .navbar-app {
            background: #1a1a1a;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(139, 111, 71, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid #8B6F47;
        }
        .navbar-brand-app {
            font-weight: 900;
            font-size: 1.35rem;
            color: #F5E6D3 !important;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .nav-menu a {
            color: rgba(245, 230, 211, 0.85);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            padding: 0.5rem 0;
            border-bottom: 2px solid transparent;
            position: relative;
        }
        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #8B6F47;
            transition: width 0.3s ease;
        }
        .nav-menu a:hover::after,
        .nav-menu a.active::after {
            width: 100%;
        }
        .nav-menu a:hover,
        .nav-menu a.active {
            color: #F5E6D3;
        }
        .nav-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-dropdown {
            position: relative;
        }
        .user-dropdown-toggle {
            background: #8B6F47;
            color: #F5E6D3;
            border: none;
            padding: 8px 15px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(139, 111, 71, 0.3);
        }
        .user-dropdown-toggle:hover {
            background: #7a5f3f;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 111, 71, 0.4);
        }
        .dropdown-menu-app {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            border: 1px solid #E8D4B8;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            min-width: 200px;
            margin-top: 0.5rem;
            z-index: 1001;
            backdrop-filter: blur(10px);
        }
        .user-dropdown.active .dropdown-menu-app {
            display: block;
        }
        .dropdown-menu-app a,
        .dropdown-menu-app button {
            display: block;
            width: 100%;
            text-align: left;
            padding: 12px 20px;
            color: #1a1a1a;
            text-decoration: none;
            border: none;
            background: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        .dropdown-menu-app a:hover,
        .dropdown-menu-app button:hover {
            background: #F5E6D3;
            color: #8B6F47;
            padding-left: 25px;
        }
        .dropdown-divider-app {
            height: 1px;
            background: #E8D4B8;
            margin: 0.5rem 0;
        }

        /* Mobile Navbar */
        .navbar-toggler-app {
            background: #8B6F47;
            border: none;
            color: #F5E6D3;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            display: none;
            font-size: 1.3rem;
            box-shadow: 0 2px 8px rgba(139, 111, 71, 0.3);
        }
        .navbar-toggler-app:hover {
            background: #7a5f3f;
            transform: scale(1.05);
        }
        .navbar-menu-mobile {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #1a1a1a;
            padding: 1rem 0;
            border-top: 1px solid rgba(139, 111, 71, 0.2);
        }
        .navbar-menu-mobile.active {
            display: block;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .navbar-menu-mobile a {
            display: block;
            color: rgba(245, 230, 211, 0.85);
            text-decoration: none;
            padding: 12px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }
        .navbar-menu-mobile a:hover,
        .navbar-menu-mobile a.active {
            background: rgba(139, 111, 71, 0.15);
            border-left-color: #8B6F47;
            color: #F5E6D3;
            padding-left: 25px;
        }

        @media (max-width: 768px) {
            .navbar-toggler-app {
                display: block;
            }
            .nav-menu {
                display: none;
            }
        }

        /* Main Content */
        .main-content {
            padding: 2rem;
            min-height: calc(100vh - 60px);
        }
        .page-header {
            margin-bottom: 2rem;
        }
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 900;
            color: #1a1a1a;
            margin-bottom: 0.5rem;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #8B6F47;
            background: white;
            overflow: hidden;
        }
        .card:hover {
            box-shadow: 0 12px 30px rgba(139, 111, 71, 0.15);
            transform: translateY(-4px);
        }
        .card-header {
            background: white;
            color: #1a1a1a;
            border: none;
            border-radius: 14px 14px 0 0;
            border-bottom: 2px solid #F5E6D3;
            padding: 1.25rem;
        }
        .card-header h5 {
            color: #1a1a1a;
            font-weight: 700;
            margin: 0;
        }

        /* Button Styling */
        .btn-primary {
            background: #8B6F47;
            border: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
            transition: left 0.3s ease;
            z-index: -1;
        }
        .btn-primary:hover {
            background: #7a5f3f;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 111, 71, 0.25);
            color: white;
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
        }
        .btn-danger {
            background: #c2956d;
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-danger:hover {
            background: #b07e5f;
            transform: translateY(-2px);
            color: white;
        }
        .btn-outline-primary {
            color: #8B6F47;
            border: 2px solid #8B6F47;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: #8B6F47;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 111, 71, 0.2);
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 12px;
            font-weight: 500;
            border-left: 4px solid;
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
            border-left-color: #22c55e;
        }
        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            border-left-color: #ef4444;
        }
        .alert-warning {
            background: #fffbeb;
            color: #92400e;
            border-left-color: #f59e0b;
        }
        .alert-info {
            background: #f0f9ff;
            color: #0c4a6e;
            border-left-color: #0ea5e9;
        }
            font-weight: 500;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }
            .page-header h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar-app">
        <div class="container-fluid">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <!-- Logo & Brand -->
                <a href="/" class="navbar-brand-app">
                    <i class="fas fa-cube"></i> PinjamAlat
                </a>

                <!-- Desktop Menu -->
                <ul class="nav-menu" style="flex: 1; justify-content: center;">
                    @if(auth()->user()->role === 'admin')
                        <li><a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) active @endif">Dashboard</a></li>
                        <li><a href="{{ route('kategoris.index') }}" class="@if(request()->routeIs('kategoris.*')) active @endif">Kategori</a></li>
                        <li><a href="{{ route('alats.index') }}" class="@if(request()->routeIs('alats.*')) active @endif">Alat</a></li>
                        <li><a href="{{ route('peminjamans.index') }}" class="@if(request()->routeIs('peminjamans.*')) active @endif">Peminjaman</a></li>
                        <li><a href="{{ route('pengembalians.index') }}" class="@if(request()->routeIs('pengembalians.*')) active @endif">Pengembalian</a></li>
                        <li><a href="{{ route('admin.users.index') }}" class="@if(request()->routeIs('admin.users.*')) active @endif">User</a></li>
                        <li><a href="{{ route('admin.log-aktivitas.index') }}" class="@if(request()->routeIs('admin.log-aktivitas.*')) active @endif">Log</a></li>
                    @elseif(auth()->user()->role === 'petugas')
                        <li><a href="{{ route('petugas.dashboard') }}" class="@if(request()->routeIs('petugas.dashboard')) active @endif">Dashboard</a></li>
                        <li><a href="{{ route('peminjamans.index') }}" class="@if(request()->routeIs('peminjamans.*')) active @endif">Persetujuan</a></li>
                        <li><a href="{{ route('pengembalians.index') }}" class="@if(request()->routeIs('pengembalians.*')) active @endif">Pengembalian</a></li>
                        <li><a href="{{ route('petugas.laporan') }}" class="@if(request()->routeIs('petugas.laporan')) active @endif">Laporan</a></li>
                    @else
                        <li><a href="{{ route('peminjam.dashboard') }}" class="@if(request()->routeIs('peminjam.dashboard')) active @endif">Dashboard</a></li>
                        <li><a href="{{ route('peminjam.list-alat') }}" class="@if(request()->routeIs('peminjam.list-alat')) active @endif">Lihat Alat</a></li>
                        <li><a href="{{ route('peminjamans.create') }}" class="@if(request()->routeIs('peminjamans.create')) active @endif">Ajukan</a></li>
                        <li><a href="{{ route('peminjam.daftar-pengembalian') }}" class="@if(request()->routeIs('peminjam.daftar-pengembalian')) active @endif">Pengembalian</a></li>
                    @endif
                </ul>

                <!-- User Menu & Mobile Toggle -->
                <div class="nav-user">
                    <div class="user-dropdown" id="userDropdown">
                        <button class="user-dropdown-toggle" onclick="toggleUserDropdown()">
                            <i class="fas fa-user me-2"></i>{{ auth()->user()->nama }}
                        </button>
                        <div class="dropdown-menu-app">
                            <a href="{{ route('profile.show') }}">
                                <i class="fas fa-user-circle me-2"></i>Profil
                            </a>
                            <div class="dropdown-divider-app"></div>
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" style="color: #c2956d;">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    <button class="navbar-toggler-app" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div class="navbar-menu-mobile" id="mobileMenu">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) active @endif">Dashboard</a>
                    <a href="{{ route('kategoris.index') }}" class="@if(request()->routeIs('kategoris.*')) active @endif">Kategori</a>
                    <a href="{{ route('alats.index') }}" class="@if(request()->routeIs('alats.*')) active @endif">Alat</a>
                    <a href="{{ route('peminjamans.index') }}" class="@if(request()->routeIs('peminjamans.*')) active @endif">Peminjaman</a>
                    <a href="{{ route('pengembalians.index') }}" class="@if(request()->routeIs('pengembalians.*')) active @endif">Pengembalian</a>
                    <a href="{{ route('admin.users.index') }}" class="@if(request()->routeIs('admin.users.*')) active @endif">User</a>
                    <a href="{{ route('admin.log-aktivitas.index') }}" class="@if(request()->routeIs('admin.log-aktivitas.*')) active @endif">Log</a>
                @elseif(auth()->user()->role === 'petugas')
                    <a href="{{ route('petugas.dashboard') }}" class="@if(request()->routeIs('petugas.dashboard')) active @endif">Dashboard</a>
                    <a href="{{ route('peminjamans.index') }}" class="@if(request()->routeIs('peminjamans.*')) active @endif">Persetujuan</a>
                    <a href="{{ route('pengembalians.index') }}" class="@if(request()->routeIs('pengembalians.*')) active @endif">Pengembalian</a>
                    <a href="{{ route('petugas.laporan') }}" class="@if(request()->routeIs('petugas.laporan')) active @endif">Laporan</a>
                @else
                    <a href="{{ route('peminjam.dashboard') }}" class="@if(request()->routeIs('peminjam.dashboard')) active @endif">Dashboard</a>
                    <a href="{{ route('peminjam.list-alat') }}" class="@if(request()->routeIs('peminjam.list-alat')) active @endif">Lihat Alat</a>
                    <a href="{{ route('peminjamans.create') }}" class="@if(request()->routeIs('peminjamans.create')) active @endif">Ajukan</a>
                    <a href="{{ route('peminjam.daftar-pengembalian') }}" class="@if(request()->routeIs('peminjam.daftar-pengembalian')) active @endif">Pengembalian</a>
                @endif
                <a href="{{ route('profile.show') }}" style="border-top: 1px solid rgba(139,111,71,0.2); margin-top: 10px;">Profil</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            @if($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($message = Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="page-header">
                <h1>@yield('header', 'Aplikasi Peminjaman Alat')</h1>
            </div>

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('active');
        }

        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const toggle = document.querySelector('.user-dropdown-toggle');
            if (!dropdown.contains(event.target) && !toggle.contains(event.target)) {
                dropdown.classList.remove('active');
            }
        });
    </script>
</body>
</html>
