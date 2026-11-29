@extends('layouts.app')

@section('title', 'Laporan Harian — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color report-heading">
        <div class="eyebrow">Area petugas · laporan hari ini</div>
        <h1>Gambaran layanan, satu halaman.</h1>
        <p>Ringkasan ini membantu tim melihat arus antrian hari ini per poli. Angka bukan evaluasi klinis; gunakan sebagai informasi operasional.</p>
    </header>
    <section class="stats-grid report-stats">
        <div class="stat-card" data-reveal><span>Total tiket hari ini</span><strong data-count-value="{{ $stats['total'] }}">{{ $stats['total'] }}</strong></div>
        <div class="stat-card" data-reveal><span>Menunggu</span><strong data-count-value="{{ $stats['waiting'] }}">{{ $stats['waiting'] }}</strong></div>
        <div class="stat-card" data-reveal><span>Dipanggil aktif</span><strong data-count-value="{{ $stats['called'] }}">{{ $stats['called'] }}</strong></div>
        <div class="stat-card" data-reveal><span>Selesai dilayani</span><strong data-count-value="{{ $stats['completed'] }}">{{ $stats['completed'] }}</strong></div>
    </section>
    <section class="report-list">
        @foreach ($clinics as $clinic)
            @php($clinicTotal = $clinic->waiting_count + $clinic->called_count + $clinic->completed_count + $clinic->skipped_count)
            <article class="report-card" data-reveal>
                <div class="report-card-head"><div><span class="report-kicker">{{ $clinic->queue_prefix }}</span><h2>{{ $clinic->name }}</h2></div><strong>{{ $clinicTotal }} <small>tiket</small></strong></div>
                <div class="report-bar" aria-label="Perbandingan tiket"><span class="bar-waiting" style="--bar: {{ $clinicTotal ? ($clinic->waiting_count / $clinicTotal * 100) : 0 }}%"></span><span class="bar-called" style="--bar: {{ $clinicTotal ? ($clinic->called_count / $clinicTotal * 100) : 0 }}%"></span><span class="bar-completed" style="--bar: {{ $clinicTotal ? ($clinic->completed_count / $clinicTotal * 100) : 0 }}%"></span><span class="bar-skipped" style="--bar: {{ $clinicTotal ? ($clinic->skipped_count / $clinicTotal * 100) : 0 }}%"></span></div>
                <div class="report-breakdown"><span><i class="dot-waiting"></i>Menunggu <b>{{ $clinic->waiting_count }}</b></span><span><i class="dot-called"></i>Dipanggil <b>{{ $clinic->called_count }}</b></span><span><i class="dot-completed"></i>Selesai <b>{{ $clinic->completed_count }}</b></span><span><i class="dot-skipped"></i>Dilewati <b>{{ $clinic->skipped_count }}</b></span></div>
            </article>
        @endforeach
    </section>
    <div class="report-footer"><p>Data identitas tiket yang lebih tua dari 24 jam dibersihkan melalui scheduler. Laporan ini hanya menampilkan data hari ini.</p><a class="button button-light" href="{{ route('staff.dashboard') }}">Kembali ke panel <span>↗</span></a></div>
</main>
@endsection
