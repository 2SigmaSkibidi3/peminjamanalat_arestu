@extends('layouts.app')

@section('title', 'Peminjam Dashboard')
@section('header', 'Dashboard Peminjam')

@section('content')
<style>
    .info-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 5px solid #8B6F47;
    }
    .info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(139, 111, 71, 0.15);
    }
    .info-number {
        font-size: 2.8rem;
        font-weight: 900;
        color: #8B6F47;
        font-family: 'Inter', sans-serif;
    }
    .info-label {
        color: #2c3e50;
        font-weight: 600;
        font-size: 0.95rem;
    }
    .card-header {
        background: #FFFFFF;
        color: #1a1a1a;
        border: none;
        border-bottom: 2px solid #F5E6D3;
    }
    .alert-custom {
        background: #F5E6D3;
        border: 2px solid #8B6F47;
        border-radius: 14px;
        color: #1a1a1a;
    }
    .alert-custom h4 {
        color: #8B6F47;
        font-weight: 700;
    }
</style>

<!-- Welcome & Overview -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-custom" role="alert">
            <h4 class="mb-2"><i class="fas fa-welcome me-2"></i>Selamat Datang, {{ auth()->user()->nama }}!</h4>
            <p class="mb-0">Kelola peminjaman alat Anda dengan mudah. Pastikan Anda mengembalikan alat tepat waktu untuk menghindari biaya denda.</p>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="card info-card text-center">
            <div class="card-body py-4">
                <div class="info-number"><i class="fas fa-history me-2"></i>{{ $totalPeminjaman }}</div>
                <div class="info-label">Total Riwayat Peminjaman</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="card info-card text-center">
            <div class="card-body py-4">
                <div class="info-number"><i class="fas fa-box-open me-2"></i>{{ $peminjamans->where('status', 'dipinjam')->count() }}</div>
                <div class="info-label">Sedang Dipinjam</div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="card info-card text-center">
            <div class="card-body py-4">
                <div class="info-number"><i class="fas fa-check-circle me-2"></i>{{ $peminjamans->where('status', 'selesai')->count() }}</div>
                <div class="info-label">Sudah Dikembalikan</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-lightning-bolt me-2"></i>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="btn-group flex-wrap" role="group">
                    <a href="{{ route('peminjam.list-alat') }}" class="btn btn-outline-primary">
                        <i class="fas fa-th-list me-2"></i>Lihat Alat Tersedia
                    </a>
                    <a href="{{ route('peminjamans.create') }}" class="btn btn-outline-success">
                        <i class="fas fa-plus-circle me-2"></i>Ajukan Peminjaman Baru
                    </a>
                    <a href="{{ route('peminjam.daftar-pengembalian') }}" class="btn btn-outline-info">
                        <i class="fas fa-undo me-2"></i>Kembalikan Alat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Peminjaman -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Riwayat Peminjaman</h5>
        <span class="badge" style="background: rgba(255,255,255,0.3);">{{ $peminjamans->total() }}</span>
    </div>
    <div class="card-body">
        @if($peminjamans->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $p)
                        <tr>
                            <td><strong>#{{ $p->id_peminjaman }}</strong></td>
                            <td>
                                @foreach($p->detailPeminjamans as $detail)
                                    <div>
                                        <span class="badge bg-light text-dark">{{ $detail->jumlah }} {{ $detail->alat->satuan }}</span>
                                        {{ $detail->alat->nama_alat }}
                                    </div>
                                @endforeach
                            </td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d M Y') }}</td>
                            <td>
                                <span class="badge 
                                    @if($p->status == 'menunggu') bg-warning
                                    @elseif($p->status == 'disetujui') bg-info
                                    @elseif($p->status == 'ditolak') bg-danger
                                    @elseif($p->status == 'dipinjam') bg-primary
                                    @else bg-success
                                    @endif
                                ">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td>
                                @if($p->status === 'dipinjam')
                                    <a href="{{ route('peminjam.pengembalian.create', $p->id_peminjaman) }}" class="btn btn-sm btn-outline-success">
                                        Kembalikan
                                    </a>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada riwayat peminjaman</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $peminjamans->links() }}
            </div>
        @else
            <div class="alert alert-info text-center mb-0">
                <h5>Belum Ada Riwayat Peminjaman</h5>
                <p class="mb-0">Mulai dengan <a href="{{ route('peminjam.list-alat') }}">melihat alat yang tersedia</a></p>
            </div>
        @endif
    </div>
</div>
@endsection
