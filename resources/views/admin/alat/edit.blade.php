@extends('layouts.app')

@section('title', 'Edit Alat')
@section('header', 'Edit Alat')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('alats.update', $alat->id_alat) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Alat</label>
                        <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" value="{{ $alat->nama_alat }}" required>
                        @error('nama_alat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-control @error('id_kategori') is-invalid @enderror" required>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id_kategori }}" @if($k->id_kategori == $alat->id_kategori) selected @endif>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ $alat->stok }}" min="0" required>
                        @error('stok')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" required>
                            <option value="baik" @if($alat->kondisi == 'baik') selected @endif>Baik</option>
                            <option value="rusak" @if($alat->kondisi == 'rusak') selected @endif>Rusak</option>
                            <option value="perbaikan" @if($alat->kondisi == 'perbaikan') selected @endif>Perbaikan</option>
                        </select>
                        @error('kondisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('alats.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
