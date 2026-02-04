<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalians';
    protected $primaryKey = 'id_pengembalian';
    public $timestamps = true;

    protected $fillable = [
        'id_peminjaman',
        'tanggal_dikembalikan',
        'denda',
        'denda_dibayar',
        'tanggal_pembayaran_denda',
    ];

    protected $casts = [
        'tanggal_dikembalikan' => 'date',
        'denda' => 'decimal:2',
    ];

    // Relationships
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }
}
