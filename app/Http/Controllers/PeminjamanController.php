<?php

namespace App\Http\Controllers;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Kendaraan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    // public function index()
    // {
    //      $kendaraans = Kendaraan::all();
    // return view('peminjaman', compact('kendaraans'));
    // }

    public function index(Request $request)
{
    $tanggal_pinjam = $request->tanggal_pinjam;
    $tanggal_kembali = $request->tanggal_kembali;

    if($tanggal_pinjam && $tanggal_kembali){

        $kendaraans = Kendaraan::whereDoesntHave('peminjamans', function ($query) use ($tanggal_pinjam, $tanggal_kembali) {

            $query->where(function ($q) use ($tanggal_pinjam, $tanggal_kembali) {
                $q->where('tanggal_pinjam', '<=', $tanggal_kembali)
                  ->where('tanggal_kembali', '>=', $tanggal_pinjam);
            });

        })->get();

    } else {

        $kendaraans = Kendaraan::all();

    }

    return view('peminjaman', compact('kendaraans'));
}

//     public function store(Request $request)
// {
//     $request->validate([
//         'kendaraan_id' => 'required',
//         'nama_peminjam' => 'required',
//         'nip' => 'required',
//         'jabatan' => 'required',
//         'alamat' => 'required',
//         'tanggal_pinjam' => 'required|date',
//         'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
//         'keperluan' => 'required'
//     ]);

//     // Simpan ke database
//     Peminjaman::create([
//         'kendaraan_id' => $request->kendaraan_id,
//         'nama_peminjam' => $request->nama_peminjam,
//         'nip' => $request->nip,
//         'jabatan' => $request->jabatan,
//         'alamat' => $request->alamat,
//         'tanggal_pinjam' => $request->tanggal_pinjam,
//         'tanggal_kembali' => $request->tanggal_kembali,
//         'keperluan' => $request->keperluan
//     ]);

//     return redirect('/riwayat')->with('success', 'Peminjaman berhasil diajukan!');
// }

public function store(Request $request)
{
    $request->validate([
        'kendaraan_id' => 'required',
        'nama_peminjam' => 'required',
        'nip' => 'required',
        'jabatan' => 'required',
        'alamat' => 'required',
        'nomor_surat' => 'required',
        'kode_dinas' => 'required',
        'tahun' => 'required',
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        'keperluan' => 'required'
    ]);


    // CEK APAKAH MOBIL SEDANG DIPAKAI PADA TANGGAL TERSEBUT
    $bentrok = Peminjaman::where('kendaraan_id', $request->kendaraan_id)
        ->where(function($query) use ($request){
            $query->where('tanggal_pinjam', '<=', $request->tanggal_kembali)
                  ->where('tanggal_kembali', '>=', $request->tanggal_pinjam);
        })
        ->exists();

    // Jika ada bentrok
    if($bentrok){
        return back()->withErrors([
            'kendaraan_id' => 'Mobil yang dipilih sedang digunakan pada tanggal tersebut. Silakan ubah tanggal pemesanan atau pilih mobil lain yang tersedia.'
        ])->withInput();
    }

    // Simpan ke database
    Peminjaman::create([
        'kendaraan_id' => $request->kendaraan_id,
        'nama_peminjam' => $request->nama_peminjam,
        'nip' => $request->nip,
        'jabatan' => $request->jabatan,
        'alamat' => $request->alamat,
        'nomor_surat' => $request->nomor_surat,
        'kode_dinas' => $request->kode_dinas,
        'tahun' => $request->tahun,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'keperluan' => $request->keperluan
    ]);

    return redirect('/riwayat')->with('success', 'Peminjaman berhasil diajukan!');
}
    public function riwayat()
{
    $peminjamans = Peminjaman::with('kendaraan')->latest()->get();
    return view('riwayat', compact('peminjamans'));
}



public function print($id)
{
    $peminjaman = \App\Models\Peminjaman::with('kendaraan')->findOrFail($id);

    $qrData = route('peminjaman.print', $peminjaman->id);

    return view('print_surat', compact('peminjaman'));
}

// public function create(Request $request)
// {
//     $kendaraans = Kendaraan::query();

//     if ($request->tanggal_pinjam && $request->tanggal_kembali) {

//         $kendaraans = $kendaraans->whereDoesntHave('peminjamans', function ($query) use ($request) {

//             $query->where(function ($q) use ($request) {

//                 $q->where('tanggal_pinjam', '<=', $request->tanggal_kembali)
//                   ->where('tanggal_kembali', '>=', $request->tanggal_pinjam);

//             });

//         });
//     }

//     $kendaraans = $kendaraans->get();

//     return view('peminjaman.create', compact('kendaraans'));
// }

public function create()
{
    $today = Carbon::today();

    $kendaraans = \App\Models\Kendaraan::whereDoesntHave('peminjamans', function ($query) use ($today) {
        $query->whereDate('tanggal_pinjam', '<=', $today)
              ->whereDate('tanggal_kembali', '>=', $today);
    })->get();

    return view('peminjaman.create', compact('kendaraans'));
}



}