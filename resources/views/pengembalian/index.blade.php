@extends('layouts.app')

@section('title', 'Pengembalian')
@section('header', 'Data Pengembalian')

@section('content')
<style>
    .table-modern {
        border-collapse: collapse;
        width: 100%;
    }
    .table-modern thead {
        background: #1a1a1a;
        color: #F5E6D3;
    }
    .table-modern thead th {
        padding: 16px 12px;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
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
        padding: 16px 12px;
        font-size: 0.95rem;
        color: #2c3e50;
        vertical-align: middle;
    }
    .table-modern tbody td:first-child {
        font-weight: 600;
        color: #8B6F47;
    }
    .badge-custom {
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-block;
    }
    .badge-denda {
        background: #fee2e2;
        color: #991b1b;
    }
    .badge-nodenda {
        background: #dcfce7;
        color: #166534;
    }
    .action-btn {
        padding: 6px 12px;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .action-btn-delete {
        background: #fee2e2;
        color: #991b1b;
    }
    .action-btn-delete:hover {
        background: #fecaca;
        transform: translateY(-2px);
    }
    .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    .card-header {
        background: white;
        border: none;
        border-bottom: 2px solid #F5E6D3;
        padding: 20px;
    }
    .card-header h5 {
        color: #1a1a1a;
        font-weight: 700;
    }
    .card-body {
        padding: 0;
    }
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="m-0"><i class="fas fa-undo me-2"></i>Data Pengembalian</h5>
        <a href="{{ route('pengembalians.create') }}" class="btn btn-sm" style="background: #8B6F47; color: white; font-weight: 600; border: none; border-radius: 6px;">
            <i class="fas fa-plus me-2"></i>Proses Pengembalian
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2" style="opacity: 0.6;"></i>ID Pengembalian</th>
                        <th><i class="fas fa-link me-2" style="opacity: 0.6;"></i>Peminjaman ID</th>
                        <th><i class="fas fa-calendar me-2" style="opacity: 0.6;"></i>Tgl Dikembalikan</th>
                        <th><i class="fas fa-money-bill me-2" style="opacity: 0.6;"></i>Denda</th>
                        <th style="text-align: center;"><i class="fas fa-cog me-2" style="opacity: 0.6;"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalians as $pen)
                    <tr>
                        <td>#{{ $pen->id_pengembalian }}</td>
                        <td><strong>#{{ $pen->id_peminjaman }}</strong></td>
                        <td>{{ $pen->tanggal_dikembalikan->format('d M Y') }}</td>
                        <td>
                            @if($pen->denda > 0)
                                <span class="badge-custom badge-denda"><i class="fas fa-exclamation-circle me-1"></i>Rp {{ number_format($pen->denda, 0, ',', '.') }}</span>
                            @else
                                <span class="badge-custom badge-nodenda"><i class="fas fa-check-circle me-1"></i>Tidak Ada</span>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            @if(auth()->user()->role == 'admin')
                                <form action="{{ route('pengembalians.destroy', $pen->id_pengembalian) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn action-btn-delete" onclick="return confirm('Yakin dihapus?')">
                                        <i class="fas fa-trash"></i>Hapus
                                    </button>
                                </form>
                            @else
                                <span style="color: #999; font-size: 0.85rem;">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px 12px; color: #999;">
                            <i class="fas fa-inbox me-2" style="font-size: 2rem; opacity: 0.5;"></i>
                            <p style="margin-top: 10px;">Belum ada data pengembalian</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding: 20px; text-align: center;">
            {{ $pengembalians->links() }}
        </div>
    </div>
</div>
@endsection
