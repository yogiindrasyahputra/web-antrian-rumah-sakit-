@extends('layouts.app')

@section('title', 'Masuk Petugas — Sela')

@section('content')
<main class="container">
    <form class="login-shell" method="post" action="{{ route('login.store') }}">
        @csrf
        <div class="eyebrow">Area internal rumah sakit</div>
        <h1>Selamat datang kembali.</h1>
        <p>Masuk untuk mengelola panggilan antrian. Akun baru dapat langsung digunakan setelah pendaftaran.</p>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <div class="password-input-wrap">
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                <button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi">Tampilkan</button>
            </div>
        </div>
        <button class="button" type="submit">Masuk ke panel petugas</button>
        <p class="form-footnote">Belum punya akun? <a href="{{ route('staff.register') }}">Daftar akun petugas</a>.</p>
    </form>
</main>
@endsection
