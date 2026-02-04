<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{

    public function index()
    {
        if (auth()->user()->role === 'admin' || auth()->user()->role === 'petugas') {
            $pengembalians = Pengembalian::with('peminjaman')->paginate(10);
        } else {
            $pengembalians = Pengembalian::whereHas('peminjaman', function ($query) {
                $query->where('id_user', auth()->id());
            })->paginate(10);
        }
        return view('pengembalian.index', compact('pengembalians'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'petugas' && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Hanya petugas/admin yang bisa memproses pengembalian');
        }
        $peminjamans = Peminjaman::where('status', 'dipinjam')->get();
        return view('pengembalian.create', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' => 'required|exists:peminjamans,id_peminjaman',
            'tanggal_dikembalikan' => 'required|date',
        ]);

        $peminjaman = Peminjaman::findOrFail($validated['id_peminjaman']);
        $tanggal_dikembalikan = Carbon::parse($validated['tanggal_dikembalikan']);
        $tanggal_seharusnya = Carbon::parse($peminjaman->tanggal_kembali);

        $denda = 0;
        if ($tanggal_dikembalikan->greaterThan($tanggal_seharusnya)) {
            // Gunakan diffInSeconds dibagi 86400 dan ceil untuk akurasi per hari
            $hari_terlambat = ceil($tanggal_dikembalikan->diffInSeconds($tanggal_seharusnya) / 86400);
            $denda = $hari_terlambat * 5000;
        }

        Pengembalian::create([
            'id_peminjaman' => $validated['id_peminjaman'],
            'tanggal_dikembalikan' => $tanggal_dikembalikan,
            'denda' => $denda,
        ]);

        // Tambah stok barang kembali
        foreach ($peminjaman->detailPeminjamans as $detail) {
            $detail->alat->increment('stok', $detail->jumlah);
        }

        $peminjaman->update(['status' => 'selesai']);

        $status_denda = $denda > 0 
            ? "dengan denda Rp " . number_format($denda, 0, ',', '.')
            : "(tanpa denda)";
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Memproses pengembalian alat peminjaman #{$peminjaman->id_peminjaman} dari {$peminjaman->user->nama} {$status_denda}",
            'waktu' => now(),
        ]);

        return redirect()->route('pengembalians.index')->with('success', 'Pengembalian berhasil diproses');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $pengembalian = Pengembalian::findOrFail($id);
        $peminjaman = $pengembalian->peminjaman;

        // Kurangi stok barang kembali (karena pengembalian dibatalkan, alat dianggap masih dipinjam)
        foreach ($peminjaman->detailPeminjamans as $detail) {
            $detail->alat->decrement('stok', $detail->jumlah);
        }

        $peminjaman->update(['status' => 'dipinjam']);
        $pengembalian->delete();
        return redirect()->route('pengembalians.index')->with('success', 'Data pengembalian berhasil dihapus');
    }
}
