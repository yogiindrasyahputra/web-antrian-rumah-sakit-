@extends('layouts.app')

@section('title', 'Panduan Pasien dan Petugas — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color">
        <div class="eyebrow">Panduan singkat</div>
        <h1>Langkah kecil, alur yang jelas.</h1>
        <p>Kenali perjalanan antrian sebelum mulai. Panduan ini membantu pasien, keluarga, dan petugas menggunakan setiap halaman sesuai perannya.</p>
    </header>
    <section class="guide-grid">
        <article class="guide-card" data-reveal><span class="guide-step">01</span><h2>Pasien memilih poli</h2><p>Buka direktori poli, periksa layanan yang aktif, lalu pilih poli yang sesuai dengan tujuan kunjungan.</p><a href="{{ route('queue.clinics') }}">Jelajahi daftar poli <span>→</span></a></article>
        <article class="guide-card" data-reveal><span class="guide-step">02</span><h2>Ambil dan simpan nomor</h2><p>Isi nama dan nomor telepon. Simpan kode tiket yang muncul; gunakan kode dan telepon untuk melihat status.</p><a href="{{ route('queue.create') }}">Buka pendaftaran online <span>→</span></a></article>
        <article class="guide-card" data-reveal><span class="guide-step">03</span><h2>Petugas melayani walk-in</h2><p>Petugas masuk ke panel, pilih halaman daftar langsung, lalu membuat tiket untuk pasien yang hadir di lokasi.</p><a href="{{ route('staff.register-walk-in.form') }}">Buka halaman walk-in <span>→</span></a></article>
        <article class="guide-card" data-reveal><span class="guide-step">04</span><h2>Ikuti panggilan</h2><p>Lihat layar ruang tunggu untuk nomor aktif dan loket. Saat dipanggil, ikuti arahan petugas di poli.</p><a href="{{ route('queue.display') }}">Lihat layar antrian <span>→</span></a></article>
    </section>
    <section class="guide-callout" data-reveal><div class="guide-orb">✦</div><div><h2>Petugas dan admin punya area tersendiri.</h2><p>Panel internal memerlukan akun. Petugas mengelola antrian, sedangkan admin mengatur poli dan akun pengguna. Untuk akun pertama, administrator sistem membuatnya melalui perintah Artisan—tidak ada kata sandi bawaan.</p><a class="button" href="{{ route('login') }}">Masuk sebagai petugas <span>↗</span></a></div></section>
</main>
@endsection
