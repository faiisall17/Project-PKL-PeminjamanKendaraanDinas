@extends('layouts.app')

@section('title', 'Form Peminjaman')

@section('content')

<style>
    /* ANIMATION */
    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* CARD */
    .card-modern {
        border: none;
        border-radius: 20px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.06);
        transition: 0.3s;
    }

    .card-modern:hover {
        box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    }

    /* INPUT */
    .form-control,
    .form-select {
        border-radius: 12px;
        padding: 11px;
        border: 1px solid #e5e7eb;
        transition: 0.2s;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #06b6d4;
        box-shadow: 0 0 0 2px rgba(6,182,212,0.15);
    }

    .input-group-text {
        background: #f8fafc;
        border-radius: 12px 0 0 12px;
        border: 1px solid #e5e7eb;
    }

    /* TITLE */
    .form-title {
        font-weight: 600;
        font-size: 24px;
        margin-bottom: 20px;
        color: #0f172a;
    }

    /* BUTTON */
    .btn-primary-custom {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        border: none;
        border-radius: 12px;
        padding: 10px 22px;
        transition: 0.3s;
    }

    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .btn-secondary-custom {
        border-radius: 12px;
        padding: 10px 18px;
    }

    /* ALERT */
    .alert {
        border-radius: 12px;
    }
</style>

<div class="fade-in">

    <!-- TITLE -->
    <h3 class="form-title">
        Form Peminjaman Kendaraan Dinas
    </h3>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- ERROR -->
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

    <!-- FORM CARD -->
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
                                   placeholder="Masukkan NIP">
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

                    <!-- Nomor Surat -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control"
                               placeholder="Contoh: 000.2.3.3" required>
                    </div>

                    <!-- Kode Dinas -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kode Dinas</label>
                        <input type="text" name="kode_dinas" class="form-control"
                               placeholder="Contoh: DKP-3" required>
                    </div>

                    <!-- Tahun -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tahun</label>
                        <input type="number" name="tahun" class="form-control"
                               value="{{ date('Y') }}" required>
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Pinjam</label>
                        <input type="date"
                               name="tanggal_pinjam"
                               class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                               value="{{ old('tanggal_pinjam') }}">
                        @error('tanggal_pinjam')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Kembali</label>
                        <input type="date"
                               name="tanggal_kembali"
                               class="form-control @error('tanggal_kembali') is-invalid @enderror"
                               value="{{ old('tanggal_kembali') }}">
                        @error('tanggal_kembali')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Keperluan -->
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Keperluan</label>
                        <textarea name="keperluan"
                                  class="form-control @error('keperluan') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Jelaskan keperluan">{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ url('/') }}" class="btn btn-secondary btn-secondary-custom">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary-custom text-white">
                        <i class="bi bi-send-check"></i> Ajukan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection