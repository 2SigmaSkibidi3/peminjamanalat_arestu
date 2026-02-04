<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class AlatController extends Controller
{

    public function index()
    {
        $alats = Alat::with('kategori')->paginate(10);
        return view('admin.alat.index', compact('alats'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.alat.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak,perbaikan',
        ]);

        $alat = Alat::create($validated);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menambah alat baru: {$alat->nama_alat} (Stok: {$alat->stok})",
            'waktu' => now(),
        ]);
        
        return redirect()->route('alats.index')->with('success', 'Alat berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.alat.edit', compact('alat', 'kategoris'));
    }

    public function update(Request $request, string $id)
    {
        $alat = Alat::findOrFail($id);
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategoris,id_kategori',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:baik,rusak,perbaikan',
        ]);

        $alat->update($validated);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Mengupdate alat: {$alat->nama_alat} (Stok: {$alat->stok})",
            'waktu' => now(),
        ]);
        
        return redirect()->route('alats.index')->with('success', 'Alat berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $alat = Alat::findOrFail($id);
        $nama = $alat->nama_alat;
        $alat->delete();
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menghapus alat: {$nama}",
            'waktu' => now(),
        ]);
        
        return redirect()->route('alats.index')->with('success', 'Alat berhasil dihapus');
    }
}
