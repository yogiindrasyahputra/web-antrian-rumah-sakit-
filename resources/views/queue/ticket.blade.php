@extends('layouts.app')

@section('title', 'Tiket Antrian ' . $ticket->ticket_code . ' — Sela')

@section('content')
<main class="container">
    <header class="page-heading" style="text-align:center">
        <div class="eyebrow">Tiket berhasil dibuat</div>
        <h1>Satu langkah lebih dekat.</h1>
        <p style="margin-inline:auto">Simpan nomor ini. Anda dapat kembali mengecek status dengan nomor tiket dan nomor telepon yang didaftarkan.</p>
    </header>
    <section class="ticket-card">
        <span class="status-pill {{ $ticket->status === 'called' ? 'called' : '' }}">
            {{ $ticket->status === 'called' ? 'Sedang dipanggil' : 'Menunggu giliran' }}
        </span>
        <div class="ticket-code">{{ $ticket->ticket_code }}</div>
        <p>{{ $ticket->clinic->name }} · {{ $ticket->visit_date->format('d/m/Y') }}</p>
        <div class="ticket-meta">
            <div><small>Nomor urut</small><strong>{{ $ticket->queue_number }}</strong></div>
            <div><small>Perkiraan tunggu</small><strong>{{ $estimatedWait ? $estimatedWait . ' menit' : 'Segera' }}</strong></div>
            <div><small>Poli</small><strong>{{ $ticket->clinic->name }}</strong></div>
        </div>
        <p class="form-footnote">Nomor ini tidak menggantikan instruksi petugas. Silakan ikuti panggilan di layar rumah sakit dan pastikan Anda berada di area layanan yang tepat.</p>
        <a class="button" href="{{ route('queue.status.form') }}">Cek status tiket</a>
        <a class="button button-quiet" href="{{ route('queue.display') }}">Lihat layar antrian</a>
    </section>
</main>
@endsection
