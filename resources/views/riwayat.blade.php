@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')

<style>
    /* BACKGROUND */
    .history-bg {
        position: relative;
        padding: 50px 35px;
        background: linear-gradient(135deg, #f0fdfa, #f8fafc);
        border-radius: 22px;
        overflow: hidden;
    }

    /* DECORATION */
    .history-bg::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(6,182,212,0.12), transparent);
        top: -80px;
        left: -80px;
        border-radius: 50%;
        filter: blur(50px);
    }

    .history-bg::after {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(16,185,129,0.12), transparent);
        bottom: -80px;
        right: -80px;
        border-radius: 50%;
        filter: blur(50px);
    }

    /* ANIMATION */
    .fade-in {
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* TITLE */
    .page-title {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #0f172a;
    }

    /* CARD */
    .card-modern {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    }

    /* TABLE */
    .table-modern {
        width: 100%;
        font-size: 14px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .table-modern thead {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
    }

    .table-modern th {
        padding: 12px;
        font-weight: 500;
        text-align: center;
    }

    .table-modern td {
        padding: 12px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-modern tbody tr {
        transition: 0.2s;
    }

    .table-modern tbody tr:hover {
        background: #f8fafc;
    }

    /* BUTTON PRINT */
    .btn-print {
        background: linear-gradient(135deg, #06b6d4, #0891b2);
        color: white;
        border: none;
        padding: 7px 14px;
        border-radius: 10px;
        font-size: 13px;
        transition: 0.3s;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    /* SMALL TEXT */
    .text-small {
        font-size: 13px;
    }
</style>

<div class="history-bg fade-in">

    <!-- TITLE -->
    <h3 class="page-title">
        Riwayat Peminjaman Kendaraan
    </h3>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD -->
    <div class="card card-modern">
        <div class="card-body p-4">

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
                                <th>Tanggal</th>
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
                                        <div class="text-muted text-small">
                                            {{ $pinjam->kendaraan->nopol }}
                                        </div>
                                    </td>

                                    <td>{{ $pinjam->jabatan }}</td>

                                    <td class="text-small">
                                        {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                        <br>
                                        s/d
                                        <br>
                                        {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
                                    </td>

                                    <td class="text-small">
                                        {{ $pinjam->keperluan }}
                                    </td>

                                    <td class="text-small">
                                        {{ $pinjam->created_at->format('d M Y H:i') }}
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