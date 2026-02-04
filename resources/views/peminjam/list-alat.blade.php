@extends('layouts.app')

@section('title', 'Daftar Alat')
@section('header', 'Daftar Alat Tersedia')

@section('content')
<style>
    /* Header Section */
    .list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .list-title {
        font-size: 1.3rem;
        font-weight: 900;
        color: #1a1a1a;
    }

    .btn-primary {
        background: #8B6F47;
        color: white;
        border: none;
        padding: 14px 28px;
        font-weight: 700;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-primary:hover {
        background: #7a5f3f;
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(139, 111, 71, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Alat Grid */
    .alat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    /* Alat Card */
    .alat-card {
        background: white;
        border: 2px solid #F5E6D3;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(139, 111, 71, 0.08);
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .alat-card:hover {
        border-color: #8B6F47;
        box-shadow: 0 12px 40px rgba(139, 111, 71, 0.15);
        transform: translateY(-8px);
    }

    .alat-card-header {
        background: linear-gradient(135deg, #FFFBF7 0%, #fef9f3 100%);
        padding: 20px;
        border-bottom: 2px solid #F5E6D3;
    }

    .alat-icon {
        font-size: 2.5rem;
        color: #8B6F47;
        margin-bottom: 12px;
    }

    .alat-name {
        font-size: 1.05rem;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .alat-kategori {
        font-size: 0.85rem;
        color: #999;
        font-weight: 600;
    }

    .alat-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    /* Status Badges */
    .badge-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: auto;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        width: fit-content;
    }

    .badge-stok {
        background: #dcfce7;
        color: #166534;
        border-left: 4px solid #22c55e;
    }

    .badge-kondisi {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-left: 4px solid;
    }

    .badge-baik {
        background: #dcfce7;
        color: #166534;
        border-left-color: #22c55e;
    }

    .badge-rusak {
        background: #fee2e2;
        color: #991b1b;
        border-left-color: #ef4444;
    }

    .badge-perbaikan {
        background: #fef3c7;
        color: #92400e;
        border-left-color: #f59e0b;
    }

    /* Card Actions */
    .alat-card-footer {
        padding: 16px 20px;
        border-top: 1px solid #F5E6D3;
        display: flex;
        gap: 8px;
    }

    .btn-detail {
        flex: 1;
        background: #8B6F47;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-detail:hover {
        background: #7a5f3f;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(139, 111, 71, 0.3);
        color: white;
        text-decoration: none;
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 2px dashed #F5E6D3;
        border-radius: 16px;
    }

    .empty-state-icon {
        font-size: 3rem;
        color: #8B6F47;
        margin-bottom: 16px;
    }

    .empty-state-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 8px;
    }

    .empty-state-text {
        color: #999;
        margin-bottom: 24px;
    }

    /* Pagination */
    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .pagination {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .pagination a,
    .pagination span {
        padding: 8px 12px;
        border: 2px solid #F5E6D3;
        border-radius: 8px;
        color: #8B6F47;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .pagination a:hover {
        background: #8B6F47;
        color: white;
        border-color: #8B6F47;
    }

    .pagination .active span {
        background: #8B6F47;
        color: white;
        border-color: #8B6F47;
    }
</style>

<div class="list-header">
    <div class="list-title">
        <i class="fas fa-cube me-2" style="color: #8B6F47;"></i>
        Alat Tersedia
    </div>
    <a href="{{ route('peminjamans.create') }}" class="btn-primary">
        <i class="fas fa-plus"></i> Ajukan Peminjaman
    </a>
</div>

@if($alats->count() > 0)
    <div class="alat-grid">
        @foreach($alats as $a)
            <div class="alat-card">
                <div class="alat-card-header">
                    <div class="alat-icon">
                        <i class="fas fa-cube"></i>
                    </div>
                    <div class="alat-name">{{ $a->nama_alat }}</div>
                    <div class="alat-kategori">{{ $a->kategori->nama_kategori }}</div>
                </div>
                
                <div class="alat-card-body">
                    <div class="badge-group">
                        <div class="badge badge-stok">
                            <i class="fas fa-boxes"></i> Stok: {{ $a->stok }} {{ $a->satuan }}
                        </div>
                        <div class="badge badge-kondisi badge-{{ $a->kondisi }}">
                            <i class="fas fa-check-circle"></i> {{ ucfirst($a->kondisi) }}
                        </div>
                    </div>
                </div>

                <div class="alat-card-footer">
                    <a href="{{ route('peminjamans.create') }}" class="btn-detail">
                        <i class="fas fa-hand-holding-box"></i> Pinjam
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    @if($alats->hasPages())
        <div class="pagination-wrapper">
            {{ $alats->links() }}
        </div>
    @endif
@else
    <div class="alat-grid">
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <div class="empty-state-title">Tidak Ada Alat Tersedia</div>
            <div class="empty-state-text">Maaf, saat ini belum ada alat yang tersedia untuk dipinjam.</div>
        </div>
    </div>
@endif

@endsection
