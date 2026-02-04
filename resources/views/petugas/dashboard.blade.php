@extends('layouts.app')

@section('title', 'Petugas Dashboard')
@section('header', 'Dashboard Petugas')

@section('content')
<style>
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
    .stat-card.pending .stat-icon-box {
        background: linear-gradient(135deg, #d4a574 0%, #c2956d 100%);
    }
    .stat-card.active .stat-icon-box {
        background: linear-gradient(135deg, #8B6F47 0%, #7a5f3f 100%);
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
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-top: 8px;
        text-transform: uppercase;
    }
    .stat-card.pending .stat-label {
        color: #d4a574;
    }
    .stat-card.active .stat-label {
        color: #8B6F47;
    }
    .stat-desc {
        font-size: 0.85rem;
        color: #999;
        margin-top: 4px;
    }

    /* Card */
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

    /* Alert Card */
    .alert-custom {
        background: linear-gradient(135deg, #F5E6D3 0%, #fef9f3 100%);
        border: 2px solid #8B6F47;
        border-radius: 12px;
        padding: 20px;
        color: #1a1a1a;
    }
    .alert-custom h4 {
        color: #8B6F47;
        font-weight: 800;
        margin: 0 0 8px 0;
    }
    .alert-custom p {
        margin: 0;
        color: #666;
        font-weight: 500;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .action-btn {
        flex: 1;
        min-width: 160px;
        padding: 14px 16px;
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

    /* Info Box */
    .info-box {
        background: #FFFBF7;
        border-left: 4px solid #8B6F47;
        padding: 16px;
        border-radius: 8px;
    }
    .info-box h6 {
        color: #8B6F47;
        font-weight: 700;
        margin: 0 0 8px 0;
        font-size: 0.9rem;
    }
    .info-box p {
        color: #666;
        margin: 0;
        font-size: 0.95rem;
    }

    @media (max-width: 768px) {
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

<!-- Welcome Section -->
<div style="margin-bottom: 32px;">
    <div class="section-title">
        <i class="fas fa-tasks"></i>
        Dashboard Petugas
    </div>
    <div class="alert-custom">
        <h4><i class="fas fa-info-circle me-2"></i>Selamat Datang</h4>
        <p>Kelola permintaan peminjaman, monitor pengembalian alat, dan buat laporan sistem dengan mudah.</p>
    </div>
</div>

<!-- Main Statistics -->
<div class="row mb-4">
    <div class="col-lg-6 col-md-6 mb-3">
        <div class="card stat-card pending">
            <div class="card-body">
                <div class="stat-card-header">
                    <div class="stat-icon-box">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">{{ $peminjamansMenunggu }}</div>
                        <div class="stat-label">Menunggu</div>
                        <div class="stat-desc">
                            @if($peminjamansMenunggu > 0)
                                {{ $peminjamansMenunggu }} peminjaman perlu diproses
                            @else
                                Semua sudah diproses
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-md-6 mb-3">
        <div class="card stat-card active">
            <div class="card-body">
                <div class="stat-card-header">
                    <div class="stat-icon-box">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-number">{{ $peminjamsDipinjam }}</div>
                        <div class="stat-label">Dipinjam</div>
                        <div class="stat-desc">Alat dalam penggunaan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-line me-2"></i>Statistik Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="info-box" style="margin-bottom: 16px;">
                    <h6>Total Peminjaman Baru</h6>
                    <p>{{ $peminjamansMenunggu }} menunggu persetujuan</p>
                </div>
                <div class="info-box">
                    <h6>Pengembalian Pending</h6>
                    <p>Pantau alat yang belum dikembalikan</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-shield-alt me-2"></i>Sistem Status</h5>
            </div>
            <div class="card-body">
                <div class="info-box" style="margin-bottom: 16px;">
                    <h6 style="color: #22c55e;"><i class="fas fa-check-circle me-2"></i>Status Online</h6>
                    <p>Sistem berjalan normal</p>
                </div>
                <div class="info-box">
                    <h6><i class="fas fa-database me-2"></i>Data Sinkronisasi</h6>
                    <p>Semua data tersinkronisasi</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
    </div>
    <div class="card-body">
        <div class="action-buttons">
            <a href="{{ route('peminjamans.index') }}" class="action-btn action-btn-primary">
                <i class="fas fa-check-circle"></i>Persetujuan
            </a>
            <a href="{{ route('pengembalians.index') }}" class="action-btn action-btn-primary">
                <i class="fas fa-undo"></i>Pengembalian
            </a>
            <a href="{{ route('petugas.laporan') }}" class="action-btn action-btn-primary">
                <i class="fas fa-chart-bar"></i>Laporan
            </a>
            <a href="{{ route('admin.log-aktivitas.index') }}" class="action-btn action-btn-secondary">
                <i class="fas fa-history"></i>Log Aktivitas
            </a>
        </div>
    </div>
</div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Data Peminjaman</h5>
        <span class="badge" style="background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%);">Total: {{ $peminjamans->total() }}</span>
    </div>
    <div class="card-body">
        @if($peminjamans->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Email</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjamans as $p)
                        <tr>
                            <td><strong>#{{ $p->id_peminjaman }}</strong></td>
                            <td>{{ $p->user->nama }}</td>
                            <td><small class="text-muted">{{ $p->user->email }}</small></td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d M Y') }}</td>
                            <td>
                                <span class="badge 
                                    @if($p->status == 'menunggu') bg-warning
                                    @elseif($p->status == 'disetujui') bg-info
                                    @elseif($p->status == 'dipinjam') bg-primary
                                    @elseif($p->status == 'selesai') bg-success
                                    @else bg-danger
                                    @endif
                                ">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td>
                                @if($p->status == 'menunggu')
                                    <form action="{{ route('petugas.approve', $p->id_peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Setujui">✓</button>
                                    </form>
                                    <form action="{{ route('petugas.reject', $p->id_peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Tolak">✕</button>
                                    </form>
                                @elseif($p->status == 'disetujui')
                                    <form action="{{ route('petugas.mark-as-pinjam', $p->id_peminjaman) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-info">Pinjamkan</button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $peminjamans->links() }}
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                📭 Tidak ada data peminjaman
            </div>
        @endif
    </div>
</div>
@endsection
