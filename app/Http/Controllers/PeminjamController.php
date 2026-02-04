<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{

    public function dashboard()
    {
        if (auth()->user()->role !== 'peminjam') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjamans = Peminjaman::where('id_user', auth()->id())->latest()->paginate(10);
        $totalPeminjaman = Peminjaman::where('id_user', auth()->id())->count();

        return view('peminjam.dashboard', compact('peminjamans', 'totalPeminjaman'));
    }

    public function listAlat()
    {
        $alats = Alat::where('stok', '>', 0)->with('kategori')->paginate(12);
        return view('peminjam.list-alat', compact('alats'));
    }

    public function pengembalianCreate($peminjamanId)
    {
        if (auth()->user()->role !== 'peminjam') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjaman = Peminjaman::findOrFail($peminjamanId);

        // Verify ownership
        if ($peminjaman->id_user !== auth()->id()) {
            return redirect('/')->with('error', 'Anda tidak berhak mengakses data ini');
        }

        // Check if already returned
        if ($peminjaman->status === 'selesai') {
            return redirect()->back()->with('error', 'Alat ini sudah dikembalikan');
        }

        return view('peminjam.pengembalian', compact('peminjaman'));
    }

    public function pengembalianStore(Request $request, $peminjamanId)
    {
        if (auth()->user()->role !== 'peminjam') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjaman = Peminjaman::findOrFail($peminjamanId);

        // Verify ownership
        if ($peminjaman->id_user !== auth()->id()) {
            return redirect('/')->with('error', 'Anda tidak berhak mengakses data ini');
        }

        $request->validate([
            'tanggal_dikembalikan' => 'required|date|after_or_equal:today',
        ]);

        // Calculate denda
        $tanggalSeharusnya = $peminjaman->tanggal_pengembalian;
        $tanggalDikembalikan = $request->tanggal_dikembalikan;
        $denda = 0;

        if ($tanggalDikembalikan > $tanggalSeharusnya) {
            $hariTerlambat = \Carbon\Carbon::parse($tanggalDikembalikan)->diffInDays(\Carbon\Carbon::parse($tanggalSeharusnya));
            $denda = $hariTerlambat * 5000;
        }

        // Create pengembalian
        Pengembalian::create([
            'id_peminjaman' => $peminjaman->id_peminjaman,
            'tanggal_dikembalikan' => $tanggalDikembalikan,
            'denda' => $denda,
        ]);

        // Update peminjaman status and alat stock
        $peminjaman->update(['status' => 'selesai']);
        foreach ($peminjaman->detailPeminjamans as $detail) {
            $detail->alat->increment('stok', $detail->jumlah);
        }

        return redirect()->route('peminjam.dashboard')->with('success', 'Alat berhasil dikembalikan' . ($denda > 0 ? ' (Denda: Rp ' . number_format($denda) . ')' : ''));
    }

    public function daftarPengembalian()
    {
        if (auth()->user()->role !== 'peminjam') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjamans = Peminjaman::where('id_user', auth()->id())
            ->where('status', 'dipinjam')
            ->with('detailPeminjamans.alat')
            ->latest()
            ->paginate(10);

        return view('peminjam.daftar-pengembalian', compact('peminjamans'));
    }
}
