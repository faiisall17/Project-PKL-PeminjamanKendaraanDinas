<!DOCTYPE html>
<html>
<head>
<title>Print Berita Acara</title>

<style>
@page{
    size:A4 portrait;
    margin:25mm;
}

body{
    font-family:"Times New Roman", serif;
    font-size:12pt;
    line-height:1.6;
    margin:0;
}

/* halaman */
.page{
    width:210mm;
    margin:auto;
}

/* kop */
.kop{
    display:flex;
    align-items:center;
    border-bottom:3px solid black;
    padding-bottom:10px;
    gap:10px;
}

.kop img{
    width:100px;
    margin-right:20px;
}

.kop-text{
    text-align:center;
    flex: 1;
}


.kop-text h4{
     margin-bottom:0;
    font-weight: normal;
}

.kop-text h3{
    margin-top:0;
    margin-bottom:0;
    font-weight: bold;
}
.kop-text p{
   margin:0;
    line-height:1.2;
}

/* isi */
.isi{
    margin-top:25px;
    text-align:justify;
}

table{
    width:100%;
}

td{
    vertical-align:top;
}

/* tanda tangan */
.ttd{
    margin-top:60px;
    width:100%;
    text-align:center;
}

.ttd td{
    width:50%;
}

@media print{
    body{
        margin:0;
    }
}
table{
    width:100%;
    border-collapse:collapse;
}

table td{
    padding:1px 0;
    line-height:1.2;
}

.judul{
    text-align:center;
    margin-top:10px;
    line-height:1.1;
}

.judul p1{
    margin:0;
    font-weight:normal;
    text-decoration:underline;
}

.judul p{
    margin:0;
    margin-top: 1px;
}
</style>

</head>

<body onload="window.print()">
@php
use Carbon\Carbon;
Carbon::setLocale('id');
$tanggal = Carbon::parse($peminjaman->created_at);
@endphp

<div class="page">

<!-- KOP -->
<div class="kop">
    <img src="{{ asset('storage/asset/logo.png') }}">

    <div class="kop-text">
        <h4>PEMERINTAH KOTA TASIKMALAYA</h4>
        <h3>DINAS KETAHANAN PANGAN PERTANIAN<br>DAN PERIKANAN</h3>
        <p>Jalan Leuwidahu, Nomor 85, Kota Tasikmalaya, Jawa Barat 46151</p>
        <p>Telp. (0265) 313024 Fax. (0265) 313024</p>
        <p>Laman dkp3.tasikmalayakota.go.id, pos el dkp3@tasikmalayakota.go.id</p>
    </div>
</div>

<br>

<div class="judul">
    <p1>BERITA ACARA PEMINJAMAN BARANG INVENTARIS</p1>
    <p>Nomor : {{ $peminjaman->nomor_surat }}/{{ $peminjaman->kode_dinas }}/{{ $peminjaman->tahun }}</p>
</div>

<div class="isi">

<p>
Pada hari ini {{ $tanggal->translatedFormat('l, d F Y') }} ({{ $tanggal->format('d-m-Y') }}) di Tasikmalaya yang bertanda tangan di bawah ini :
</p>

<table>
<tr>
<td width="30">1.</td>
<td width="150">Nama</td>
<td>: Ir Hj. ELY SUMINAR, MP</td>
</tr>

<tr>
<td></td>
<td>NIP</td>
<td>: 196903031997032006</td>
</tr>

<tr>
<td></td>
<td>Jabatan</td>
<td>: Kepala Dinas Ketahanan Pangan, Pertanian dan Perikanan Kota Tasikmalaya</td>
</tr>

<tr>
<td></td>
<td>Alamat</td>
<td>: Jl. Leuwidahu No.85 Kota Tasikmalaya</td>
</tr>
</table>

<p>yang selanjutnya disebut PIHAK KESATU.</p>

<table>
<tr>
<td width="30">2.</td>
<td width="150">Nama</td>
<td>: {{ $peminjaman->nama_peminjam }}</td>
</tr>

<tr>
<td></td>
<td>NIP</td>
<td>: {{ $peminjaman->nip }}</td>
</tr>

<tr>
<td></td>
<td>Jabatan</td>
<td>: {{ $peminjaman->jabatan }}</td>
</tr>

<tr>
<td></td>
<td>Alamat</td>
<td>: {{ $peminjaman->alamat }}</td>
</tr>
</table>

<p>yang selanjutnya disebut PIHAK KEDUA.</p>

<p>
PIHAK KESATU telah menyerahkan kepada PIHAK KEDUA berupa :
</p>

<table>
<tr>
<td width="200">Jenis Barang</td>
<td>: {{ $peminjaman->kendaraan->jenis_barang }}</td>
</tr>

<tr>
<td>Jumlah Barang</td>
<td>: 1 (satu) Unit</td>
</tr>

<tr>
<td>Merk / Type</td>
<td>: {{ $peminjaman->kendaraan->merk }}</td>
</tr>

<tr>
<td>Nopol</td>
<td>: {{ $peminjaman->kendaraan->nopol }}</td>
</tr>

<tr>
<td>No Rangka / Mesin</td>
<td>: {{ $peminjaman->kendaraan->no_rangka }}</td>
</tr>

<tr>
<td>Tahun</td>
<td>: {{ $peminjaman->kendaraan->tahun_pembuatan }}</td>
</tr>

<tr>
<td>Warna</td>
<td>: {{ $peminjaman->kendaraan->warna }}</td>
</tr>
</table>

<p>
    Untuk dipinjam sementara dari Hari {{ $tanggal->translatedFormat('l, d F Y') }} s.d selesai, berdasarkan Surat Nomor: {{ $peminjaman->nomor_surat }}/{{ $peminjaman->kode_dinas }}/{{ $peminjaman->tahun }} perihal Permohonan Peminjaman Barang Inventaris
</p>
<p>
Dengan ditandatanganinya berita acara ini maka kewajiban dan tanggung jawab berada pada pihak kedua sampai masa pengembalian.
</p>

<ol type="a">
<li>Memelihara segala fasilitas dan kelengkapan yang melekat pada Barang  Milik Daerah yang digunakan,</li>
<li>Bertanggung jawab terhadap segala kerusakan, Kehilangan atau musnahnya sebagian dan/atau keseluruhan Barang Milik Daerah,</li>
<li>Segala biaya yang timbul baik untuk operasional, pemeliharaan dan lain-lainnya kendaraan/barang berada dalam penguasaan pengguna, menjadi kewajiban dan tanggungjawab peminjam,</li>
<li>Tidak diperkenankan mengalihkan penggunaan dan/atau penguasaan kendaraan/barang kepada pihak lain tanpa persetujuan tertulis dari Wali Kota atau pejabat yang ditunjuk;</li>
<li>Agar segera mengembalikan kendaraan/barang yang dipinjam sementara kepada PIHAK KESATU apabila masa peminjaman telah berakhir, dalam keadaan baik seperti semula.</li>
<li>Apabila ada hal hal yang langar dari Berita Acara ini PIHAK KESATU berhak menuntut PIHAK KEDUA secara hukum.</li>
</ol>

<p>
Demikian Berita Acara ini dibuat untuk dipergunakan sebagaimana mestinya.
</p>

</div>

<!-- TTD -->
<table class="ttd">
<tr>

<td>
PIHAK KEDUA, <br>
{{ $peminjaman->jabatan}}
<br><br><br><br>

<b>{{ $peminjaman->nama_peminjam }}</b><br>
NIP. {{ $peminjaman->nip }}
</td>

<td>
PIHAK KESATU, <br>
Kepala Dinas
<br><br><br><br>

<b>Ir. Hj. ELY SUMINAR, MP</b><br>
NIP. 196903031997032006
</td>

</tr>
</table>

</div>

</body>
</html>