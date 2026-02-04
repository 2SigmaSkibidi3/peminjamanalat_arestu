<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Peminjaman Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: #1a1a1a;
            background: #FFFBF7;
            overflow-x: hidden;
        }
        
        /* Navbar - Minimal & Floating */
        .navbar {
            background: transparent;
            padding: 2rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        .navbar.scrolled {
            background: rgba(255, 251, 247, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: #1a1a1a !important;
            letter-spacing: -0.5px;
        }
        .nav-link {
            color: #1a1a1a !important;
            font-weight: 500;
            margin: 0 1.5rem;
            font-size: 0.95rem;
        }
        .btn-nav {
            background: #1a1a1a;
            color: #F5E6D3;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-nav:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 40px rgba(26, 26, 26, 0.3);
        }
        
        /* Hero - Split Screen with 3D Card */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 100px;
            background: #FFFBF7;
            position: relative;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        .hero-text h1 {
            font-size: 4.5rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -2px;
            color: #1a1a1a;
        }
        .hero-text .highlight {
            color: #8B6F47;
        }
        .hero-text p {
            font-size: 1.2rem;
            color: #4a4a4a;
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }
        .btn-group-hero {
            display: flex;
            gap: 1rem;
        }
        .btn-hero-primary {
            background: #8B6F47;
            color: #FFFBF7;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            box-shadow: 0 4px 15px rgba(139, 111, 71, 0.3);
        }
        .btn-hero-primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(139, 111, 71, 0.4);
            background: #7a5f3f;
            color: #FFFBF7;
        }
        .btn-hero-secondary {
            background: transparent;
            color: #1a1a1a;
            padding: 18px 40px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 2px solid #8B6F47;
            transition: all 0.3s ease;
        }
        .btn-hero-secondary:hover {
            background: #8B6F47;
            color: #FFFBF7;
        }
        
        /* 3D Floating Card */
        .hero-visual {
            perspective: 1000px;
        }
        .floating-card {
            background: #FFFFFF;
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 0 50px 100px rgba(0, 0, 0, 0.1);
            transform: rotateY(-10deg) rotateX(5deg);
            transition: transform 0.5s ease;
            border: 2px solid #8B6F47;
        }
        .floating-card:hover {
            transform: rotateY(0deg) rotateX(0deg) scale(1.02);
            box-shadow: 0 60px 120px rgba(139, 111, 71, 0.15);
        }
        .card-icon {
            width: 80px;
            height: 80px;
            background: #8B6F47;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFBF7;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(139, 111, 71, 0.3);
        }
        .card-stat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1.5rem 0;
            padding: 1.2rem;
            background: #F5E6D3;
            border-radius: 15px;
            border-left: 4px solid #8B6F47;
            transition: all 0.3s ease;
        }
        .card-stat:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(139, 111, 71, 0.15);
        }
        .stat-label {
            font-size: 0.9rem;
            color: #4a4a4a;
            font-weight: 500;
        }
        .stat-value {
            font-size: 1.8rem;
            font-weight: 900;
            color: #8B6F47;
        }
        
        /* Features - Bento Grid Style */
        .features-section {
            padding: 150px 0;
            background: #FFFBF7;
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }
        .bento-item {
            background: #FFFFFF;
            border-radius: 25px;
            padding: 2.5rem;
            border: 2px solid #F5E6D3;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        .bento-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(139, 111, 71, 0.05);
            transition: left 0.4s ease;
            z-index: 0;
        }
        .bento-item:hover::before {
            left: 0;
        }
        .bento-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(139, 111, 71, 0.15);
            border-color: #8B6F47;
        }
        .bento-item:nth-child(1) {
            grid-column: span 2;
            grid-row: span 2;
        }
        .bento-icon {
            width: 60px;
            height: 60px;
            background: #8B6F47;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFBF7;
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
            box-shadow: 0 4px 12px rgba(139, 111, 71, 0.25);
        }
        .bento-item h3 {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            color: #1a1a1a;
            position: relative;
            z-index: 1;
        }
        .bento-item p {
            color: #4a4a4a;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }
        .section-label {
            display: inline-block;
            background: #8B6F47;
            color: #FFFBF7;
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            letter-spacing: 1px;
            box-shadow: 0 4px 12px rgba(139, 111, 71, 0.2);
        }
        .section-header h2 {
            font-size: 3.5rem;
            font-weight: 900;
            color: #1a1a1a;
            letter-spacing: -1px;
        }
        
        /* CTA - Immersive Full Width */
        .cta-section {
            padding: 120px 0;
            background: #1a1a1a;
            position: relative;
            overflow: hidden;
            border-top: 3px solid #8B6F47;
        }
        .cta-section::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: rgba(139, 111, 71, 0.08);
            border-radius: 50%;
            top: -300px;
            right: -300px;
        }
        .cta-section::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(139, 111, 71, 0.05);
            border-radius: 50%;
            bottom: -200px;
            left: -200px;
        }
        .cta-content {
            text-align: center;
            position: relative;
            z-index: 1;
        }
        .cta-content h2 {
            font-size: 4rem;
            font-weight: 900;
            color: #F5E6D3;
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
        }
        .cta-content p {
            font-size: 1.3rem;
            color: rgba(245, 230, 211, 0.85);
            margin-bottom: 3rem;
        }
        .btn-cta {
            background: #8B6F47;
            color: #FFFBF7;
            padding: 20px 50px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(139, 111, 71, 0.3);
        }
        }
        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(139, 111, 71, 0.4);
            background: #7a5f3f;
        }
        
        /* Footer - Minimalist */
        footer {
            background: #1a1a1a;
            padding: 80px 0 40px;
            border-top: 2px solid #8B6F47;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }
        .footer-brand h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #F5E6D3;
            margin-bottom: 1rem;
        }
        .footer-brand p {
            color: rgba(245, 230, 211, 0.7);
            line-height: 1.8;
        }
        .footer-links h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #8B6F47;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .footer-links a {
            display: block;
            color: rgba(245, 230, 211, 0.7);
            text-decoration: none;
            margin-bottom: 0.8rem;
            transition: all 0.3s ease;
        }
        .footer-links a:hover {
            color: #F5E6D3;
            padding-left: 5px;
        }
        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(245, 230, 211, 0.1);
            color: rgba(245, 230, 211, 0.5);
        }
        
        @media (max-width: 992px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .hero-text h1 {
                font-size: 3rem;
            }
            .bento-grid {
                grid-template-columns: 1fr;
            }
            .bento-item:nth-child(1) {
                grid-column: span 1;
                grid-row: span 1;
            }
            .footer-grid {
                grid-template-columns: 1fr;
            }
            .btn-group-hero {
                flex-direction: column;
            }
        }
        
        /* Scroll Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-cube"></i> PinjamAlat
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        @guest
                            <a href="{{ route('login') }}" class="btn-nav">Masuk</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-nav">Dashboard</a>
                        @endguest
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-text">
                    <h1>Kelola <span class="highlight">Peminjaman</span> dengan Cara yang Lebih Smart</h1>
                    <p>Platform modern untuk mengelola inventori dan peminjaman alat dengan sistem yang transparan, efisien, dan mudah digunakan.</p>
                    <div class="btn-group-hero">
                        @guest
                            <a href="{{ route('register') }}" class="btn-hero-primary">
                                Mulai Gratis <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="#fitur" class="btn-hero-secondary">
                                <i class="fas fa-play-circle"></i> Lihat Fitur
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-hero-primary">
                                Ke Dashboard <i class="fas fa-arrow-right"></i>
                            </a>
                        @endguest
                    </div>
                </div>
                <div class="hero-visual">
                    <div class="floating-card">
                        <div class="card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                       <h3 style="font-weight: 800; margin-bottom: 2rem;">Dashboard Analytics</h3>

<div class="card-stat">
    <div>
        <div class="stat-label">Total Alat</div>
        <div class="stat-value">{{ $totalAlats }}</div>
    </div>
    <div>
        <div class="stat-label">Total Stok</div>
        <div class="stat-value">{{ $tersedia }}</div>
    </div>
</div>

<div class="card-stat">
    <div>
        <div class="stat-label">Total Peminjaman</div>
        <div class="stat-value">{{ $dipinjam }}</div>
    </div>
    <div>
        <div class="stat-label">Pengguna</div>
        <div class="stat-value">{{ $totalUsers }}</div>
    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section" id="fitur">
        <div class="container">
            <div class="section-header">
                <span class="section-label">FITUR UNGGULAN</span>
                <h2>Semua yang Anda Butuhkan</h2>
            </div>
            <div class="bento-grid">
                <div class="bento-item fade-in">
                    <div class="bento-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h3>Manajemen Inventori Lengkap</h3>
                    <p>Kelola seluruh inventori alat Anda dalam satu platform. Kategorisasi, tracking kondisi, dan monitoring ketersediaan secara real-time dengan dashboard yang intuitif.</p>
                </div>
                <div class="bento-item fade-in">
                    <div class="bento-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Peminjaman</h3>
                    <p>Sistem peminjaman otomatis dengan approval workflow</p>
                </div>
                <div class="bento-item fade-in">
                    <div class="bento-icon">
                        <i class="fas fa-rotate-left"></i>
                    </div>
                    <h3>Pengembalian</h3>
                    <p>Verifikasi kondisi dan status pengembalian alat</p>
                </div>
                <div class="bento-item fade-in">
                    <div class="bento-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Notifikasi</h3>
                    <p>Reminder otomatis untuk deadline pengembalian</p>
                </div>
                <div class="bento-item fade-in">
                    <div class="bento-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h3>Laporan Analytics</h3>
                    <p>Insights mendalam dengan data visualization</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section" id="about">
        <div class="container">
            <div class="cta-content">
                <h2>Siap Transformasi Manajemen Alat Anda?</h2>
                <p>Bergabung dengan ratusan pengguna yang sudah merasakan kemudahan mengelola peminjaman alat</p>
                @guest
                    <a href="{{ route('register') }}" class="btn-cta">Mulai Sekarang - Gratis</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn-cta">Buka Dashboard</a>
                @endguest
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3><i class="fas fa-cube"></i> PinjamAlat</h3>
                    <p>Solusi modern untuk manajemen peminjaman alat yang efisien dan terpercaya. Tingkatkan produktivitas tim Anda dengan sistem yang mudah digunakan.</p>
                </div>
                <div class="footer-links">
                    <h4>Produk</h4>
                    <a href="#fitur">Fitur</a>
                    <a href="#about">Tentang</a>
                </div>
                <div class="footer-links">
                    <h4>Perusahaan</h4>
                    <a href="mailto:info@pinjamslat.com">Kontak</a>
                    <a href="/">Beranda</a>
                </div>
                <div class="footer-links">
                    <h4>Legal</h4>
                    <a href="{{ route('policy.show') }}">Privasi</a>
                    <a href="{{ route('terms.show') }}">Syarat & Ketentuan</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 PinjamAlat. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Fade in animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
    </script>
</body>
</html>