@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    /* BACKGROUND */
    .dashboard-bg {
        position: relative;
        padding: 60px 40px;
        background: linear-gradient(135deg, #f0fdfa, #f8fafc);
        border-radius: 24px;
        overflow: hidden;
    }

    /* SOFT DECORATION */
    .dashboard-bg::before {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(6,182,212,0.15), transparent);
        top: -80px;
        left: -80px;
        border-radius: 50%;
        filter: blur(50px);
    }

    .dashboard-bg::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(16,185,129,0.15), transparent);
        bottom: -80px;
        right: -80px;
        border-radius: 50%;
        filter: blur(50px);
    }

    /* ANIMATION */
    .fade-in {
        animation: fadeIn 0.7s ease;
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

    /* LOGO */
    .logo {
        width: 100px;
        display: block;
        margin: 0 auto 15px;
    }

    /* TITLE */
    .page-title {
        font-weight: 600;
        font-size: 26px;
        text-align: center;
        line-height: 1.4;
    }

    /* SUBTITLE */
    .subtitle {
        text-align: center;
        color: #6b7280;
        margin-top: 6px;
        font-weight: 500;
    }

    /* STAT CARD */
    .stat-card {
        border-radius: 18px;
        padding: 25px;
        color: white;
        background: linear-gradient(135deg, #06b6d4, #22d3ee);
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }

    /* ICON */
    .stat-icon {
        font-size: 28px;
        position: absolute;
        top: 15px;
        right: 18px;
        opacity: 0.25;
    }

    /* TEXT */
    .stat-card h4 {
        font-size: 28px;
        margin: 0;
        font-weight: 600;
    }

    .stat-card p {
        margin: 0;
        opacity: 0.9;
    }

    /* CARD INFO */
    .card-modern {
        border: none;
        border-radius: 20px;
        background: white;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .card-modern:hover {
        transform: translateY(-4px);
    }

    /* LIST */
    ol {
        padding-left: 18px;
    }

    ol li {
        margin-bottom: 10px;
        line-height: 1.6;
    }
</style>

<div class="dashboard-bg fade-in">

    <!-- LOGO -->
    <img src="{{ asset('storage/asset/logo.png') }}" class="logo">

    <!-- TITLE -->
    <h3 class="page-title">
        DINAS KETAHANAN PANGAN, PERTANIAN DAN PERIKANAN  
        KOTA TASIKMALAYA
    </h3>

    <p class="subtitle">
        Sistem Peminjaman Kendaraan Dinas
    </p>

    <!-- STATISTIK -->
    <div class="row mt-5">

        <div class="col-md-4 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-truck stat-icon"></i>
                <p>Total Kendaraan</p>
                <h4>{{ $total_kendaraan ?? 0 }}</h4>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-check-circle stat-icon"></i>
                <p>Kendaraan Tersedia</p>
                <h4>{{ $kendaraan_tersedia ?? 0 }}</h4>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card text-center">
                <i class="bi bi-clock-history stat-icon"></i>
                <p>Riwayat Peminjaman</p>
                <h4>{{ $total_peminjaman ?? 0 }}</h4>
            </div>
        </div>

    </div>

    <!-- INFORMASI -->
    <div class="row justify-content-center mt-5">
        <div class="col-lg-10">

            <div class="card card-modern">
                <div class="card-body p-4">

                    <h4 class="text-info fw-semibold text-center mb-4">
                        Tata Cara Peminjaman Kendaraan
                    </h4>

                    <ol class="text-secondary">
                        <li>Isi formulir peminjaman kendaraan dinas dengan lengkap.</li>
                        <li>Pilih kendaraan yang tersedia dan tentukan jadwal peminjaman.</li>
                        <li>Setelah tersimpan, kendaraan dapat digunakan sesuai jadwal.</li>
                        <li>Kembalikan kendaraan tepat waktu setelah digunakan.</li>
                    </ol>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection