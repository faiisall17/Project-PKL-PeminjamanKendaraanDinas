<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $fillable = [
    'jenis_barang',
    'jumlah_barang',
    'merk',
    'nopol',
    'no_rangka',
    'tahun_pembuatan',
    'warna'
];

public function peminjamans()
{
    return $this->hasMany(Peminjaman::class);
}
}
