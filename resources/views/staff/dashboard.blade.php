@extends('layouts.app')

@section('title', 'Panel Petugas — Sela')

@section('content')
<main class="container dashboard-wrap">
    <header class="dashboard-head">
        <div><div class="eyebrow">Panel pelayanan</div><h1>Selamat bertugas, {{ auth()->user()->name }}.</h1><p>Kelola alur hari ini dengan jelas. Data identitas akan dihapus otomatis setelah 24 jam.</p></div>
        @if (auth()->user()->role === 'admin')
            <div class="nav-actions"><a class="button button-light button-small" href="{{ route('admin.clinics.index') }}">Kelola poli</a><a class="button button-light button-small" href="{{ route('admin.users.index') }}">Kelola pengguna</a></div>
        @endif
    </header>

    <nav class="dashboard-shortcuts" aria-label="Halaman kerja petugas">
        <a href="{{ route('staff.register-walk-in.form') }}"><span>＋</span><strong>Daftar walk-in</strong><small>Buat tiket untuk pasien di lokasi</small></a>
        <a href="{{ route('staff.search') }}"><span>⌕</span><strong>Cari tiket</strong><small>Temukan nomor dalam antrian hari ini</small></a>
        <a href="{{ route('staff.report') }}"><span>▤</span><strong>Laporan harian</strong><small>Lihat ringkasan setiap poli</small></a>
    </nav>

    <section class="stats-grid" aria-label="Ringkasan antrian">
        <div class="stat-card"><span>Menunggu</span><strong>{{ $stats['waiting'] }}</strong></div>
        <div class="stat-card"><span>Sedang dipanggil</span><strong>{{ $stats['called'] }}</strong></div>
        <div class="stat-card"><span>Selesai</span><strong>{{ $stats['completed'] }}</strong></div>
        <div class="stat-card"><span>Dilewati</span><strong>{{ $stats['skipped'] }}</strong></div>
    </section>

    <section class="dashboard-panel">
        <h2>Panggil antrian berikutnya</h2>
        <form class="next-call-form" method="post" action="{{ route('staff.call-next') }}">
            @csrf
            <div class="field"><label for="next_clinic">Poli</label><select id="next_clinic" name="clinic_id" required><option value="">Pilih poli</option>@foreach ($clinics->where('is_active', true) as $clinic)<option value="{{ $clinic->id }}" @selected($selectedClinic == $clinic->id)>{{ $clinic->name }}</option>@endforeach</select></div>
            <div class="field"><label for="counter">Loket / ruang</label><input id="counter" name="counter" type="text" maxlength="40" placeholder="Loket 1"></div>
            <button class="button" type="submit">Panggil berikutnya</button>
        </form>
    </section>

    <section class="dashboard-panel">
        <h2>Daftar antrian terbaru</h2>
        <form class="filter-row" method="get" action="{{ route('staff.dashboard') }}">
            <div class="field"><label for="filter_clinic">Poli</label><select id="filter_clinic" name="clinic_id"><option value="">Semua poli</option>@foreach ($clinics as $clinic)<option value="{{ $clinic->id }}" @selected($selectedClinic == $clinic->id)>{{ $clinic->name }}</option>@endforeach</select></div>
            <div class="field"><label for="filter_status">Status</label><select id="filter_status" name="status"><option value="">Semua status</option><option value="waiting" @selected($selectedStatus === 'waiting')>Menunggu</option><option value="called" @selected($selectedStatus === 'called')>Dipanggil</option><option value="completed" @selected($selectedStatus === 'completed')>Selesai</option><option value="skipped" @selected($selectedStatus === 'skipped')>Dilewati</option></select></div>
            <div class="field"><label for="search_ticket">Cari nomor tiket</label><input id="search_ticket" name="q" value="{{ $search }}" placeholder="Mis. UMU-261113"></div>
            <button class="button button-light" type="submit">Terapkan</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor</th><th>Pasien</th><th>Poli</th><th>Status</th><th>Loket</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td><strong>{{ $ticket->ticket_code }}</strong></td>
                        <td>{{ $ticket->patient_name }}</td>
                        <td>{{ $ticket->clinic->name }}</td>
                        <td><span class="badge badge-{{ $ticket->status }}">{{ match($ticket->status) { 'waiting' => 'Menunggu', 'called' => 'Dipanggil', 'completed' => 'Selesai', default => 'Dilewati' } }}</span></td>
                        <td>{{ $ticket->counter ?: '—' }}</td>
                        <td><div class="table-actions">
                            @if ($ticket->status === 'waiting')
                                <form method="post" action="{{ route('staff.call', $ticket) }}">@csrf<button class="button button-mini" type="submit">Panggil</button></form>
                                <form method="post" action="{{ route('staff.skip', $ticket) }}">@csrf<button class="button button-mini button-light" type="submit">Lewati</button></form>
                            @elseif ($ticket->status === 'called')
                                <form method="post" action="{{ route('staff.recall', $ticket) }}">@csrf<button class="button button-mini button-light" type="submit">Panggil ulang</button></form>
                                <form method="post" action="{{ route('staff.complete', $ticket) }}">@csrf<button class="button button-mini" type="submit">Selesai</button></form>
                                <form method="post" action="{{ route('staff.skip', $ticket) }}">@csrf<button class="button button-mini button-light" type="submit">Lewati</button></form>
                            @else
                                <span class="small-muted">Tidak ada aksi</span>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-note">Belum ada antrian yang sesuai filter. Pendaftaran baru akan muncul di sini.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $tickets->links() }}</div>
    </section>
</main>
@endsection
