@extends('layouts.app')

@section('title', 'Kelola Denda')
@section('header', 'Kelola Denda - Pengembalian Terlambat')

@section('content')
<style>
    /* Modern Styling */
    .container-denda {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header Section */
    .header-section {
        margin-bottom: 32px;
    }

    .header-title {
        font-size: 2rem;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-title i {
        color: #d4a574;
        font-size: 2rem;
    }

    .header-desc {
        color: #666;
        font-size: 0.95rem;
        margin: 0;
    }

    /* Card Styling */
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        margin-bottom: 24px;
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

    /* Stats Card */
    .stats-card {
        background: linear-gradient(135deg, #FFFBF7 0%, #F5E6D3 100%);
        border: 1px solid rgba(139, 111, 71, 0.1);
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        margin-bottom: 24px;
    }

    .stats-card h3 {
        font-size: 2.5rem;
        font-weight: 900;
        color: #d4a574;
        margin: 0 0 8px 0;
    }

    .stats-card p {
        color: #666;
        font-size: 0.9rem;
        font-weight: 600;
        margin: 0;
    }

    /* Table Styling */
    .table-modern {
        border-collapse: collapse;
        width: 100%;
        margin: 0;
    }

    .table-modern thead {
        background: #1a1a1a;
        color: #F5E6D3;
    }

    .table-modern th {
        padding: 16px 12px;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        text-align: left;
        border: none;
    }

    .table-modern th i {
        color: #8B6F47;
        margin-right: 8px;
    }

    .table-modern tbody tr {
        border-bottom: 1px solid #F5E6D3;
        transition: all 0.3s ease;
    }

    .table-modern tbody tr:nth-child(even) {
        background: rgba(139, 111, 71, 0.03);
    }

    .table-modern tbody tr:hover {
        background: rgba(139, 111, 71, 0.08);
    }

    .table-modern td {
        padding: 16px 12px;
        font-size: 0.95rem;
        color: #1a1a1a;
    }

    /* Badge Styling */
    .badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-danger {
        background: #fef2f2;
        color: #ef4444;
        border-left: 4px solid #ef4444;
    }

    .badge-success {
        background: #f0fdf4;
        color: #22c55e;
        border-left: 4px solid #22c55e;
    }

    /* Action Buttons */
    .action-btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-pay {
        background: #22c55e;
        color: white;
    }

    .btn-pay:hover {
        background: #16a34a;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(34, 197, 94, 0.3);
    }

    .btn-back {
        background: #8B6F47;
        color: white;
    }

    .btn-back:hover {
        background: #7a5f3f;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(139, 111, 71, 0.3);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 4rem;
        color: #d4a574;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        color: #1a1a1a;
        font-weight: 700;
        font-size: 1.3rem;
        margin: 0 0 8px 0;
    }

    .empty-state p {
        color: #666;
        margin: 0;
    }

    /* Pagination */
    .pagination {
        justify-content: center;
        margin-top: 24px;
    }

    .pagination .page-link {
        color: #8B6F47;
        border: 1px solid #F5E6D3;
        border-radius: 8px;
        padding: 8px 12px;
        margin: 0 4px;
    }

    .pagination .page-link:hover {
        background: #8B6F47;
        color: white;
    }

    .pagination .page-item.active .page-link {
        background: #8B6F47;
        color: white;
        border-color: #8B6F47;
    }

    /* Alert */
    .alert {
        border: none;
        border-radius: 12px;
        margin-bottom: 24px;
        border-left: 5px solid;
    }

    .alert-success {
        background: #f0fdf4;
        color: #166534;
        border-color: #22c55e;
    }

    .alert-danger {
        background: #fef2f2;
        color: #b91c1c;
        border-color: #ef4444;
    }
</style>

<div class="container-denda">
    <!-- Header Section -->
    <div class="header-section">
        <div class="header-title">
            <i class="fas fa-credit-card"></i>
            Kelola Denda Pengembalian
        </div>
        <p class="header-desc">Lihat dan kelola denda dari pengembalian alat yang terlambat</p>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Stats Card -->
    <div class="stats-card">
        <h3>Rp {{ number_format($totalPendingFines, 0, ',', '.') }}</h3>
        <p>Total Denda Belum Dibayar</p>
    </div>

    <!-- Main Table Card -->
    <div class="card">
        <div class="card-header">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h5><i class="fas fa-list"></i>Daftar Denda</h5>
                <a href="{{ route('admin.dashboard') }}" class="action-btn btn-back">
                    <i class="fas fa-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            @if ($pendingFines->count() > 0)
                <div style="overflow-x: auto;">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th><i class="fas fa-user"></i>Nama Peminjam</th>
                                <th><i class="fas fa-id-card"></i>ID Peminjaman</th>
                                <th><i class="fas fa-calendar"></i>Tanggal Dikembalikan</th>
                                <th><i class="fas fa-money-bill"></i>Denda</th>
                                <th><i class="fas fa-check-circle"></i>Status</th>
                                <th><i class="fas fa-cogs"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingFines as $fine)
                                <tr>
                                    <td>
                                        <strong>{{ $fine->peminjaman->user->nama }}</strong>
                                    </td>
                                    <td>
                                        <span style="background: #F5E6D3; padding: 4px 8px; border-radius: 6px; font-weight: 600;">
                                            #{{ $fine->id_peminjaman }}
                                        </span>
                                    </td>
                                    <td>{{ $fine->tanggal_dikembalikan->format('d M Y') }}</td>
                                    <td>
                                        <strong style="color: #d4a574;">Rp {{ number_format($fine->denda, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if ($fine->denda_dibayar)
                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i>Sudah Dibayar
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="fas fa-exclamation-circle"></i>Belum Dibayar
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!$fine->denda_dibayar)
                                            <form action="{{ route('admin.denda.mark-paid', $fine->id_pengembalian) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="action-btn btn-pay">
                                                    <i class="fas fa-check me-1"></i>Bayar
                                                </button>
                                            </form>
                                        @else
                                            <span style="color: #999; font-size: 0.85rem;">
                                                {{ $fine->tanggal_pembayaran_denda?->format('d M Y') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($pendingFines->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $pendingFines->links() }}
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>Tidak Ada Denda Tertunda</h3>
                    <p>Semua denda telah dibayar atau tidak ada pengembalian yang terlambat</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
