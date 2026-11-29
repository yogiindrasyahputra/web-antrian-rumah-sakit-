@extends('layouts.app')

@section('title', 'Daftar Akun Petugas — Sela')

@section('content')
<main class="container">
    <form class="login-shell" method="post" action="{{ route('staff.register.store') }}">
        @csrf
        <div class="eyebrow">Area internal rumah sakit</div>
        <h1>Daftar akun petugas.</h1>
        <p>Isi data akun Anda. Admin rumah sakit akan meninjau pendaftaran sebelum akses panel diberikan.</p>
        <div class="field">
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" type="text" maxlength="100" autocomplete="name" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="255" autocomplete="email" value="{{ old('email') }}" required>
        </div>
        <div class="field">
            <label for="password">Kata sandi (minimal 12 karakter)</label>
            <div class="password-input-wrap">
                <input id="password" name="password" type="password" minlength="12" autocomplete="new-password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
            </div>
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <div class="password-input-wrap">
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi">Tampilkan</button>
            </div>
        </div>
        <button class="button" type="submit">Daftar akun</button>
        <p class="form-footnote">Sudah punya akun? <a href="{{ route('login') }}">Masuk ke panel petugas</a>.</p>
    </form>
</main>
@endsection
