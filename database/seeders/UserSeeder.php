<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Alat;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create users dengan firstOrCreate untuk menghindari duplicate
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        User::firstOrCreate(
            ['username' => 'petugas'],
            [
                'nama' => 'Petugas',
                'email' => 'petugas@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'status' => 'aktif',
            ]
        );

        User::firstOrCreate(
            ['username' => 'peminjam'],
            [
                'nama' => 'Peminjam',
                'email' => 'peminjam@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'status' => 'aktif',
            ]
        );

        // Create categories
        $kat1 = Kategori::create(['nama_kategori' => 'Elektronik']);
        $kat2 = Kategori::create(['nama_kategori' => 'Peralatan']);
        $kat3 = Kategori::create(['nama_kategori' => 'Furniture']);

        // Create alats
        Alat::create([
            'nama_alat' => 'Laptop',
            'id_kategori' => $kat1->id_kategori,
            'stok' => 5,
            'kondisi' => 'baik',
        ]);

        Alat::create([
            'nama_alat' => 'Projector',
            'id_kategori' => $kat1->id_kategori,
            'stok' => 3,
            'kondisi' => 'baik',
        ]);

        Alat::create([
            'nama_alat' => 'Kursi Gaming',
            'id_kategori' => $kat3->id_kategori,
            'stok' => 10,
            'kondisi' => 'baik',
        ]);

        Alat::create([
            'nama_alat' => 'Meja Kerja',
            'id_kategori' => $kat3->id_kategori,
            'stok' => 8,
            'kondisi' => 'baik',
        ]);

        Alat::create([
            'nama_alat' => 'Mikrofon',
            'id_kategori' => $kat1->id_kategori,
            'stok' => 4,
            'kondisi' => 'baik',
        ]);
    }
}
