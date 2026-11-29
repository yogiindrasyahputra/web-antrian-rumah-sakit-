@extends('layouts.app')

@section('title', 'Kelola Pengguna — Sela')

@section('content')
<main class="container dashboard-wrap users-admin-page">
    <header class="dashboard-head users-admin-head">
        <div>
            <div class="eyebrow">Akses internal</div>
            <h1>Kelola pengguna.</h1>
            <p>Buat akun staf atau tinjau status akses. Akun yang menunggu persetujuan belum dapat masuk.</p>
        </div>
        <a class="button button-light button-small" href="{{ route('staff.dashboard') }}">Kembali ke panel</a>
    </header>
    <div class="admin-grid users-admin-grid">
        <form class="dashboard-panel users-admin-panel" method="post" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="eyebrow">Akun baru</div>
            <h2>Buat akun</h2>
            <p class="users-form-intro">Siapkan akses yang tepat untuk setiap anggota tim.</p>
            <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" maxlength="100" required></div>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" maxlength="255" required></div>
            <div class="field"><label for="role">Peran</label><select id="role" name="role" required><option value="staff">Petugas</option><option value="admin">Admin</option></select></div>
            <div class="field"><label for="password">Kata sandi sementara</label><div class="password-input-wrap"><input id="password" name="password" type="password" minlength="12" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi">Tampilkan</button></div></div>
            <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><div class="password-input-wrap"><input id="password_confirmation" name="password_confirmation" type="password" minlength="12" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle aria-controls="password_confirmation" aria-label="Tampilkan kata sandi">Tampilkan</button></div></div>
            <button class="button" type="submit">Buat akun</button>
            <p class="form-footnote">Sampaikan kata sandi sementara melalui kanal aman dan minta pengguna menggantinya sebelum sistem digunakan bersama.</p>
        </form>
        <section class="dashboard-panel users-directory-panel">
            <div class="users-directory-head">
                <div>
                    <div class="eyebrow">Direktori akses</div>
                    <h2>Akun terdaftar</h2>
                    <p>Periksa pendaftaran dan status akses staf serta admin.</p>
                </div>
                <div class="users-count"><strong>{{ $users->count() }}</strong><span>akun</span></div>
            </div>
            <div class="table-wrap"><table class="users-table"><thead><tr><th>No.</th><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><span class="users-row-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></td>
                        <td class="users-name">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge {{ $user->role === 'admin' ? 'user-role-admin' : 'user-role-staff' }}">{{ $user->role === 'admin' ? 'Admin' : 'Petugas' }}</span></td>
                        <td><span class="badge {{ $user->is_approved ? 'user-role-staff' : 'user-role-admin' }}">{{ $user->is_approved ? 'Disetujui' : 'Menunggu' }}</span></td>
                        <td>
                            @if (! $user->is_approved)
                                <form method="post" action="{{ route('admin.users.approve', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="button button-small" type="submit">Setujui</button>
                                </form>
                            @else
                                <span aria-label="Tidak ada tindakan">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="users-empty" colspan="6">Belum ada akun pengguna.</td></tr>
                @endforelse
            </tbody></table></div>
        </section>
    </div>
</main>
@endsection
