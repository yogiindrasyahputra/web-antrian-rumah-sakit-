@extends('layouts.app')

@section('title', 'Sela — Antrian Rumah Sakit yang Lebih Tenang')

@section('content')
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow"><span class="live-dot"></span> Waktu tunggu, terasa lebih ringan</div>
                <h1>Datang untuk sehat.<br><em>Bukan untuk menebak.</em></h1>
                <p class="hero-copy">Sela merapikan perjalanan antrian rumah sakit dari langkah pertama: pilih poli, ambil nomor, lalu pantau panggilan dengan informasi yang mudah dipahami. Lebih sedikit kebingungan di ruang tunggu, lebih banyak ruang untuk merasa tenang.</p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('queue.create') }}">Ambil nomor antrian <span aria-hidden="true">→</span></a>
                    <a class="button button-light" href="{{ route('queue.display') }}">Lihat layar antrian</a>
                </div>
                <div class="hero-note"><span class="note-icon">✳</span><span>Tanpa mengunduh aplikasi. Nomor dan status dapat dibuka dari ponsel.</span></div>
            </div>
        </div>
    </section>

    <section class="container trust-strip" aria-label="Ringkasan layanan">
        <div class="trust-item"><strong>8 poli contoh</strong><span>Dapat dikelola admin rumah sakit</span></div>
        <div class="trust-item"><strong>24 jam</strong><span>Retensi otomatis data antrian</span></div>
        <div class="trust-item"><strong>3 peran</strong><span>Pasien, petugas, dan admin</span></div>
        <div class="trust-item"><strong>Nyata waktu</strong><span>Papan panggilan diperbarui berkala</span></div>
    </section>

    <section id="fitur" class="section section-features">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow">Dibuat untuk perjalanan yang utuh</div>
                <h2>Satu alur, dari ambil nomor sampai layanan selesai.</h2>
                <p>Pengalaman antrian yang baik bukan hanya soal angka. Pasien perlu tahu harus ke mana, petugas perlu alat kerja yang jelas, dan pengelola perlu gambaran aktivitas harian.</p>
            </div>
            <div class="feature-grid">
                <a class="feature-card" data-reveal href="{{ route('queue.create') }}"><div class="feature-icon">⌁</div><h3>Pendaftaran online</h3><p>Pasien memilih poli, memasukkan nama dan telepon, lalu mendapatkan tiket digital tanpa membuat akun.</p><span class="feature-link">Buka halaman pendaftaran <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('staff.register-walk-in.form') }}"><div class="feature-icon">＋</div><h3>Pasien datang langsung</h3><p>Petugas membuat tiket walk-in dengan alur antrian yang sama agar semua nomor tercatat rapi.</p><span class="feature-link">Buka halaman walk-in <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('queue.clinics') }}"><div class="feature-icon">▦</div><h3>Direktori poli</h3><p>Lihat layanan aktif, waktu pelayanan rata-rata, dan jumlah pasien yang sedang menunggu.</p><span class="feature-link">Lihat semua poli <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('queue.estimates') }}"><div class="feature-icon">◷</div><h3>Estimasi waktu tunggu</h3><p>Perkiraan per poli dihitung dari antrian aktif dan durasi layanan yang dikonfigurasi.</p><span class="feature-link">Buka halaman estimasi <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('queue.display') }}"><div class="feature-icon">▣</div><h3>Layar panggilan</h3><p>Papan besar menampilkan nomor yang dipanggil, loket, antrian berikutnya, dan jumlah tunggu.</p><span class="feature-link">Buka layar antrian <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('queue.status.form') }}"><div class="feature-icon">↗</div><h3>Cek status tiket</h3><p>Nomor tiket dan telepon digunakan bersama agar status pribadi tidak terbuka hanya dari kode.</p><span class="feature-link">Buka halaman cek tiket <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('staff.dashboard') }}"><div class="feature-icon">◉</div><h3>Panel petugas</h3><p>Kelola panggilan, panggil ulang, lewati antrian, dan tandai layanan selesai.</p><span class="feature-link">Buka panel petugas <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('staff.search') }}"><div class="feature-icon">⌕</div><h3>Pencarian tiket</h3><p>Temukan antrian hari ini melalui kode tiket atau nomor urut, tanpa pencarian data medis.</p><span class="feature-link">Buka halaman pencarian <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('staff.report') }}"><div class="feature-icon">▤</div><h3>Laporan harian</h3><p>Pantau ringkasan menunggu, dipanggil, selesai, dan dilewati untuk setiap poli.</p><span class="feature-link">Buka laporan harian <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('admin.clinics.index') }}"><div class="feature-icon">⚙</div><h3>Pengaturan poli</h3><p>Admin mengatur nama layanan, awalan nomor, perkiraan durasi, dan status aktif.</p><span class="feature-link">Buka pengaturan poli <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('admin.users.index') }}"><div class="feature-icon">♙</div><h3>Akun dan peran</h3><p>Admin membuat akun individu untuk staf dengan pembatasan akses yang jelas.</p><span class="feature-link">Buka pengelolaan akun <b>↗</b></span></a>
                <a class="feature-card" data-reveal href="{{ route('queue.privacy') }}"><div class="feature-icon">✦</div><h3>Privasi data</h3><p>Pelajari data apa yang disimpan, bagaimana dilindungi, dan kapan tiket dihapus.</p><span class="feature-link">Buka halaman privasi <b>↗</b></span></a>
            </div>
        </div>
    </section>

    <section class="section section-tint">
        <div class="container live-panel">
            <div class="live-copy">
                <div class="eyebrow"><span class="live-dot"></span> Dari ruang tunggu</div>
                <h2>Informasi panggilan yang mudah dilihat.</h2>
                <p>Di layar rumah sakit, nomor tampil besar dan dikelompokkan bersama nama polinya. Pasien tidak perlu membagikan detail kesehatannya untuk mengetahui urutan layanan.</p>
                <p>Halaman layar antrian bisa dibuka di monitor atau televisi ruang tunggu. Data diperbarui otomatis, sementara panel petugas tetap menjadi tempat resmi untuk mengubah status antrian.</p>
                <a class="button button-light" href="{{ route('queue.display') }}">Buka layar antrian <span aria-hidden="true">↗</span></a>
            </div>
            <div class="live-board">
                <div class="board-top"><strong>Sedang dipanggil</strong><span><span class="live-dot"></span> <span data-live-clock></span></span></div>
                @forelse ($nowServing as $ticket)
                    <div class="queue-live-row">
                        <div><strong>{{ $ticket->clinic->name }}</strong><small>{{ $ticket->counter ?: 'Loket 1' }}</small></div>
                        <div class="queue-number">{{ $ticket->ticket_code }}</div>
                    </div>
                @empty
                    <div class="empty-note">Belum ada panggilan aktif. Nomor akan muncul di sini saat petugas memanggil pasien.</div>
                @endforelse
                <div class="board-top" style="margin:22px 0 0"><strong>Poli hari ini</strong><a class="small-muted" href="{{ route('queue.create') }}">Ambil nomor →</a></div>
                <div class="queue-live-row"><div><strong>{{ $clinics->count() }} layanan aktif</strong><small>Estimasi disesuaikan per poli</small></div><div class="queue-number waiting">{{ $clinics->sum('waiting_count') }} menunggu</div></div>
            </div>
        </div>
    </section>

    <section class="section section-steps">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow">Tiga langkah yang jelas</div>
                <h2>Supaya perhatian tetap pada hal yang penting.</h2>
                <p>Bahasa yang sederhana, petunjuk yang terlihat, dan nomor yang konsisten membantu semua orang bergerak dengan percaya diri.</p>
            </div>
            <div class="steps-grid">
                <article class="step-card"><h3>Pilih layanan</h3><p>Pilih poli yang dituju dan baca estimasi waktu layanan sebelum mengambil nomor.</p></article>
                <article class="step-card"><h3>Simpan tiket</h3><p>Catat nomor antrian. Periksa kembali status dengan nomor tiket dan telepon yang didaftarkan.</p></article>
                <article class="step-card"><h3>Ikuti panggilan</h3><p>Pantau layar ruang tunggu. Saat nomor dipanggil, ikuti informasi loket dari petugas.</p></article>
            </div>
        </div>
    </section>

    <section class="section section-tint">
        <div class="container story-grid">
            <div class="story-art"><img src="{{ asset('images/hospital-waiting-room.webp') }}" alt="Dokter dan pasien di ruang tunggu rumah sakit"></div>
            <div class="story-copy">
                <div class="eyebrow">Ruang tunggu, lebih manusiawi</div>
                <h2>Teknologi yang memberi ruang untuk bernapas.</h2>
                <p>Menunggu adalah bagian dari perjalanan berobat, tetapi ketidakpastian tidak harus ikut menunggu bersama kita. Sela menyatukan informasi kecil yang membuat perbedaan: urutan yang transparan, estimasi yang masuk akal, dan panggilan yang mudah ditemukan.</p>
                <p>Untuk tim rumah sakit, satu panel menyederhanakan tugas rutin tanpa menyentuh rekam medis. Untuk pasien dan keluarga, tiket digital menjadi pengingat sederhana tentang langkah selanjutnya.</p>
                <ul class="check-list">
                    <li>Nama dan telepon dilindungi dengan enkripsi aplikasi.</li>
                    <li>Nomor tiket saja tidak cukup untuk membuka status pribadi.</li>
                    <li>Tiket dan identitas terkait dihapus setelah melewati 24 jam.</li>
                    <li>Tidak ada diagnosis atau catatan medis yang diminta.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="section section-clinics">
        <div class="container">
            <div class="section-head">
                <div class="eyebrow">Layanan yang bisa disesuaikan</div>
                <h2>Mulai dari poli yang paling sering dikunjungi.</h2>
                <p>Daftar berikut adalah contoh awal untuk memperlihatkan cara kerja sistem. Admin dapat mengubah nama, awalan tiket, dan estimasi layanan sesuai kebutuhan rumah sakit.</p>
            </div>
            <div class="clinic-grid">
                @forelse ($clinics as $clinic)
                    <article class="clinic-card"><strong>{{ $clinic->name }}</strong><p>{{ $clinic->description }}</p><small>{{ $clinic->waiting_count }} menunggu · ±{{ $clinic->service_minutes }} menit/layanan</small></article>
                @empty
                    <p>Belum ada poli aktif. Admin dapat menambahkan layanan melalui panel pengelola.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="container" style="padding-bottom: 34px">
        <div class="privacy-band">
            <div><h2>Data antrian bukan rekam medis.</h2><p>Versi ini hanya meminta nama, nomor telepon, poli, dan status antrian. Informasi identitas dienkripsi dan tiket dibersihkan otomatis setelah 24 jam. Jangan gunakan database produksi sebelum pengaturan keamanan, pencadangan, dan kebijakan rumah sakit disetujui.</p></div>
            <a class="button" href="{{ route('queue.create') }}">Mulai dengan nomor</a>
        </div>
    </section>

    <section class="section section-cta">
        <div class="container cta-panel">
            <div class="eyebrow">Langkah berikutnya, lebih jelas</div>
            <h2>Ambil nomor anda</h2>
            <p>Daftar antrian poli dari ponsel, simpan tiket, dan gunakan halaman status untuk melihat apakah masih menunggu atau sudah dipanggil.</p>
            <a class="button" href="{{ route('queue.create') }}">Pilih poli dan daftar <span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
@endsection
