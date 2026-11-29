@extends('layouts.app')

@section('title', 'Cek Status Antrian — Sela')

@section('content')
<main class="container status-page">
    <header class="page-heading status-page-heading">
        <div class="eyebrow">Pantau dengan tenang</div>
        <h1>Cek status antrian</h1>
        <p>Masukkan kode tiket dan nomor telepon terdaftar untuk melihat status. Data ini membantu melindungi tiket Anda.</p>
    </header>
    <div class="story-grid status-layout">
        <form class="form-shell" method="post" action="{{ route('queue.status') }}">
            @csrf
            <div class="status-form-heading">
                <div class="eyebrow">Verifikasi tiket</div>
                <h2>Temukan tiket Anda</h2>
                <p>Gunakan kode tiket dan nomor telepon yang terdaftar.</p>
            </div>
            <div class="field">
                <label for="ticket_code">Nomor tiket</label>
                <input id="ticket_code" name="ticket_code" type="text" value="{{ old('ticket_code') }}" maxlength="24" placeholder="Contoh: UMU-261113-001" required>
            </div>
            <div class="field">
                <label for="patient_phone">Nomor telepon terdaftar</label>
                <input id="patient_phone" name="patient_phone" type="tel" autocomplete="tel" required>
            </div>
            @error('lookup')<p class="error-text">{{ $message }}</p>@enderror
            <button class="button" type="submit">Lihat status tiket</button>
            <p class="form-footnote">Tiket berlaku 24 jam sejak dibuat. Butuh bantuan? Tanyakan kepada petugas.</p>
        </form>
        <div class="status-ticket-stage" aria-live="polite">
            <span class="status-ticket-decor status-ticket-decor-plus" aria-hidden="true">+</span>
            <article class="status-ticket-card {{ isset($ticket) ? 'has-ticket' : 'is-empty' }}" aria-label="Tiket antrian">
                <div class="status-ticket-grip" aria-hidden="true"></div>
                <div class="status-ticket-code-box">
                    <span class="status-ticket-label">Nomor antrian</span>
                    <strong class="status-ticket-number">
                        @isset($ticket)
                            {{ $ticket->ticket_code }}
                        @else
                            Cari tiket
                        @endisset
                    </strong>
                </div>
                @isset($ticket)
                    <div class="status-ticket-bottom">
                        <span class="status-pill status-{{ $ticket->status }}">
                            @switch($ticket->status)
                                @case('waiting') Menunggu giliran @break
                                @case('called') Sedang dipanggil @break
                                @case('completed') Layanan selesai @break
                                @case('skipped') Perlu konfirmasi @break
                            @endswitch
                        </span>
                        <span class="status-ticket-order">No. {{ $ticket->queue_number }}</span>
                    </div>
                    <div class="status-ticket-details">
                        <div><small>Poli</small><strong>{{ $ticket->clinic->name }}</strong></div>
                        <div><small>Tanggal</small><strong>{{ $ticket->visit_date->format('d/m/Y') }}</strong></div>
                    </div>
                    @if ($ticket->status === 'waiting')
                        <p class="status-ticket-message">Perkiraan waktu tunggu: <strong>{{ $estimatedWait ? $estimatedWait . ' menit' : 'giliran berikutnya' }}</strong>.</p>
                    @elseif ($ticket->status === 'called')
                        <p class="status-ticket-message">Silakan menuju {{ $ticket->counter ?: 'loket yang diumumkan' }}.</p>
                    @else
                        <p class="status-ticket-message">Untuk informasi berikutnya, silakan hubungi petugas di poli.</p>
                    @endif
                    <a class="button button-light status-ticket-action" href="{{ route('queue.display') }}">Buka layar antrian</a>
                @else
                    <div class="status-ticket-bottom">
                        <span class="status-pill status-unverified">Belum dicek</span>
                        <span class="status-ticket-order">Perlu verifikasi</span>
                    </div>
                    <p class="status-ticket-message">Masukkan nomor tiket dan telepon terdaftar untuk melihat tiket Anda.</p>
                @endisset
            </article>
        </div>
    </div>
</main>
@endsection
