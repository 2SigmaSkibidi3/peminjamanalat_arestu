@extends('layouts.app')

@section('title', 'Laporan')
@section('header', 'Laporan Data Peminjaman & Pengembalian')

@section('content')
<style>
    .table-modern {
        border-collapse: collapse;
        width: 100%;
        font-size: 0.9rem;
    }
    .table-modern thead {
        background: #1a1a1a;
        color: #F5E6D3;
    }
    .table-modern thead th {
        padding: 14px 10px;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
        text-transform: uppercase;
        border: none;
    }
    .table-modern tbody tr {
        border-bottom: 1px solid #E8D4B8;
        transition: all 0.3s ease;
    }
    .table-modern tbody tr:nth-child(odd) {
        background: rgba(139, 111, 71, 0.03);
    }
    .table-modern tbody tr:hover {
        background: rgba(139, 111, 71, 0.08);
        box-shadow: inset 0 0 0 1px rgba(139, 111, 71, 0.1);
    }
    .table-modern tbody td {
        padding: 12px 10px;
        font-size: 0.9rem;
        color: #2c3e50;
    }
    .table-modern tbody td:first-child {
        font-weight: 600;
        color: #8B6F47;
        text-align: center;
        width: 40px;
    }
    .badge-status {
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-block;
    }
    .badge-waiting { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #dbeafe; color: #0c4a6e; }
    .badge-rejected { background: #fee2e2; color: #991b1b; }
    .badge-borrowed { background: #ddd6fe; color: #4c1d95; }
    .badge-completed { background: #dcfce7; color: #166534; }
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-bottom: 24px;
    }
    .card-header {
        background: white;
        border: none;
        border-bottom: 2px solid #F5E6D3;
        padding: 18px;
    }
    .card-header h5 {
        color: #1a1a1a;
        font-weight: 700;
        margin: 0;
    }
    .card-body {
        padding: 0;
    }
    .print-btn {
        background: #8B6F47;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.85rem;
    }
    .print-btn:hover {
        background: #7a5f3f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(139, 111, 71, 0.3);
    }
    .empty-state {
        padding: 40px 20px;
        text-align: center;
        color: #999;
    }
    .empty-state i {
        font-size: 2rem;
        opacity: 0.3;
        display: block;
        margin-bottom: 10px;
    }
    .summary-box {
        background: #F5E6D3;
        padding: 16px;
        border-radius: 10px;
        border-left: 4px solid #8B6F47;
        margin-top: 16px;
    }
    .summary-box h6 {
        color: #8B6F47;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .summary-box p {
        margin: 4px 0;
        color: #1a1a1a;
        font-size: 0.95rem;
    }
</style>

<div class="row">
    <div class="col-md-12">
        <!-- Laporan Peminjaman -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-file-alt me-2"></i>Laporan Peminjaman</h5>
                <button onclick="window.print()" class="print-btn"><i class="fas fa-print me-2"></i>Cetak</button>
            </div>
            <div class="card-body">
                @if($peminjamans->count() > 0)
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag" style="opacity: 0.6;"></i></th>
                                    <th><i class="fas fa-user me-2" style="opacity: 0.6;"></i>Peminjam</th>
                                    <th><i class="fas fa-cube me-2" style="opacity: 0.6;"></i>Alat</th>
                                    <th style="text-align: center;"><i class="fas fa-layer-group me-2" style="opacity: 0.6;"></i>Jumlah</th>
                                    <th style="text-align: center;"><i class="fas fa-calendar-check me-2" style="opacity: 0.6;"></i>Tgl Pinjam</th>
                                    <th style="text-align: center;"><i class="fas fa-calendar-plus me-2" style="opacity: 0.6;"></i>Tgl Kembali</th>
                                    <th style="text-align: center;"><i class="fas fa-tag me-2" style="opacity: 0.6;"></i>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($peminjamans as $peminjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $peminjaman->user->nama }}</strong>
                                        <br>
                                        <small style="color: #999;">{{ $peminjaman->user->email }}</small>
                                    </td>
                                    <td>
                                        @foreach($peminjaman->detailPeminjamans as $detail)
                                            <div>{{ $detail->alat->nama_alat }}</div>
                                        @endforeach
                                    </td>
                                    <td style="text-align: center;">
                                        @foreach($peminjaman->detailPeminjamans as $detail)
                                            <div>{{ $detail->jumlah }} {{ $detail->alat->satuan }}</div>
                                        @endforeach
                                    </td>
                                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M Y') }}</td>
                                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y') }}</td>
                                    <td style="text-align: center;">
                                        <span class="badge-status
                                            @if($peminjaman->status === 'menunggu') badge-waiting
                                            @elseif($peminjaman->status === 'disetujui') badge-approved
                                            @elseif($peminjaman->status === 'ditolak') badge-rejected
                                            @elseif($peminjaman->status === 'dipinjam') badge-borrowed
                                            @elseif($peminjaman->status === 'selesai') badge-completed
                                            @endif
                                        ">
                                            {{ ucfirst($peminjaman->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p><strong>Tidak ada data peminjaman</strong></p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Laporan Pengembalian -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-undo me-2"></i>Laporan Pengembalian & Denda</h5>
                <button onclick="window.print()" class="print-btn"><i class="fas fa-print me-2"></i>Cetak</button>
            </div>
            <div class="card-body">
                @if($pengembalians->count() > 0)
                    <div class="table-responsive">
                        <table class="table-modern">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-hashtag" style="opacity: 0.6;"></i></th>
                                    <th><i class="fas fa-user me-2" style="opacity: 0.6;"></i>Peminjam</th>
                                    <th><i class="fas fa-cube me-2" style="opacity: 0.6;"></i>Alat</th>
                                    <th style="text-align: center;"><i class="fas fa-calendar me-2" style="opacity: 0.6;"></i>Tgl Seharusnya</th>
                                    <th style="text-align: center;"><i class="fas fa-check me-2" style="opacity: 0.6;"></i>Tgl Dikembalikan</th>
                                    <th style="text-align: center;"><i class="fas fa-money-bill me-2" style="opacity: 0.6;"></i>Denda</th>
                                    <th style="text-align: center;"><i class="fas fa-receipt me-2" style="opacity: 0.6;"></i>Status Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pengembalians as $pengembalian)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $pengembalian->peminjaman->user->nama }}</strong>
                                        <br>
                                        <small style="color: #999;">{{ $pengembalian->peminjaman->user->email }}</small>
                                    </td>
                                    <td>
                                        @foreach($pengembalian->peminjaman->detailPeminjamans as $detail)
                                            <div>{{ $detail->alat->nama_alat }}</div>
                                        @endforeach
                                    </td>
                                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($pengembalian->peminjaman->tanggal_pengembalian)->format('d M Y') }}</td>
                                    <td style="text-align: center;">{{ \Carbon\Carbon::parse($pengembalian->tanggal_dikembalikan)->format('d M Y') }}</td>
                                    <td style="text-align: center; font-weight: 600;">
                                        @if($pengembalian->denda > 0)
                                            <span style="color: #991b1b;">Rp {{ number_format($pengembalian->denda, 0, ',', '.') }}</span>
                                        @else
                                            <span style="color: #166534;"><i class="fas fa-check-circle me-1"></i>Gratis</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge-status" style="background: #e5e7eb; color: #374151;">Belum Bayar</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Total Denda</h6>
                                    <h3 class="text-danger">Rp {{ number_format($pengembalians->sum('denda'), 0, ',', '.') }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Total Pengembalian</h6>
                                    <h3 class="text-primary">{{ $pengembalians->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Pengembalian Tepat Waktu</h6>
                                    <h3 class="text-success">
                                        {{ $pengembalians->filter(function($p) { 
                                            return \Carbon\Carbon::parse($p->tanggal_dikembalikan) <= \Carbon\Carbon::parse($p->peminjaman->tanggal_pengembalian);
                                        })->count() }}
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">📭 Tidak ada data pengembalian</div>
                @endif
            </div>
        </div>
    </div>
</div>

<style media="print">
    .card-header, .btn, .d-flex {
        display: none !important;
    }
    body {
        font-size: 12px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
</style>
@endsection
