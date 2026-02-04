<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Peminjaman Alat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background-color: #FFFBF7;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #1a1a1a;
        }
        .navbar {
            background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);
            box-shadow: 0 2px 10px rgba(139, 111, 71, 0.1);
        }
        .navbar-brand {
            font-weight: 700;
            color: #F5E6D3 !important;
        }
        .nav-link {
            color: rgba(245, 230, 211, 0.9) !important;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: white !important;
        }
        .dashboard-container {
            padding: 30px 0;
        }
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid #8B6F47;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 111, 71, 0.15);
        }
        .stat-card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        .stat-card-number {
            font-size: 2rem;
            font-weight: 700;
            color: #8B6F47;
            margin-bottom: 5px;
        }
        .stat-card-label {
            color: #666;
            font-size: 0.9rem;
        }
        .quick-action {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .quick-action h3 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .action-button {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
            height: 150px;
            margin-bottom: 15px;
        }
        .action-button:hover {
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 111, 71, 0.3);
        }
        .action-button i {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        .action-button span {
            font-weight: 600;
        }
        .recent-activity {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .recent-activity h3 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .activity-item {
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 40px;
            height: 40px;
            background: #f0f0f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #8B6F47;
        }
        .activity-content {
            flex: 1;
        }
        .activity-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .activity-time {
            color: #999;
            font-size: 0.85rem;
        }
        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .user-name {
            color: white;
            font-weight: 600;
        }
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid white;
            color: white;
            padding: 6px 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        .logout-btn:hover {
            background: white;
            color: #8B6F47;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="fas fa-tools"></i> Peminjaman Alat
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i> {{ Auth::user()->nama ?? 'Pengguna' }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}">Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="container-fluid">
            <h1 class="page-title">Selamat Datang, {{ Auth::user()->nama ?? 'Pengguna' }}!</h1>

            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <div class="stat-card-number">0</div>
                        <div class="stat-card-label">Total Alat</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="stat-card-number">0</div>
                        <div class="stat-card-label">Peminjaman Aktif</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card-icon">
                            <i class="fas fa-undo"></i>
                        </div>
                        <div class="stat-card-number">0</div>
                        <div class="stat-card-label">Pengembalian</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-card">
                        <div class="stat-card-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-card-number">0</div>
                        <div class="stat-card-label">Terlambat</div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-4">
                    <div class="quick-action">
                        <h3>Aksi Cepat</h3>
                        <a href="#" class="action-button">
                            <i class="fas fa-plus"></i>
                            <span>Pinjam Alat</span>
                        </a>
                        <a href="#" class="action-button">
                            <i class="fas fa-return"></i>
                            <span>Kembalikan Alat</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="recent-activity">
                        <h3>Aktivitas Terbaru</h3>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">Belum ada aktivitas</div>
                                <div class="activity-time">Mulai gunakan aplikasi untuk mencatat aktivitas</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
