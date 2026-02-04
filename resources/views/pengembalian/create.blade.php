@extends('layouts.app')

@section('title', 'Proses Pengembalian')
@section('header', 'Proses Pengembalian Alat')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pengembalians.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Peminjaman</label>
                        <select name="id_peminjaman" class="form-control @error('id_peminjaman') is-invalid @enderror" required>
                            <option>Pilih Peminjaman</option>
                            @foreach($peminjamans as $p)
                                <option value="{{ $p->id_peminjaman }}">
                                    #{{ $p->id_peminjaman }} - {{ $p->user->nama }} ({{ $p->tanggal_kembali->format('d-m-Y') }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Dikembalikan</label>
                        <input type="date" name="tanggal_dikembalikan" class="form-control @error('tanggal_dikembalikan') is-invalid @enderror" required>
                        @error('tanggal_dikembalikan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <p class="text-muted">
                        <small>* Denda otomatis dihitung: Rp 5.000 per hari keterlambatan</small>
                    </p>
                    <button type="submit" class="btn btn-primary">Proses Pengembalian</button>
                    <a href="{{ route('pengembalians.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
