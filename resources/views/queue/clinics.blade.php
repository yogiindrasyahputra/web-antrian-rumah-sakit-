@extends('layouts.app')

@section('title', 'Direktori Poli — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color">
        <div class="eyebrow"><span class="live-dot"></span> Direktori layanan</div>
        <h1>Mulai dari poli yang tepat.</h1>
        <p>Setiap poli memiliki jalur nomor tersendiri. Lihat layanan yang sedang aktif, perkiraan durasi, dan jumlah antrian sebelum Anda mengambil tiket.</p>
    </header>
    <section class="clinic-grid clinic-grid-page">
        @forelse ($clinics as $clinic)
            <article class="clinic-card feature-page-card clinic-card--{{ strtolower($clinic->queue_prefix) }}" data-reveal>
                <span class="feature-icon">✚</span>
                <strong>{{ $clinic->name }}</strong>
                <p>{{ $clinic->description }}</p>
                <div class="clinic-meta"><small>{{ $clinic->waiting_count }} pasien menunggu</small><small>±{{ $clinic->service_minutes }} menit/layanan</small></div>
                <a class="button button-small" href="{{ route('queue.create', ['clinic_id' => $clinic->id]) }}">Pilih poli <span>→</span></a>
            </article>
        @empty
            <div class="empty-note">Belum ada poli aktif. Silakan hubungi petugas rumah sakit.</div>
        @endforelse
    </section>
    <section class="feature-note-panel" data-reveal>
        <img src="{{ asset('images/quiet-corner.svg') }}" alt="">
        <div><div class="eyebrow">Belum yakin memilih?</div><h2>Petugas siap membantu.</h2><p>Pilih poli sesuai tujuan kunjungan Anda. Jika masih ragu, tanyakan kepada petugas pendaftaran sebelum mengambil nomor agar Anda tidak perlu mengulang proses.</p></div>
    </section>
</main>
@endsection
