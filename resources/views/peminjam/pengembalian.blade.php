@extends('layouts.app')

@section('title', 'Pengembalian Alat')
@section('header', 'Form Pengembalian Alat')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Pengembalian: {{ $peminjaman->id_peminjaman }}</h5>
            </div>
            <div class="card-body">
                <!-- Detail Peminjaman -->
                <div class="mb-4">
                    <h6 class="text-muted">Detail Peminjaman</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p>
                                <strong>Tanggal Peminjaman:</strong><br>
                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M Y') }}
                            </p>
                            <p>
                                <strong>Tanggal Seharusnya Kembali:</strong><br>
                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p>
                                <strong>Alat yang Dipinjam:</strong>
                                <ul class="list-unstyled mt-2">
                                    @foreach($peminjaman->detailPeminjamans as $detail)
                                    <li>
                                        <span class="badge bg-info">{{ $detail->jumlah }} {{ $detail->alat->satuan }}</span>
                                        {{ $detail->alat->nama_alat }}
                                    </li>
                                    @endforeach
                                </ul>
                            </p>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Form Pengembalian -->
                <form action="{{ route('peminjam.pengembalian.store', $peminjaman->id_peminjaman) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="tanggal_dikembalikan" class="form-label">Tanggal Pengembalian <span class="text-danger">*</span></label>
                        <input 
                            type="date" 
                            class="form-control @error('tanggal_dikembalikan') is-invalid @enderror" 
                            id="tanggal_dikembalikan" 
                            name="tanggal_dikembalikan"
                            value="{{ old('tanggal_dikembalikan') }}"
                            min="{{ date('Y-m-d') }}"
                            required
                        >
                        @error('tanggal_dikembalikan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-warning" id="dendaWarning" style="display: none;">
                        ⚠️ <strong>Perhatian!</strong> Alat dikembalikan lebih dari tanggal yang disepakati. 
                        <div class="mt-2">
                            Denda: <strong id="dendaAmount">Rp 0</strong> (Rp 5.000 per hari terlambat)
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success">✓ Kembalikan Alat</button>
                        <a href="{{ route('peminjam.dashboard') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light">
            <div class="card-body">
                <h6 class="card-title">ℹ️ Informasi</h6>
                <hr>
                <p class="small">
                    <strong>Tanggal Pengembalian Standar:</strong><br>
                    {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y') }}
                </p>
                <p class="small">
                    <strong>Denda Keterlambatan:</strong><br>
                    Rp 5.000 per hari
                </p>
                <p class="small text-muted">
                    Pastikan alat dalam kondisi baik sebelum dikembalikan. Jika ada kerusakan, hubungi petugas.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('tanggal_dikembalikan').addEventListener('change', function() {
    const tanggalSeharusnya = new Date('{{ $peminjaman->tanggal_pengembalian }}');
    const tanggalDikembalikan = new Date(this.value);

    if (tanggalDikembalikan > tanggalSeharusnya) {
        const hariTerlambat = Math.ceil((tanggalDikembalikan - tanggalSeharusnya) / (1000 * 60 * 60 * 24));
        const denda = hariTerlambat * 5000;
        
        document.getElementById('dendaWarning').style.display = 'block';
        document.getElementById('dendaAmount').innerText = 'Rp ' + denda.toLocaleString('id-ID');
    } else {
        document.getElementById('dendaWarning').style.display = 'none';
    }
});
</script>
@endsection
