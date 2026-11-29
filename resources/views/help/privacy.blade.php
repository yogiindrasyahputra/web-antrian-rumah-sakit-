@extends('layouts.app')

@section('title', 'Privasi Data Antrian — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color">
        <div class="eyebrow">Privasi sejak awal</div>
        <h1>Data seperlunya. Batas yang jelas.</h1>
        <p>Sela dirancang untuk mengelola urutan layanan, bukan rekam medis. Halaman ini menjelaskan informasi yang dipakai dalam versi awal aplikasi.</p>
    </header>
    <div class="privacy-grid">
        <article class="privacy-card" data-reveal><span class="feature-icon">◌</span><h2>Data yang dikumpulkan</h2><p>Nama, nomor telepon, poli, nomor tiket, waktu pendaftaran, dan status antrian. Formulir tidak meminta diagnosis, hasil pemeriksaan, atau detail kesehatan.</p></article>
        <article class="privacy-card" data-reveal><span class="feature-icon">▣</span><h2>Perlindungan</h2><p>Nama dan telepon disimpan melalui encrypted cast Laravel menggunakan APP_KEY. Akses petugas dan admin memerlukan akun dengan peran yang dibatasi.</p></article>
        <article class="privacy-card" data-reveal><span class="feature-icon">◷</span><h2>Retensi 24 jam</h2><p>Tiket beserta identitasnya dihapus setelah melewati 24 jam. Scheduler Laravel harus berjalan agar penghapusan terjadwal aktif.</p></article>
        <article class="privacy-card" data-reveal><span class="feature-icon">!</span><h2>Belum untuk produksi</h2><p>Sebelum digunakan dengan pasien nyata, rumah sakit perlu meninjau HTTPS, pengelolaan kunci, kebijakan akses, cadangan, audit, dan kepatuhan yang berlaku.</p></article>
    </div>
    <div class="privacy-band privacy-band-bright" data-reveal><div><h2>Jangan masukkan informasi klinis.</h2><p>Versi ini belum terhubung ke sistem informasi rumah sakit. Gunakan hanya setelah pengelola menyetujui lingkungan dan prosedur operasionalnya.</p></div><a class="button" href="{{ route('queue.guide') }}">Kembali ke panduan</a></div>
</main>
@endsection
