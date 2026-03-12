<?php
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;
use App\Models\Kendaraan;
use App\Models\Peminjaman;

Route::get('/', function () {

  $total_kendaraan = Kendaraan::count();
$kendaraan_tersedia = Kendaraan::count();
$total_peminjaman = Peminjaman::count();

    return view('dashboard', compact(
        'total_kendaraan',
        'kendaraan_tersedia',
        'total_peminjaman'
    ));

});

Route::get('/peminjaman', [PeminjamanController::class, 'index']);

Route::get('/riwayat', [PeminjamanController::class, 'riwayat']);

Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::post('/peminjaman', [PeminjamanController::class, 'store']);

Route::get('/peminjaman/{id}/print', [PeminjamanController::class, 'print'])
    ->name('peminjaman.print');

    Route::get('/peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui'])
    ->name('peminjaman.setujui');

Route::get('/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak'])
    ->name('peminjaman.tolak');