@extends('layouts.app')

@section('title', 'Daftar Pengembalian')
@section('header', 'Daftar Alat yang Siap Dikembalikan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0">Alat yang Sedang Dipinjam</h5>
        <span class="badge bg-primary">{{ $peminjamans->total() }}</span>
    </div>
    <div class="card-body">
        @if($peminjamans->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Alat</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Seharusnya Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($peminjamans as $p)
                        <tr>
                            <td><strong>#{{ $p->id_peminjaman }}</strong></td>
                            <td>
                                @foreach($p->detailPeminjamans as $detail)
                                    <div>
                                        <span class="badge bg-info">{{ $detail->jumlah }} {{ $detail->alat->satuan }}</span>
                                        {{ $detail->alat->nama_alat }}
                                    </div>
                                @endforeach
                            </td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_peminjaman)->format('d-m-Y') }}</td>
                            <td>
                                {{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d-m-Y') }}
                                @if(\Carbon\Carbon::now() > \Carbon\Carbon::parse($p->tanggal_pengembalian))
                                    <br>
                                    <span class="badge bg-danger">
                                        Terlambat {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($p->tanggal_pengembalian)) }} hari
                                    </span>
                                @elseif(\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($p->tanggal_pengembalian)) <= 2)
                                    <br>
                                    <span class="badge bg-warning">
                                        {{ \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($p->tanggal_pengembalian)) }} hari lagi
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary">Dipinjam</span>
                            </td>
                            <td>
                                <a href="{{ route('peminjam.pengembalian.create', $p->id_peminjaman) }}" class="btn btn-sm btn-outline-success">
                                    Kembalikan
                                </a>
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
                <h5>📭 Tidak Ada Alat yang Dipinjam</h5>
                <p class="mb-0">Semua alat yang Anda pinjam sudah dikembalikan</p>
            </div>
        @endif
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #f8f9fa !important;
    }
</style>
@endsection
