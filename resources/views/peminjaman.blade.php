@extends('layouts.app')

@section('title', 'Form Peminjaman')

@section('content')

<style>

.fade-in{
animation:fadeIn .6s ease-in-out;
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(15px);}
to{opacity:1;transform:translateY(0);}
}

.card-modern{
border:none;
border-radius:18px;
box-shadow:0 10px 30px rgba(0,0,0,0.06);
transition:.3s;
}

.card-modern:hover{
box-shadow:0 12px 35px rgba(0,0,0,0.08);
}

.form-control,
.form-select{
border-radius:12px;
padding:10px;
}

.input-group-text{
background:#f1f5f9;
border-radius:12px 0 0 12px;
}

.btn-primary-custom{
background:#1e3a8a;
border:none;
border-radius:10px;
padding:9px 20px;
transition:.3s;
}

.btn-primary-custom:hover{
background:#1e40af;
transform:translateY(-2px);
}

.btn-secondary-custom{
border-radius:10px;
}

</style>

<div class="fade-in">

<h3 class="fw-bold mb-4 text-dark">
Silahkan isi data dibawah ini!!
</h3>

@if(session('success'))
<div class="alert alert-success shadow-sm">
{{ session('success') }}
</div>
@endif

@if ($errors->any())
<div class="alert alert-danger shadow-sm">
<strong>Terjadi Kesalahan!</strong>
<ul class="mb-0 mt-2">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<div class="card card-modern">
<div class="card-body p-4">

<form action="{{ url('/peminjaman') }}" method="POST">
@csrf

<div class="row">

<!-- Nama -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Nama Peminjam</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person-fill"></i></span>
<input type="text"
name="nama_peminjam"
class="form-control @error('nama_peminjam') is-invalid @enderror"
value="{{ old('nama_peminjam') }}"
placeholder="Masukkan nama lengkap">
</div>
@error('nama_peminjam')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- NIP -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">NIP</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-credit-card-2-front-fill"></i></span>
<input type="text"
name="nip"
class="form-control @error('nip') is-invalid @enderror"
value="{{ old('nip') }}"
placeholder="Masukkan nip">
</div>
@error('nip')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- Jabatan -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Jabatan</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
<input type="text"
name="jabatan"
class="form-control @error('jabatan') is-invalid @enderror"
value="{{ old('jabatan') }}"
placeholder="Masukkan jabatan">
</div>
@error('jabatan')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- Alamat -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Alamat</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
<input type="text"
name="alamat"
class="form-control @error('alamat') is-invalid @enderror"
value="{{ old('alamat') }}"
placeholder="Masukkan alamat lengkap">
</div>
@error('alamat')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- Kendaraan -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Pilih Kendaraan</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-car-front-fill"></i></span>
<select name="kendaraan_id"
class="form-select @error('kendaraan_id') is-invalid @enderror">
<option value="">-- Pilih Kendaraan --</option>

@foreach($kendaraans as $kendaraan)
<option value="{{ $kendaraan->id }}"
{{ old('kendaraan_id') == $kendaraan->id ? 'selected' : '' }}>
{{ $kendaraan->merk }} ({{ $kendaraan->nopol }})
</option>
@endforeach

</select>
</div>

@error('kendaraan_id')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- Nomor surat -->
 <div class="col-md-6">
    <div class="form-group">
        <label>Nomor Surat</label>
        <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 000.2.3.3" required>
    </div>
 </div>

<!-- kode dinas -->
 <div class="col-md-6">
    <div class="form-group">
        <label>Kode Dinas</label>
        <input type="text" name="kode_dinas" class="form-control" placeholder="Contoh: DKP-3" required>
    </div>
 </div>

<!-- tahun -->
 <div class="col-md-6">
    <div class="form-group">
        <label>Tahun</label>
        <input type="number" name="tahun" class="form-control" value="{{ date('Y') }}" required>
    </div>
 </div>

<!-- Tanggal Pinjam -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Tanggal Pinjam</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-calendar-event-fill"></i></span>
<input type="date"
name="tanggal_pinjam"
class="form-control @error('tanggal_pinjam') is-invalid @enderror"
value="{{ old('tanggal_pinjam') }}">
</div>
@error('tanggal_pinjam')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- Tanggal Kembali -->
<div class="col-md-6 mb-3">
<label class="form-label fw-semibold">Tanggal Kembali</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-calendar-check-fill"></i></span>
<input type="date"
name="tanggal_kembali"
class="form-control @error('tanggal_kembali') is-invalid @enderror"
value="{{ old('tanggal_kembali') }}">
</div>
@error('tanggal_kembali')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

<!-- Keperluan -->
<div class="col-12 mb-3">
<label class="form-label fw-semibold">Keperluan</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-chat-left-text-fill"></i></span>
<textarea name="keperluan"
class="form-control @error('keperluan') is-invalid @enderror"
rows="3"
placeholder="Jelaskan keperluan penggunaan kendaraan">{{ old('keperluan') }}</textarea>
</div>

@error('keperluan')
<div class="invalid-feedback d-block">{{ $message }}</div>
@enderror
</div>

</div>

<div class="d-flex justify-content-between mt-3">
<a href="{{ url('/') }}" class="btn btn-secondary btn-secondary-custom">
<i class="bi bi-arrow-left"></i> Kembali
</a>

<button type="submit" class="btn btn-primary-custom text-white">
<i class="bi bi-send-check"></i> Ajukan Peminjaman
</button>
</div>

</form>

</div>
</div>

</div>

@endsection