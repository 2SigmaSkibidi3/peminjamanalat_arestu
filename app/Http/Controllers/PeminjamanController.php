<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\DetailPeminjaman;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $peminjamans = Peminjaman::with('user')->paginate(10);
        } else {
            $peminjamans = Peminjaman::where('id_user', auth()->id())->paginate(10);
        }
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'peminjam') {
            return redirect('/')->with('error', 'Hanya peminjam yang bisa mengajukan peminjaman');
        }
        $alats = Alat::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('alats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
            'alats' => 'required|array',
            'alats.*.id_alat' => 'required|exists:alats,id_alat',
            'alats.*.jumlah' => 'required|integer|min:1',
        ]);

        // ✅ VALIDASI 1: CEK DUPLIKAT ALAT DALAM SATU PEMINJAMAN
        $alatIds = array_column($validated['alats'], 'id_alat');
        $duplicates = array_diff_assoc($alatIds, array_unique($alatIds));
        if (!empty($duplicates)) {
            return redirect()->back()->withInput()->with('error', 
                'Anda tidak bisa meminjam alat yang sama dua kali. Gabungkan ke satu item!'
            );
        }

        // ✅ VALIDASI 2: CEK STOK UNTUK SETIAP ALAT
        foreach ($validated['alats'] as $alat) {
            $alatData = Alat::findOrFail($alat['id_alat']);
            if ($alatData->stok < $alat['jumlah']) {
                return redirect()->back()->withInput()->with('error', 
                    "Stok {$alatData->nama_alat} tidak cukup. Stok tersedia: {$alatData->stok}, diminta: {$alat['jumlah']}"
                );
            }
        }

        $peminjaman = Peminjaman::create([
            'id_user' => auth()->id(),
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => 'menunggu',
        ]);

        foreach ($validated['alats'] as $alat) {
            DetailPeminjaman::create([
                'id_peminjaman' => $peminjaman->id_peminjaman,
                'id_alat' => $alat['id_alat'],
                'jumlah' => $alat['jumlah'],
            ]);
        }

        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Mengajukan peminjaman alat (ID Peminjaman: {$peminjaman->id_peminjaman})",
            'waktu' => now(),
        ]);

        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil diajukan');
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
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'petugas') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $validated = $request->validate([
            'status' => 'required|in:menunggu,disetujui,ditolak,dipinjam,selesai',
        ]);

        $peminjaman->update($validated);
        return redirect()->route('peminjamans.index')->with('success', 'Status peminjaman berhasil diupdate');
    }

    public function destroy(string $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->detailPeminjamans()->delete();
        $peminjaman->delete();
        return redirect()->route('peminjamans.index')->with('success', 'Peminjaman berhasil dihapus');
    }
}
