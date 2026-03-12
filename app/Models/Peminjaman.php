<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    protected $fillable = [
    'kendaraan_id',
    'nama_peminjam',
    'nip',
    'jabatan',
    'alamat',
    'nomor_surat',
    'kode_dinas',
    'tahun',
    'tanggal_pinjam',
    'tanggal_kembali',
    'keperluan'
];

public function kendaraan()
{
    return $this->belongsTo(Kendaraan::class);
}
}
