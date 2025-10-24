@extends('template')

@section('content')
<!-- Hero Section -->
<div class="hero" style="
    background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                      url('{{ asset('images/fotbang.jpg') }}');
    background-size: cover;
    background-position: center;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
">
    <div class="text-center">
        <h1 class="fw-bold display-4">Selamat Datang di RSHP Universitas Airlangga</h1>
        <p class="lead mt-3">Pusat Layanan Kesehatan dan Pendidikan Kedokteran Hewan Terbaik di Indonesia</p>
        <a href="/layanan" class="btn btn-light btn-lg mt-4 shadow">Lihat Layanan</a>
    </div>
</div>

<!-- Konten Bawah -->
<div class="container mt-5 text-center">
    <h2 class="fw-bold text-primary mb-3">Pelayanan Profesional untuk Hewan Kesayangan Anda</h2>
    <p class="lead">RSHP Unair menyediakan layanan medis lengkap mulai dari konsultasi, rawat inap, hingga operasi besar dengan tenaga ahli berpengalaman.</p>
</div>
<div class="row mt-5">
    <div class="col-md-4 text-center">
        <i class="bi bi-heart-pulse-fill text-danger" style="font-size:3rem;"></i>
        <h4 class="mt-3">Pelayanan Medis</h4>
        <p>Pemeriksaan umum, vaksinasi, dan pengobatan dengan peralatan modern.</p>
    </div>
    <div class="col-md-4 text-center">
        <i class="bi bi-building-fill text-info" style="font-size:3rem;"></i>
        <h4 class="mt-3">Rawat Inap</h4>
        <p>Fasilitas nyaman dan pengawasan ketat oleh dokter hewan profesional.</p>
    </div>
    <div class="col-md-4 text-center">
        <i class="bi bi-mortarboard-fill text-success" style="font-size:3rem;"></i>
        <h4 class="mt-3">Pendidikan & Penelitian</h4>
        <p>Mendukung pembelajaran dan riset mahasiswa Fakultas Kedokteran Hewan.</p>
    </div>
</div>
@endsection
