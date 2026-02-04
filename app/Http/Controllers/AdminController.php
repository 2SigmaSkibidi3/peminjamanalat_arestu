<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function dashboard()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $totalUsers = User::count();
        $totalKategoris = Kategori::count();
        $totalAlats = Alat::sum('stok');
        $totalPeminjamans = Peminjaman::count();
        // Hitung total denda yang belum dibayar
        $totalPengembalians = Pengembalian::where('denda_dibayar', false)
            ->orWhere('denda_dibayar', null)
            ->sum('denda');

        return view('admin.dashboard', compact('totalUsers', 'totalKategoris', 'totalAlats', 'totalPeminjamans', 'totalPengembalians'));
    }

    public function dendaList()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        // Ambil semua pengembalian yang belum dibayar
        $pendingFines = Pengembalian::where('denda_dibayar', false)
            ->orWhere('denda_dibayar', null)
            ->with('peminjaman.user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Hitung total denda yang belum dibayar
        $totalPendingFines = Pengembalian::where('denda_dibayar', false)
            ->orWhere('denda_dibayar', null)
            ->sum('denda');

        return view('admin.denda.list', compact('pendingFines', 'totalPendingFines'));
    }

    public function markFineAsPaid($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->update([
            'denda_dibayar' => true,
            'tanggal_pembayaran_denda' => now(),
        ]);

        return redirect()->route('admin.denda.list')
            ->with('success', 'Denda berhasil dimarkup sudah dibayar');
    }

    public function usersIndex()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $users = User::paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function usersCreate()
    {
        return view('admin.user.create');
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,petugas,peminjam',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        User::create($validated);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function usersEdit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function usersUpdate(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id . ',id_user',
            'email' => 'required|email|unique:users,email,' . $id . ',id_user',
            'role' => 'required|in:admin,petugas,peminjam',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $user->update($validated);
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate');
    }

    public function usersDestroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }
}
