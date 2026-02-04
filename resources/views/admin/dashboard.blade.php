@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('header', 'Dashboard Admin')

@section('content')
<style>
    /* Main Layout */
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Stat Card Enhanced */
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        position: relative;
        background: white;
    }
    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(139, 111, 71, 0.15);
    }
    .stat-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px;
        position: relative;
        z-index: 2;
    }
    .stat-icon-box {
        width: 80px;
        height: 80px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        color: white;
    }
    .stat-card.primary .stat-icon-box {
        background: linear-gradient(135deg, #8B6F47 0%, #7a5f3f 100%);
    }
    .stat-card.success .stat-icon-box {
        background: linear-gradient(135deg, #7a5f3f 0%, #6b5338 100%);
    }
    .stat-card.warning .stat-icon-box {
        background: linear-gradient(135deg, #a0826d 0%, #8B6F47 100%);
    }
    .stat-card.danger .stat-icon-box {
        background: linear-gradient(135deg, #d4a574 0%, #c2956d 100%);
    }
    .stat-info {
        text-align: right;
    }
    .stat-number {
        font-size: 2.8rem;
        font-weight: 900;
        margin: 0;
        color: #1a1a1a;
        font-family: 'Inter', sans-serif;
        line-height: 1;
    }
    .stat-label {
        font-size: 0.95rem;
        color: #8B6F47;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-top: 8px;
        text-transform: uppercase;
    }
    .stat-change {
        font-size: 0.85rem;
        color: #999;
        margin-top: 4px;
    }

    /* Card Styling */
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 24px;
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 12px 30px rgba(139, 111, 71, 0.12);
    }
    .card-header {
        background: white;
        border: none;
        border-bottom: 2px solid #F5E6D3;
        padding: 24px;
    }
    .card-header h5 {
        color: #1a1a1a;
        font-weight: 800;
        margin: 0;
        font-size: 1.2rem;
    }
    .card-body {
        padding: 24px;
    }

    /* Section Title */
    .section-title {
        font-size: 1.4rem;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .section-title i {
        color: #8B6F47;
        font-size: 1.3rem;
    }

    /* Summary Grid */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }
    .summary-item {
        background: linear-gradient(135deg, #FFFBF7 0%, #F5E6D3 100%);
        padding: 24px;
        border-radius: 12px;
        text-align: center;
        border: 1px solid rgba(139, 111, 71, 0.1);
        transition: all 0.3s ease;
    }
    .summary-item:hover {
        border-color: #8B6F47;
        box-shadow: 0 8px 20px rgba(139, 111, 71, 0.1);
        transform: translateY(-4px);
    }
    .summary-item h3 {
        font-size: 2.2rem;
        font-weight: 900;
        margin: 0;
        margin-bottom: 8px;
    }
    .summary-item p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .summary-item.primary h3 { color: #8B6F47; }
    .summary-item.success h3 { color: #7a5f3f; }
    .summary-item.warning h3 { color: #a0826d; }
    .summary-item.danger h3 { color: #d4a574; }

    /* Quick Actions */
    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .action-btn {
        flex: 1;
        min-width: 140px;
        padding: 16px 20px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        font-size: 0.95rem;
    }
    .action-btn-primary {
        background: #8B6F47;
        color: white;
    }
    .action-btn-primary:hover {
        background: #7a5f3f;
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(139, 111, 71, 0.3);
    }
    .action-btn-secondary {
        background: rgba(139, 111, 71, 0.1);
        color: #8B6F47;
        border: 2px solid #8B6F47;
    }
    .action-btn-secondary:hover {
        background: #8B6F47;
        color: white;
        transform: translateY(-4px);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Divider */
    .divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, #8B6F47, transparent);
        margin: 32px 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .summary-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .stat-card-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
        .stat-info {
            text-align: left;
        }
    }
</style>

<div class="dashboard-container">
    <!-- Welcome Section -->
    <div style="margin-bottom: 32px;">
        <div class="section-title">
            <i class="fas fa-chart-line"></i>
            Dashboard Overview
        </div>
        <p style="color: #666; margin: 0;">Selamat datang di dashboard admin. Pantau semua data sistem dengan mudah.</p>
    </div>

    <!-- Main Statistics Cards -->
    <div class="row mb-4">
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="card stat-card primary">
                <div class="card-body">
                    <div class="stat-card-header">
                        <div class="stat-icon-box">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalUsers }}</div>
                            <div class="stat-label">Total Users</div>
                            <div class="stat-change">Active Users</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="card stat-card success">
                <div class="card-body">
                    <div class="stat-card-header">
                        <div class="stat-icon-box">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalKategoris }}</div>
                            <div class="stat-label">Kategori</div>
                            <div class="stat-change">Tool Categories</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="card stat-card warning">
                <div class="card-body">
                    <div class="stat-card-header">
                        <div class="stat-icon-box">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalAlats }}</div>
                            <div class="stat-label">Total Stok</div>
                            <div class="stat-change">Available Items</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-md-6 mb-3">
            <div class="card stat-card danger">
                <div class="card-body">
                    <div class="stat-card-header">
                        <div class="stat-icon-box">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-number">{{ $totalPeminjamans }}</div>
                            <div class="stat-label">Peminjaman</div>
                            <div class="stat-change">Total Loans</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Section -->
    <div class="divider"></div>
    <div class="section-title" style="margin-top: 32px;">
        <i class="fas fa-chart-pie"></i>
        System Summary
    </div>
    <div class="card">
        <div class="card-body">
            <div class="summary-grid">
                <div class="summary-item primary">
                    <h3>{{ $totalUsers }}</h3>
                    <p>Pengguna Terdaftar</p>
                </div>
                <div class="summary-item success">
                    <h3>{{ $totalKategoris }}</h3>
                    <p>Jenis Kategori</p>
                </div>
                <div class="summary-item warning">
                    <h3>{{ $totalAlats }}</h3>
                    <p>Total Stok Alat</p>
                </div>
                <div class="summary-item danger">
                    <h3>{{ $totalPeminjamans }}</h3>
                    <p>Total Peminjaman</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info & Fine Summary -->
    <div class="row mb-4" style="margin-top: 24px;">
        <div class="col-lg-4 col-md-6">
            <a href="{{ route('admin.denda.list') }}" style="text-decoration: none;">
                <div class="card" style="transition: all 0.3s ease; cursor: pointer;" onmouseenter="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(139, 111, 71, 0.15)';" onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 20px rgba(0,0,0,0.08)';">
                    <div class="card-header">
                        <h5><i class="fas fa-coins me-2"></i>Total Denda</h5>
                    </div>
                    <div class="card-body text-center">
                        <div style="font-size: 2.2rem; font-weight: 900; color: #d4a574; margin: 20px 0;">
                            Rp {{ number_format($totalPengembalians, 0, ',', '.') }}
                        </div>
                        <p style="color: #999; margin: 0;">Pengembalian Terlambat</p>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-8 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle me-2"></i>System Information</h5>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                        <div style="border-left: 4px solid #8B6F47; padding-left: 16px;">
                            <p style="margin: 0; color: #999; font-size: 0.9rem; font-weight: 600;">Status Sistem</p>
                            <p style="margin: 8px 0 0 0; font-size: 1.1rem; font-weight: 700; color: #1a1a1a;">
                                <i class="fas fa-check-circle" style="color: #22c55e; margin-right: 8px;"></i>Online
                            </p>
                        </div>
                        <div style="border-left: 4px solid #8B6F47; padding-left: 16px;">
                            <p style="margin: 0; color: #999; font-size: 0.9rem; font-weight: 600;">Last Updated</p>
                            <p style="margin: 8px 0 0 0; font-size: 1.1rem; font-weight: 700; color: #1a1a1a;">
                                <i class="fas fa-clock" style="color: #8B6F47; margin-right: 8px;"></i>Realtime
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="divider"></div>
    <div class="section-title" style="margin-top: 32px;">
        <i class="fas fa-bolt"></i>
        Quick Actions
    </div>
    <div class="card">
        <div class="card-body">
            <div class="action-buttons">
                <a href="{{ route('admin.users.index') }}" class="action-btn action-btn-primary">
                    <i class="fas fa-users"></i>Kelola User
                </a>
                <a href="{{ route('kategoris.index') }}" class="action-btn action-btn-primary">
                    <i class="fas fa-folder"></i>Kelola Kategori
                </a>
                <a href="{{ route('alats.index') }}" class="action-btn action-btn-primary">
                    <i class="fas fa-box"></i>Kelola Alat
                </a>
                <a href="{{ route('peminjamans.index') }}" class="action-btn action-btn-primary">
                    <i class="fas fa-handshake"></i>Peminjaman
                </a>
                <a href="{{ route('admin.log-aktivitas.index') }}" class="action-btn action-btn-secondary">
                    <i class="fas fa-history"></i>Lihat Log
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
