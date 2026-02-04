<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class PetugasController extends Controller
{

    public function dashboard()
    {
        if (auth()->user()->role !== 'petugas') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjamansMenunggu = Peminjaman::where('status', 'menunggu')->count();
        $peminjamsDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $peminjamans = Peminjaman::orderBy('created_at', 'desc')->paginate(10);

        return view('petugas.dashboard', compact('peminjamansMenunggu', 'peminjamsDipinjam', 'peminjamans'));
    }

    public function approvePeminjaman(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses');
        }

        // ✅ VALIDASI STOK KETAT - Double Check
        foreach ($peminjaman->detailPeminjamans as $detail) {
            $detail->alat->refresh(); // Refresh stok dari database
            if ($detail->alat->stok <= 0) {
                return redirect()->back()->with('error', "Alat {$detail->alat->nama_alat} sudah habis!");
            }
            if ($detail->alat->stok < $detail->jumlah) {
                return redirect()->back()->with('error', 
                    "Stok {$detail->alat->nama_alat} tidak cukup. Stok: {$detail->alat->stok}, diminta: {$detail->jumlah}"
                );
            }
        }

        $peminjaman->update(['status' => 'disetujui']);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menyetujui peminjaman #{$peminjaman->id_peminjaman} dari {$peminjaman->user->nama}",
            'waktu' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Peminjaman disetujui');
    }

    public function rejectPeminjaman(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses');
        }

        $peminjaman->update(['status' => 'ditolak']);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menolak peminjaman #{$peminjaman->id_peminjaman} dari {$peminjaman->user->nama}",
            'waktu' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Peminjaman ditolak');
    }

    public function markAsPinjam(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Status peminjaman tidak valid');
        }

        // Kurangi stok
        foreach ($peminjaman->detailPeminjamans as $detail) {
            $detail->alat->decrement('stok', $detail->jumlah);
        }

        $peminjaman->update(['status' => 'dipinjam']);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menyerahkan alat peminjaman #{$peminjaman->id_peminjaman} kepada {$peminjaman->user->nama}",
            'waktu' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Alat berhasil dipinjamkan');
    }

    public function laporan()
    {
        if (auth()->user()->role !== 'petugas') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjamans = Peminjaman::with('user', 'detailPeminjamans.alat')->get();
        $pengembalians = Pengembalian::with('peminjaman', 'peminjaman.user')->get();

        return view('petugas.laporan', compact('peminjamans', 'pengembalians'));
    }
}
