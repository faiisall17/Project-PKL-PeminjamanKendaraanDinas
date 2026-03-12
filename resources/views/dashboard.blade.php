@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>

/* BACKGROUND */
.dashboard-bg{
position:relative;
padding:70px 40px;
background:linear-gradient(135deg,#eef7f2,#f8fbf9);
border-radius:28px;
overflow:hidden;
}

/* WAVE */
.dashboard-bg::before{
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

.dashboard-bg::after{
content:"";
position:absolute;
top:0;
right:0;
width:100%;
height:200px;
background:url("https://svgshare.com/i/12hB.svg");
background-size:cover;
opacity:0.15;
}

/* BLUR */
.bg-circle{
position:absolute;
width:320px;
height:320px;
background:radial-gradient(circle,rgba(37,99,235,0.15),transparent);
border-radius:50%;
top:-100px;
left:-100px;
filter:blur(45px);
}

.bg-circle2{
position:absolute;
width:280px;
height:280px;
background:radial-gradient(circle,rgba(16,185,129,0.15),transparent);
border-radius:50%;
bottom:-100px;
right:-100px;
filter:blur(45px);
}

/* ANIMATION PAGE */
.fade-in{
animation:fadeIn .8s ease;
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}

/* TITLE */
.page-title{
font-weight:600;
font-size:28px;
text-align:center;
line-height:1.4;
}

/* LOGO */
.logo{
width:110px;
display:block;
margin:auto;
margin-bottom:15px;
}

/* CARD */
.card-modern{
border:none;
border-radius:22px;
background:white;
box-shadow:0 20px 60px rgba(0,0,0,0.08);
transition:0.4s;
}

.card-modern:hover{
transform:translateY(-8px) scale(1.01);
box-shadow:0 30px 80px rgba(0,0,0,0.15);
}

/* STAT CARD */
.stat-card{
border-radius:18px;
padding:28px;
color:white;
font-weight:500;
background:linear-gradient(135deg,#06b6d4,#22d3ee);
position:relative;
overflow:hidden;
transition:0.35s;
animation:cardFade .8s ease;
}

/* ICON */
.stat-icon{
font-size:30px;
position:absolute;
top:18px;
right:20px;
opacity:0.3;
}

/* HOVER EFFECT */
.stat-card:hover{
transform:translateY(-6px) scale(1.03);
box-shadow:0 15px 40px rgba(0,0,0,0.2);
}

/* TEXT */
.stat-card h4{
font-size:30px;
margin:0;
font-weight:600;
}

.stat-card p{
margin:0;
opacity:0.9;
}

/* CARD ANIMATION */
@keyframes cardFade{
from{
opacity:0;
transform:translateY(30px) scale(0.95);
}
to{
opacity:1;
transform:translateY(0) scale(1);
}
}

/* BUTTON */
.btn-action{
padding:12px 22px;
border-radius:12px;
font-weight:500;
}
                  
</style>


<div class="dashboard-bg fade-in">

 <div class="bg-circle"></div>
 <div class="bg-circle2"></div>

<!-- LOGO -->
<img src="{{ asset('storage/asset/logo.png') }}" class="logo">

<h3 class="page-title">
DINAS KETAHANAN PANGAN, PERTANIAN DAN PERIKANAN  
KOTA TASIKMALAYA
</h3>

<p class="text-center text-muted mt-2 fw-bold">
Selamat datang di Sistem Peminjaman Kendaraan Dinas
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



<div class="row justify-content-center mt-5">

   <div class="col-lg-10">

   <div class="card card-modern">

   <div class="card-body p-4">

   <h4 class="text-success fw-semibold text-center mb-4">
Tata Cara Peminjaman Kendaraan
   </h4>

    <ol class="text-secondary">

    <li>
Isi formulir peminjaman kendaraan dinas dengan lengkap.
    </li>

    <li>
Pilih kendaraan yang tersedia serta tentukan tanggal peminjaman dan pengembalian.
    </li>

   <li>
Setelah data tersimpan, kendaraan dapat digunakan sesuai jadwal.
    </li>

     <li>
Setelah selesai digunakan kendaraan wajib dikembalikan tepat waktu.
     </li>

  </ol>

</div>

</div>

</div>

</div>

</div>

@endsection