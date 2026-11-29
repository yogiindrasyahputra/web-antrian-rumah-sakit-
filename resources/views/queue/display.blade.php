@extends('layouts.app')

@section('title', 'Layar Antrian Rumah Sakit — Sela')

@section('content')
<main class="display-page" data-display-page data-updates-url="{{ route('queue.display.updates') }}" data-poll-seconds="5">
    <header class="display-top">
        <div><a class="brand" href="{{ route('home') }}">sela<span>.</span></a><p>Informasi panggilan antrian rumah sakit</p></div>
        <div class="display-tools">
            <div class="display-clock" data-live-clock></div>
            <button class="display-audio-toggle" type="button" data-display-audio-toggle aria-pressed="false">
                <span aria-hidden="true">♪</span>
                <span data-display-audio-label>Aktifkan suara panggilan</span>
            </button>
            <span class="display-audio-status" data-display-audio-status aria-live="polite">Suara belum aktif</span>
            <span class="display-connection" data-display-connection role="status">Menghubungkan papan...</span>
        </div>
    </header>
    <section class="display-clinics" aria-label="Jumlah antrian yang menunggu" data-display-clinics>
        @foreach ($clinics as $clinic)
            <div class="display-clinic"><span>{{ $clinic->name }}</span><strong>{{ $clinic->waiting_count }} <small>menunggu</small></strong></div>
        @endforeach
    </section>
    <div class="display-grid">
        <section class="display-section">
            <h2>Nomor dipanggil · silakan menuju loket</h2>
            <div data-now-serving>
                @forelse ($nowServing as $ticket)
                    <div class="display-ticket" data-call-key="{{ $ticket->id }}:{{ $ticket->called_at?->getTimestamp() ?? $ticket->updated_at->getTimestamp() }}">
                        <div><strong>{{ $ticket->ticket_code }}</strong><span>{{ $ticket->clinic->name }}</span></div>
                        <small>{{ $ticket->counter ?: 'Loket 1' }}</small>
                    </div>
                @empty
                    <div class="display-empty">Belum ada panggilan aktif. Mohon menunggu nomor Anda.</div>
                @endforelse
            </div>
        </section>
        <section class="display-section">
            <h2>Antrian berikutnya</h2>
            <div data-up-next>
                @forelse ($upNext as $ticket)
                    <div class="display-ticket"><div><strong>{{ $ticket->ticket_code }}</strong><span>{{ $ticket->clinic->name }}</span></div><small>Menunggu</small></div>
                @empty
                    <div class="display-empty">Belum ada antrian berikutnya.</div>
                @endforelse
            </div>
        </section>
    </div>
    <footer style="max-width:1400px;margin:20px auto;color:#92b3a5;font-size:.82rem">Papan diperbarui otomatis setiap 5 detik · Aktifkan suara panggilan pada perangkat layar untuk mendengar nomor dan loket.</footer>
</main>
@endsection
