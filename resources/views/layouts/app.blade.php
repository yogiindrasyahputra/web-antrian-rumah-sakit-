<!doctype html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#111c2c">
    <title>@yield('title', 'Sela — Antrian Rumah Sakit')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@if (request()->routeIs('home')) home-page @elseif (request()->routeIs('admin.users.*')) users-admin-body @endif">
    <header class="site-header">
        <div class="brand-group">
            <div class="brand brand-static">
                <img src="{{ asset('images/sela-logo.jpg') }}" alt="" width="48" height="48">
                <span class="brand-name"><strong class="brand-service-name">Layanan Kesehatan</strong></span>
            </div>
        </div>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a class="home-link nav-link" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
            <a class="nav-link" href="{{ route('queue.clinics') }}" @if (request()->routeIs('queue.clinics')) aria-current="page" @endif>Daftar poli</a>
            <a class="nav-link" href="{{ route('queue.estimates') }}" @if (request()->routeIs('queue.estimates')) aria-current="page" @endif>Estimasi</a>
            <a class="nav-link" href="{{ route('queue.display') }}" @if (request()->routeIs('queue.display')) aria-current="page" @endif>Layar antrian</a>
            <a class="nav-link" href="{{ route('queue.guide') }}" @if (request()->routeIs('queue.guide')) aria-current="page" @endif>Panduan</a>
            @auth
                <a class="nav-link" href="{{ route('staff.dashboard') }}" @if (request()->routeIs('staff.dashboard')) aria-current="page" @endif>Panel petugas</a>
                <a class="nav-link" href="{{ route('staff.search') }}" @if (request()->routeIs('staff.search')) aria-current="page" @endif>Cari tiket</a>
                <a class="nav-link" href="{{ route('staff.report') }}" @if (request()->routeIs('staff.report')) aria-current="page" @endif>Laporan</a>
                @if (auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('admin.clinics.index') }}" @if (request()->routeIs('admin.clinics.*')) aria-current="page" @endif>Kelola poli</a>
                    <a class="nav-link" href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>Pengguna</a>
                @endif
            @else
                <a class="nav-link" href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Masuk petugas</a>
            @endauth
        </nav>
        <div class="nav-actions">
            @auth
                <form method="post" action="{{ route('staff.logout') }}">@csrf<button class="button button-light button-small" type="submit">Keluar</button></form>
            @else
                <a class="button button-light button-small" href="{{ route('queue.status.form') }}">Cek nomor</a>
            @endauth
            <a class="button button-small" href="{{ route('queue.create') }}">Ambil antrian <span aria-hidden="true">↗</span></a>
        </div>
        <button class="menu-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
    </header>

    @if (session('success'))
        <div class="container alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if (session('notice'))
        <div class="container alert alert-notice" role="status">{{ session('notice') }}</div>
    @endif
    @if ($errors->any())
        <div class="container alert alert-error" role="alert">
            <strong>Mohon periksa kembali:</strong>
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <a class="brand" href="{{ route('home') }}" aria-label="Sela, halaman utama">
                    <img src="{{ asset('images/sela-logo.jpg') }}" alt="Logo Sela" width="48" height="48">
                </a>
                <p class="footer-copy">Waktu tunggu yang lebih tertata dimulai dari informasi yang jelas. Sela membantu pasien dan petugas bergerak dengan ritme yang lebih nyaman.</p>
            </div>
            <div class="footer-links">
                <a href="{{ route('queue.create') }}">Ambil nomor</a>
                <a href="{{ route('queue.clinics') }}">Daftar poli</a>
                <a href="{{ route('queue.guide') }}">Panduan</a>
                <a href="{{ route('queue.display') }}">Layar antrian</a>
                <a href="{{ route('queue.status.form') }}">Cek status</a>
                <a href="{{ route('queue.privacy') }}">Privasi</a>
                <a href="{{ route('login') }}">Petugas</a>
            </div>
        </div>
    </footer>
</body>
</html>
