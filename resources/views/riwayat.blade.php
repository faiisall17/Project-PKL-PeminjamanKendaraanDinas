@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')

<style>

/* BACKGROUND */
.history-bg{
position:relative;
padding:60px 40px;
background:linear-gradient(135deg,#eef7f2,#f8fbf9);
border-radius:24px;
overflow:hidden;
}

/* WAVE */
.history-bg::before{
content:"";
position:absolute;
bottom:0;
left:0;
width:100%;
height:220px;
background:url("https://svgshare.com/i/12hA.svg");
background-size:cover;
opacity:0.25;
}

/* DECORATION */
.bg-circle{
position:absolute;
width:300px;
height:300px;
background:radial-gradient(circle,rgba(37,99,235,0.15),transparent);
border-radius:50%;
top:-100px;
left:-100px;
filter:blur(45px);
}

.bg-circle2{
position:absolute;
width:300px;
height:300px;
background:radial-gradient(circle,rgba(16,185,129,0.15),transparent);
border-radius:50%;
bottom:-100px;
right:-100px;
filter:blur(45px);
}

/* ANIMATION */
.fade-in{
animation:fadeIn .8s ease;
}

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* CARD */
.card-modern{
border:none;
border-radius:24px;
background:white;
box-shadow:0 20px 60px rgba(0,0,0,0.08);
transition:.3s;
}

/* TITLE */
.page-title{
font-size:28px;
font-weight:600;
margin-bottom:25px;
}

/* TABLE */
.table-modern{
width:100%;
table-layout:auto;
font-size:15px;
}

.table-modern thead{
background:linear-gradient(135deg,#1e3a8a,#1e40af);
color:white;
font-size:15px;
}

.table-modern th,
.table-modern td{
padding:14px;
text-align:center;
vertical-align:middle;
}

.table-modern tbody tr{
transition:.2s;
}

.table-modern tbody tr:hover{
background:#f1f5f9;
transform:scale(1.002);
}

/* BUTTON PRINT */
.btn-print{
background:linear-gradient(135deg,#2563eb,#1d4ed8);
color:white;
border:none;
padding:8px 16px;
border-radius:12px;
font-size:14px;
transition:.3s;
}

.btn-print:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

</style>


<div class="history-bg fade-in">

<div class="bg-circle"></div>
<div class="bg-circle2"></div>

<h3 class="page-title">
Riwayat Peminjaman Kendaraan
</h3>

@if(session('success'))
<div class="alert alert-success shadow-sm">
{{ session('success') }}
</div>
@endif


<div class="card card-modern">

<div class="card-body p-5">

@if($peminjamans->isEmpty())

<div class="alert alert-info text-center mb-0">
Belum ada data peminjaman.
</div>

@else

<div class="table-responsive">

<table class="table table-modern">

<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>NIP</th>
<th>Kendaraan</th>
<th>Jabatan</th>
<th>Alamat</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Keperluan</th>
<th>Dibuat</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($peminjamans as $index => $pinjam)

<tr>

<td class="fw-semibold">
{{ $index + 1 }}
</td>

<td class="fw-semibold">
{{ $pinjam->nama_peminjam }}
</td>

<td>
{{ $pinjam->nip }}
</td>

<td>
<div class="fw-semibold">
{{ $pinjam->kendaraan->merk }}
</div>
<small class="text-muted">
{{ $pinjam->kendaraan->nopol }}
</small>
</td>

<td>{{ $pinjam->jabatan }}</td>

<td>{{ $pinjam->alamat }}</td>

<td>
{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
</td>

<td>
{{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
</td>

<td>
<small>{{ $pinjam->keperluan }}</small>
</td>

<td>
<small>
{{ $pinjam->created_at->format('d M Y H:i') }}
</small>
</td>

<td>

<a href="{{ route('peminjaman.print', $pinjam->id) }}"
target="_blank"
class="btn btn-print">

🖨 Print

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endif

</div>

</div>

</div>

@endsection