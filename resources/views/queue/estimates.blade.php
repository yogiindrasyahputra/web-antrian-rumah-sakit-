@extends('layouts.app')

@section('title', 'Estimasi Antrian — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color">
        <div class="eyebrow"><span class="live-dot"></span> Perkiraan yang membantu</div>
        <h1>Waktu tunggu, lebih terlihat.</h1>
        <p>Angka berikut adalah estimasi, bukan janji waktu. Perkiraan dihitung dari jumlah antrian yang masih menunggu dikalikan durasi layanan rata-rata setiap poli.</p>
    </header>
    <section class="estimate-grid">
        @foreach ($clinics as $clinic)
            @php($minutes = $clinic->waiting_count * $clinic->service_minutes)
            <article class="estimate-card" data-reveal>
                <div class="estimate-card-top"><span class="feature-icon">◷</span><span class="estimate-live">LIVE</span></div>
                <h2>{{ $clinic->name }}</h2>
                <p>{{ $clinic->waiting_count }} antrian aktif di depan loket ini.</p>
                <div class="estimate-value"><span data-count-value="{{ $minutes }}">{{ $minutes }}</span><small>menit</small></div>
                <div class="estimate-track"><span style="--bar-width: {{ min(100, max(8, $clinic->waiting_count * 9)) }}%"></span></div>
                <small class="small-muted">Sekitar {{ $clinic->service_minutes }} menit untuk tiap layanan</small>
                <a class="button button-light button-small" href="{{ route('queue.create', ['clinic_id' => $clinic->id]) }}">Ambil nomor <span>↗</span></a>
            </article>
        @endforeach
    </section>
    <p class="form-footnote estimate-disclaimer">Waktu pelayanan bisa berubah karena kebutuhan pasien, prioritas medis, dan kesiapan tenaga kesehatan. Untuk kondisi darurat, segera hubungi petugas—jangan menunggu nomor antrian.</p>
</main>
@endsection
