@extends('layouts.app')

@section('title', 'Pencarian Tiket — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color">
        <div class="eyebrow">Area petugas · pencarian</div>
        <h1>Temukan nomor dengan cepat.</h1>
        <p>Cari kode tiket atau nomor urut hari ini. Nama pasien dienkripsi dan tidak digunakan sebagai kata kunci pencarian.</p>
    </header>
    <form class="search-panel" method="get" action="{{ route('staff.search') }}">
        <label for="q">Kode tiket atau nomor urut</label>
        <div class="search-control"><input id="q" name="q" value="{{ $search }}" placeholder="Mis. UMU-261113-004 atau 4"><button class="button" type="submit">Cari tiket <span>⌕</span></button></div>
        <small>Hasil hanya mencakup antrian aktif dalam rentang data 24 jam.</small>
    </form>
    @if ($tickets)
        <section class="dashboard-panel search-results" data-reveal>
            <div class="board-top"><strong>Hasil pencarian</strong><span>{{ $tickets->total() }} tiket ditemukan</span></div>
            <div class="table-wrap"><table><thead><tr><th>Nomor</th><th>Pasien</th><th>Poli</th><th>Status</th><th>Waktu daftar</th></tr></thead><tbody>
                @forelse ($tickets as $ticket)
                    <tr><td><strong>{{ $ticket->ticket_code }}</strong></td><td>{{ $ticket->patient_name }}</td><td>{{ $ticket->clinic->name }}</td><td><span class="badge badge-{{ $ticket->status }}">{{ ['waiting' => 'Menunggu', 'called' => 'Dipanggil', 'completed' => 'Selesai', 'skipped' => 'Dilewati'][$ticket->status] }}</span></td><td>{{ $ticket->created_at->format('H:i') }}</td></tr>
                @empty
                    <tr><td colspan="5" class="empty-note">Tidak ada tiket yang cocok. Periksa kembali nomor yang dimasukkan.</td></tr>
                @endforelse
            </tbody></table></div>
            <div class="pagination">{{ $tickets->links() }}</div>
        </section>
    @else
        <section class="search-empty" data-reveal><div class="guide-orb">⌕</div><h2>Masukkan kode atau nomor urut.</h2><p>Gunakan halaman ini untuk membantu pasien menemukan antriannya tanpa membuka detail yang tidak diperlukan.</p></section>
    @endif
</main>
@endsection
