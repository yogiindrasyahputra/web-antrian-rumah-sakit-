# Sela — Antrian Rumah Sakit

Sela adalah aplikasi Laravel untuk pendaftaran dan pengelolaan antrian rumah sakit. Antarmuka berbahasa Indonesia menyediakan alur pasien, layar panggilan, panel petugas, dan pengaturan admin.

## Fitur

- Pendaftaran pasien online dan nomor antrian per poli.
- Nomor tiket harian, estimasi tunggu, dan pengecekan status dengan verifikasi telepon.
- Layar ruang tunggu yang menampilkan panggilan dan antrian berikutnya.
- Panel petugas untuk memanggil berikutnya, memanggil ulang, melewati, dan menyelesaikan layanan.
- Filter poli/status, pencarian nomor tiket, serta ringkasan antrian harian.
- Admin dapat menambah, mengubah, dan menonaktifkan poli serta membuat akun staf/admin.
- Nama dan telepon dienkripsi di database; telepon juga diverifikasi melalui hash.
- Tiket dan data identitas dihapus setelah berumur 24 jam.
- Tampilan responsif, ilustrasi SVG orisinal, dan animasi yang menghormati pengaturan reduced motion.

## Peta halaman

- **Pasien:** `/daftar`, `/status`, `/tiket/{kode}`, `/poli`, `/estimasi`, `/layar-antrian`, `/panduan`, dan `/privasi`.
- **Petugas** (perlu masuk): `/petugas`, `/petugas/daftar-langsung`, `/petugas/pencarian`, dan `/petugas/laporan`.
- **Admin** (perlu masuk): `/admin/poli` dan `/admin/pengguna`.

## Menjalankan secara lokal

### Pindah ke laptop lain

Gunakan file `C:\laragon\Rumah_Sakit_Portable.zip`. Ekstrak ke folder aplikasi Laragon, misalnya `C:\laragon\www\Rumah_Sakit`, buka PowerShell pada folder tersebut, lalu jalankan:

```powershell
Set-ExecutionPolicy -Scope Process Bypass
.\SETUP_WINDOWS.ps1
```

Pastikan Laragon atau XAMPP sudah mengaktifkan Apache dan MySQL. Skrip akan memasang dependensi, membangun aset, mengimpor cadangan database dari `database\rumah_sakit.sql`, menjalankan migrasi, dan menyiapkan cache Laravel.

Untuk menjalankan aplikasi:

```powershell
php artisan serve
```

Pastikan PHP 8.1+, Composer, Node.js/npm, dan MySQL tersedia. Atur koneksi database lokal di `.env`, lalu jalankan:

```powershell
composer install
npm install
php artisan migrate --seed
npm run build
php artisan serve
```

Untuk pengembangan aset, gunakan `npm run dev` di terminal terpisah. Buat akun admin melalui prompt aman (kata sandi tidak disimpan dalam argumen perintah):

```powershell
php artisan queue:user --role=admin
```

Admin yang sudah masuk dapat membuat akun petugas tambahan melalui **Kelola pengguna**. Halaman utama tersedia di `/`, layar antrian di `/layar-antrian`, dan masuk petugas di `/petugas/masuk`.

## Retensi 24 jam

Perintah `queue:prune-expired` menghapus tiket beserta identitas terenkripsi yang telah berumur 24 jam. Laravel Scheduler dijadwalkan menjalankannya setiap menit. Untuk pengembangan lokal, jalankan scheduler di terminal tersendiri:

```powershell
php artisan schedule:work
```

Pada server, pastikan scheduler Laravel dipanggil setiap menit sesuai dokumentasi deployment Laravel.

## Catatan privasi dan kesiapan produksi

Versi ini hanya mengumpulkan nama, nomor telepon, poli, dan status antrian—bukan diagnosis atau rekam medis. Data contoh poli tidak berisi pasien. Enkripsi menggunakan `APP_KEY`; simpan kunci dan cadangan secara aman. Jangan menghubungkan database pasien produksi atau memasukkan data nyata sebelum rumah sakit meninjau kontrol akses, HTTPS, kebijakan retensi, pemantauan, pencadangan, dan kepatuhan yang berlaku.
