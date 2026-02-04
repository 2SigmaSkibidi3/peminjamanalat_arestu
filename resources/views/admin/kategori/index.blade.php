@extends('layouts.app')

@section('title', 'Kategori')
@section('header', 'Daftar Kategori')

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
    .action-btn-edit {
        background: #8B6F47;
        color: white;
    }
    .action-btn-edit:hover {
        background: #7a5f3f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(139, 111, 71, 0.3);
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
        <h5 class="m-0"><i class="fas fa-folder me-2"></i>Daftar Kategori</h5>
        <a href="{{ route('kategoris.create') }}" class="btn btn-sm" style="background: #8B6F47; color: white; font-weight: 600; border: none; border-radius: 6px;">
            <i class="fas fa-plus me-2"></i>Tambah Kategori
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2" style="opacity: 0.6;"></i>ID</th>
                        <th><i class="fas fa-folder me-2" style="opacity: 0.6;"></i>Nama Kategori</th>
                        <th style="text-align: center;"><i class="fas fa-cog me-2" style="opacity: 0.6;"></i>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                    <tr>
                        <td>#{{ $k->id_kategori }}</td>
                        <td><strong>{{ $k->nama_kategori }}</strong></td>
                        <td style="text-align: center;">
                            <a href="{{ route('kategoris.edit', $k->id_kategori) }}" class="action-btn action-btn-edit">
                                <i class="fas fa-edit"></i>Edit
                            </a>
                            <form action="{{ route('kategoris.destroy', $k->id_kategori) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn action-btn-delete" onclick="return confirm('Yakin dihapus?')">
                                    <i class="fas fa-trash"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 40px 12px; color: #999;">
                            <i class="fas fa-inbox me-2" style="font-size: 2rem; opacity: 0.5;"></i>
                            <p style="margin-top: 10px;">Belum ada data kategori</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
