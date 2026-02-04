@extends('layouts.app')

@section('title', 'Peminjaman')
@section('header', 'Data Peminjaman')

@section('content')
<style>
    .peminjaman-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }
    .peminjaman-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.12);
    }
    .status-badge {
        font-size: 0.9rem;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
    }
    .alat-list {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 15px;
        margin: 10px 0;
    }
</style>

<!-- Header dengan Button -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h4>Daftar Peminjaman</h4>
            <a href="{{ route('peminjamans.create') }}" class="btn btn-primary">
                Ajukan Peminjaman Baru
            </a>
        </div>
    </div>
</div>

@if($peminjamans->count() > 0)
    @foreach($peminjamans as $p)
    <div class="card peminjaman-card">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-8">
                    <h5 class="mb-2"><strong>#{{ $p->id_peminjaman }}</strong> - {{ $p->user->nama }}</h5>
                    <p class="text-muted mb-3">{{ $p->user->email }}</p>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Pinjam</small>
                            <p class="mb-0"><strong>{{ $p->tanggal_pinjam->format('d M Y') }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Tanggal Kembali</small>
                            <p class="mb-0"><strong>{{ $p->tanggal_kembali->format('d M Y') }}</strong></p>
                        </div>
                    </div>

                    <div class="alat-list">
                        <small class="text-muted"><strong>Alat yang Dipinjam:</strong></small>
                        @foreach($p->detailPeminjamans as $detail)
                            <div class="mt-2">
                                <span class="badge bg-light text-dark">{{ $detail->jumlah }}x</span>
                                <strong>{{ $detail->alat->nama_alat }}</strong>
                                <span class="text-muted">({{ $detail->alat->satuan }})</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="mb-3">
                        @if($p->status == 'menunggu')
                            <span class="status-badge bg-warning">Menunggu</span>
                        @elseif($p->status == 'disetujui')
                            <span class="status-badge bg-info">Disetujui</span>
                        @elseif($p->status == 'ditolak')
                            <span class="status-badge bg-danger">Ditolak</span>
                        @elseif($p->status == 'dipinjam')
                            <span class="status-badge bg-primary">Dipinjam</span>
                        @else
                            <span class="status-badge bg-success">Selesai</span>
                        @endif
                    </div>
                    <div>
                        <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $p->id_peminjaman }}">
                            Detail
                        </button>
                        @if(auth()->user()->role == 'admin')
                            <form action="{{ route('peminjamans.destroy', $p->id_peminjaman) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin dihapus?')">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $peminjamans->links() }}
    </div>

    <!-- Modal Detail Peminjaman -->
    @foreach($peminjamans as $p)
    <div class="modal fade" id="detailModal{{ $p->id_peminjaman }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, #8B6F47 0%, #1a1a1a 100%); color: white;">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Detail Peminjaman #{{ $p->id_peminjaman }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Peminjam</label>
                            <p class="mb-0"><strong>{{ $p->user->nama }}</strong></p>
                            <small class="text-muted">{{ $p->user->email }}</small>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Status</label>
                            <p class="mb-0">
                                @if($p->status == 'menunggu')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($p->status == 'disetujui')
                                    <span class="badge bg-info">Disetujui</span>
                                @elseif($p->status == 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @elseif($p->status == 'dipinjam')
                                    <span class="badge bg-primary">Dipinjam</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Pinjam</label>
                            <p class="mb-0"><strong>{{ $p->tanggal_pinjam->format('d M Y') }}</strong></p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Kembali</label>
                            <p class="mb-0"><strong>{{ $p->tanggal_kembali->format('d M Y') }}</strong></p>
                        </div>
                    </div>

                    <hr>

                    <label class="text-muted small"><strong>Alat yang Dipinjam</strong></label>
                    <div class="list-group mt-2">
                        @foreach($p->detailPeminjamans as $detail)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">{{ $detail->alat->nama_alat }}</h6>
                                    <small class="text-muted">Kategori: {{ $detail->alat->kategori->nama_kategori ?? 'N/A' }}</small>
                                </div>
                                <span class="badge bg-light text-dark">{{ $detail->jumlah }} {{ $detail->alat->satuan }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <hr>

                    <p class="text-muted small mb-0">Dibuat: {{ $p->created_at->format('d M Y H:i') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <div class="alert alert-info text-center" role="alert">
        <h5>Belum Ada Peminjaman</h5>
        <p class="mb-0">Mulai dengan <a href="{{ route('peminjamans.create') }}">ajukan peminjaman baru</a></p>
    </div>
@endif
@endsection
