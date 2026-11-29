@extends('layouts.app')

@section('title', 'Pendaftaran Walk-in — Sela')

@section('content')
<main class="container feature-page">
    <header class="page-heading page-heading-color">
        <div class="eyebrow">Area petugas · pendaftaran langsung</div>
        <h1>Pasien hadir, nomornya siap.</h1>
        <p>Buat tiket untuk pasien yang datang ke rumah sakit. Data yang disimpan sama dengan pendaftaran online agar urutan layanan tetap menyatu.</p>
    </header>
    <div class="story-grid walkin-layout">
        <form class="form-shell" method="post" action="{{ route('staff.register-walk-in') }}">
            @csrf
            <div class="field"><label for="clinic_id">Poli tujuan</label><select id="clinic_id" name="clinic_id" required><option value="">Pilih poli</option>@foreach ($clinics as $clinic)<option value="{{ $clinic->id }}" @selected(old('clinic_id') == $clinic->id)>{{ $clinic->name }} · {{ $clinic->service_minutes }} menit/layanan</option>@endforeach</select></div>
            <div class="field"><label for="patient_name">Nama pasien</label><input id="patient_name" name="patient_name" value="{{ old('patient_name') }}" maxlength="120" required></div>
            <div class="field"><label for="patient_phone">Nomor telepon aktif</label><input id="patient_phone" name="patient_phone" type="tel" value="{{ old('patient_phone') }}" maxlength="24" required></div>
            <button class="button" type="submit">Buat tiket walk-in <span>→</span></button>
            <p class="form-footnote">Jangan masukkan diagnosis atau informasi klinis. Berikan kode tiket kepada pasien dan arahkan untuk memeriksa layar panggilan.</p>
        </form>
        <div class="story-copy">
            <div class="eyebrow">Langkah pelayanan</div>
            <h2>Daftar dengan tenang, jelaskan langkah berikutnya.</h2>
            <ul class="check-list">
                <li>Pastikan poli yang dipilih sesuai arahan pendaftaran rumah sakit.</li>
                <li>Verifikasi nomor telepon bersama pasien sebelum menyimpan.</li>
                <li>Sampaikan kode tiket dan cara mengecek status dengan aman.</li>
                <li>Ingatkan pasien untuk mengikuti panggilan dari layar dan petugas.</li>
            </ul>
            <p class="form-footnote">Form ini hanya dapat diakses akun petugas atau admin.</p>
        </div>
    </div>
</main>
@endsection
