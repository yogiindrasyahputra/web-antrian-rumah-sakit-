@extends('layouts.app')

@section('title', 'Kelola Poli — Sela')

@section('content')
<main class="container dashboard-wrap clinic-admin-page">
    <header class="dashboard-head clinic-admin-head">
        <div>
            <div class="eyebrow"><span class="live-dot"></span> Pengaturan layanan</div>
            <h1>Kelola poli dengan lebih berkelas.</h1>
            <p>Delapan layanan, tertata dengan jelas. Kelola informasi dan estimasi agar setiap kunjungan terasa lebih terarah.</p>
        </div>
        <a class="button button-light button-small" href="{{ route('staff.dashboard') }}">Kembali ke panel</a>
    </header>
    <div class="admin-grid clinic-admin-grid">
        <form class="dashboard-panel clinic-admin-panel" method="post" action="{{ route('admin.clinics.store') }}">
            @csrf
            <div class="eyebrow">Layanan baru</div>
            <h2>Tambahkan poli</h2>
            <p class="clinic-admin-intro">Lengkapi detail layanan untuk menghadirkan pilihan yang lebih jelas bagi pasien.</p>
            <div class="field"><label for="new_name">Nama poli</label><input id="new_name" name="name" maxlength="100" required></div>
            <div class="field"><label for="new_prefix">Awalan nomor (3 huruf)</label><input id="new_prefix" name="queue_prefix" maxlength="3" minlength="3" pattern="[A-Za-z]{3}" placeholder="UMU" required></div>
            <div class="field"><label for="new_minutes">Estimasi menit per layanan</label><input id="new_minutes" name="service_minutes" type="number" min="1" max="120" value="15" required></div>
            <div class="field"><label for="new_description">Deskripsi singkat</label><textarea id="new_description" name="description" maxlength="500"></textarea></div>
            <button class="button" type="submit">Simpan poli</button>
        </form>
        <section class="dashboard-panel clinic-admin-panel clinic-directory-panel">
            <div class="clinic-directory-head">
                <div>
                    <div class="eyebrow">Direktori layanan</div>
                    <h2>Seluruh poli, dalam satu pandangan.</h2>
                    <p class="clinic-admin-intro">Informasi ringkas untuk menjaga pengalaman pelayanan tetap konsisten.</p>
                </div>
                <div class="clinic-count"><strong>{{ str_pad($clinics->count(), 2, '0', STR_PAD_LEFT) }}</strong><span>poli</span></div>
            </div>
            <div class="admin-list clinic-admin-list">
                @forelse ($clinics as $clinic)
                    <article class="admin-item clinic-admin-item">
                        <div class="clinic-admin-item-head">
                            <span class="clinic-admin-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="clinic-admin-name">
                                <h3>{{ $clinic->name }}</h3>
                                <span class="clinic-admin-prefix">Nomor antrean · {{ $clinic->queue_prefix }}</span>
                            </div>
                            <span class="badge {{ $clinic->is_active ? 'badge-called' : 'badge-skipped' }}">{{ $clinic->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </div>
                        <p class="clinic-admin-description">{{ $clinic->description ?: 'Deskripsi layanan belum ditambahkan.' }}</p>
                        <div class="clinic-admin-meta"><span>{{ $clinic->service_minutes }} menit per layanan</span><span>{{ $clinic->tickets_count }} tiket tersimpan</span></div>
                        <details>
                            <summary class="small-muted clinic-admin-edit">Ubah informasi</summary>
                            <form method="post" action="{{ route('admin.clinics.update', $clinic) }}">
                                @csrf @method('PUT')
                                <div class="field"><label>Nama</label><input name="name" value="{{ $clinic->name }}" maxlength="100" required></div>
                                <div class="field"><label>Awalan tiket</label><input name="queue_prefix" value="{{ $clinic->queue_prefix }}" maxlength="3" minlength="3" pattern="[A-Za-z]{3}" required></div>
                                <div class="field"><label>Estimasi menit</label><input name="service_minutes" type="number" min="1" max="120" value="{{ $clinic->service_minutes }}" required></div>
                                <div class="field"><label>Deskripsi</label><textarea name="description" maxlength="500">{{ $clinic->description }}</textarea></div>
                                <button class="button button-small" type="submit">Simpan perubahan</button>
                            </form>
                        </details>
                        <form class="clinic-admin-toggle" method="post" action="{{ route('admin.clinics.toggle', $clinic) }}">@csrf @method('PATCH')<button class="button button-small button-light" type="submit">{{ $clinic->is_active ? 'Nonaktifkan poli' : 'Aktifkan poli' }}</button></form>
                    </article>
                @empty
                    <div class="empty-note">Belum ada poli. Tambahkan layanan pertama untuk mulai membangun direktori.</div>
                @endforelse
            </div>
        </section>
    </div>
</main>
@endsection
