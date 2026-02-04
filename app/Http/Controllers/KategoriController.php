<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class KategoriController extends Controller
{

    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris',
        ]);

        $kategori = Kategori::create($validated);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menambah kategori alat: {$kategori->nama_kategori}",
            'waktu' => now(),
        ]);
        
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id . ',id_kategori',
        ]);

        $kategori->update($validated);
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Mengupdate kategori alat: {$kategori->nama_kategori}",
            'waktu' => now(),
        ]);
        
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $nama = $kategori->nama_kategori;
        $kategori->delete();
        
        LogAktivitas::create([
            'id_user' => auth()->id(),
            'aktivitas' => "Menghapus kategori alat: {$nama}",
            'waktu' => now(),
        ]);
        
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil dihapus');
    }
}
