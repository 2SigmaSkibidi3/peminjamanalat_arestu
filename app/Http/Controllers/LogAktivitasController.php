<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Anda tidak memiliki akses');
        }

        $logAktivitas = LogAktivitas::with('user')
            ->latest('waktu')
            ->paginate(20);

        return view('admin.log-aktivitas.index', compact('logAktivitas'));
    }
}
