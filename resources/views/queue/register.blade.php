@extends('layouts.app')

@section('title', 'Ambil Antrian — Sela')

@section('content')
<main class="container">
    <header class="page-heading">
        <div class="eyebrow">Langkah 1 dari 2 · pilih layanan</div>
        <h1>Ambil nomor antrian</h1>
        <p>Isi informasi seperlunya agar petugas dapat memanggil antrian dengan tepat. Setelah mendaftar, simpan nomor tiket dan gunakan nomor telepon yang sama saat mengecek status.</p>
    </header>

    <form class="form-shell" method="post" action="{{ route('queue.store') }}">
        @csrf
        <div class="form-grid">
            <div class="field field-full">
                <label for="clinic_id">Poli atau layanan</label>
                <select id="clinic_id" name="clinic_id" required>
                    <option value="">Pilih poli</option>
                    @foreach ($clinics as $clinic)
                        <option value="{{ $clinic->id }}" @selected(old('clinic_id', $selectedClinic) == $clinic->id)>
                            {{ $clinic->name }} · sekitar {{ $clinic->service_minutes }} menit per layanan
                        </option>
                    @endforeach
                </select>
                <span class="field-help">Estimasi adalah gambaran awal dan dapat berubah mengikuti kondisi pelayanan.</span>
            </div>
            <div class="field field-full">
                <label for="patient_name">Nama pasien</label>
                <input id="patient_name" name="patient_name" type="text" value="{{ old('patient_name') }}" maxlength="120" autocomplete="name" required>
            </div>
            <div class="field field-full">
                <label for="patient_phone">Nomor telepon aktif</label>
                <input id="patient_phone" name="patient_phone" type="tel" value="{{ old('patient_phone') }}" maxlength="24" autocomplete="tel" placeholder="Contoh: 0812 3456 7890" required>
                <span class="field-help">Nomor ini dipakai bersama nomor tiket untuk verifikasi status. Data dienkripsi dan dihapus setelah 24 jam.</span>
            </div>
        </div>
        <button class="button" type="submit">Buat nomor antrian <span aria-hidden="true">→</span></button>
        <p class="form-footnote">Jangan masukkan diagnosis atau informasi kesehatan lain pada formulir ini. Jika Anda sudah berada di rumah sakit, petugas juga dapat membantu pendaftaran langsung.</p>
    </form>
</main>
@endsection
