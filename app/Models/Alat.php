<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alats';
    protected $primaryKey = 'id_alat';
    public $timestamps = true;

    protected $fillable = [
        'nama_alat',
        'id_kategori',
        'stok',
        'kondisi',
    ];

    // Relationships
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPeminjamans()
    {
        return $this->hasMany(DetailPeminjaman::class, 'id_alat', 'id_alat');
    }
}
