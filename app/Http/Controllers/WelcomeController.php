<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class WelcomeController extends Controller
{
    public function show()
    {
        $totalAlats = Alat::count();
        $totalUsers = User::count();
        $dipinjam = Peminjaman::count();
        $tersedia = Alat::sum('stok');
        $pengguna = User::where('role', 'peminjam')->count();

        if (auth()->check()) {
            $role = auth()->user()->role;
            return redirect()->route($role . '.dashboard');
        }

        return view('welcome', compact('totalAlats', 'totalUsers', 'dipinjam', 'tersedia', 'pengguna'));
    }
}
