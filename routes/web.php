<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;

Route::get('/', [WelcomeController::class, 'show']);

Route::get('/terms', function () {
    $terms = 'Syarat dan Ketentuan Penggunaan Aplikasi Peminjaman Alat

Terima kasih telah menggunakan aplikasi peminjaman alat kami. Dengan mengakses dan menggunakan layanan ini, Anda menyetujui untuk terikat dengan syarat dan ketentuan berikut.

1. Penerimaan Syarat
Dengan mendaftar dan menggunakan aplikasi ini, Anda secara otomatis menerima semua syarat dan ketentuan yang berlaku.

2. Penggunaan Aplikasi
- Pengguna bertanggung jawab untuk menjaga kerahasiaan akun mereka
- Pengguna harus memberikan informasi yang akurat dan lengkap saat mendaftar
- Pengguna tidak diizinkan untuk melakukan aktivitas ilegal atau tidak etis

3. Peminjaman Alat
- Alat hanya dapat dipinjam melalui aplikasi resmi
- Peminjam wajib mengembalikan alat sesuai jadwal yang telah ditentukan
- Kerusakan atau kehilangan alat menjadi tanggung jawab peminjam

4. Tanggung Jawab Pengguna
Pengguna bertanggung jawab atas semua aktivitas yang terjadi pada akun mereka.

5. Pembatasan Tanggung Jawab
Kami tidak bertanggung jawab atas kerugian yang timbul dari penggunaan aplikasi ini, termasuk namun tidak terbatas pada kehilangan data atau kerugian finansial.

6. Perubahan Syarat
Kami berhak mengubah syarat dan ketentuan kapan saja tanpa pemberitahuan sebelumnya.

7. Hukum yang Berlaku
Syarat dan ketentuan ini diatur oleh hukum yang berlaku di yurisdiksi kami.';
    return view('terms', ['terms' => $terms]);
})->name('terms.show');

Route::get('/policy', function () {
    $policy = 'Kebijakan Privasi Aplikasi Peminjaman Alat

Kami berkomitmen untuk melindungi privasi Anda. Kebijakan privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, dan melindungi informasi pribadi Anda.

1. Informasi yang Kami Kumpulkan
Kami mengumpulkan informasi berikut:
- Nama lengkap
- Alamat email
- Nomor telepon
- Data peminjaman alat

2. Penggunaan Informasi
Informasi yang kami kumpulkan digunakan untuk:
- Mengelola akun pengguna
- Memproses peminjaman alat
- Memberikan layanan pelanggan
- Meningkatkan layanan kami

3. Keamanan Data
Kami menggunakan enkripsi dan protokol keamanan untuk melindungi data Anda dari akses tidak sah.

4. Berbagi Informasi
Kami tidak membagikan informasi pribadi Anda kepada pihak ketiga tanpa persetujuan Anda, kecuali diwajibkan oleh hukum.

5. Retensi Data
Data pribadi Anda akan disimpan selama akun Anda aktif dan sesuai dengan persyaratan hukum.

6. Hak Pengguna
Anda memiliki hak untuk:
- Mengakses data pribadi Anda
- Meminta koreksi data yang tidak akurat
- Menghapus akun Anda

7. Perubahan Kebijakan
Kami berhak mengubah kebijakan privasi ini kapan saja. Perubahan akan diumumkan di halaman ini.

8. Hubungi Kami
Jika Anda memiliki pertanyaan tentang kebijakan privasi ini, silakan hubungi kami.';
    return view('policy', ['policy' => $policy]);
})->name('policy.show');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        return redirect()->route($role . '.dashboard');
    })->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/denda', [AdminController::class, 'dendaList'])->name('denda.list');
        Route::post('/denda/{id}/mark-paid', [AdminController::class, 'markFineAsPaid'])->name('denda.mark-paid');
        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'usersCreate'])->name('users.create');
        Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'usersEdit'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'usersUpdate'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'usersDestroy'])->name('users.destroy');
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log-aktivitas.index');
    });

    // Petugas Routes
    Route::prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
        Route::get('/laporan', [PetugasController::class, 'laporan'])->name('laporan');
        Route::post('/peminjamans/{peminjaman}/approve', [PetugasController::class, 'approvePeminjaman'])->name('approve');
        Route::post('/peminjamans/{peminjaman}/reject', [PetugasController::class, 'rejectPeminjaman'])->name('reject');
        Route::post('/peminjamans/{peminjaman}/mark-as-pinjam', [PetugasController::class, 'markAsPinjam'])->name('mark-as-pinjam');
    });

    // Peminjam Routes
    Route::prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/dashboard', [PeminjamController::class, 'dashboard'])->name('dashboard');
        Route::get('/list-alat', [PeminjamController::class, 'listAlat'])->name('list-alat');
        Route::get('/daftar-pengembalian', [PeminjamController::class, 'daftarPengembalian'])->name('daftar-pengembalian');
        Route::get('/pengembalian/{peminjaman}', [PeminjamController::class, 'pengembalianCreate'])->name('pengembalian.create');
        Route::post('/pengembalian/{peminjaman}', [PeminjamController::class, 'pengembalianStore'])->name('pengembalian.store');
    });

    // Shared Resource Routes
    Route::resource('kategoris', KategoriController::class)->except('show');
    Route::resource('alats', AlatController::class)->except('show');
    Route::resource('peminjamans', PeminjamanController::class)->except('show');
    Route::resource('pengembalians', PengembalianController::class)->except('show');
});
