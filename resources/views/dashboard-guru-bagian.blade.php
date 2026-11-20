<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo.png') }}">
    <meta name="theme-color" content="#F5FAFF">
    <title>{{ $section['title'] }} — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru-pages.css') }}">
</head>
<body>
<div class="dashboard-shell">
    <aside class="sidebar">
        <a class="sidebar-back-button" href="{{ route('dashboard.guru') }}">Kembali ke Dashboard</a>
        <a class="brand" href="{{ url('/') }}" aria-label="JELITA — Jelajahi Tubuh Kita"><img class="brand-logo" src="{{ asset('img/jelita-logo.png') }}" alt="JELITA — Jelajahi Tubuh Kita"></a>
        <div class="school-card"><span class="school-icon">⌂</span><span><strong>Dashboard Guru</strong><small>SDN Berangas Timur 2</small></span><span class="chevron">⌄</span></div>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item" href="{{ route('dashboard.guru') }}"><span class="nav-icon">▦</span>Dashboard</a>
            <a class="nav-item {{ $bagian === 'kelas' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span class="nav-icon">♧</span>Kelas Saya</a>
            <a class="nav-item {{ $bagian === 'siswa' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'siswa') }}"><span class="nav-icon">♙</span>Data Siswa</a>
            <a class="nav-item {{ $bagian === 'materi' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="nav-icon">▤</span>Materi</a>
            <a class="nav-item {{ $bagian === 'kuis' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'kuis') }}"><span class="nav-icon">✎</span>Kuis & Evaluasi</a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item {{ $bagian === 'pengaturan' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'pengaturan') }}"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="{{ route('account.settings') }}"><span class="nav-icon">◎</span>Akun Saya</a>
            <a class="nav-item" href="{{ url('/') }}"><span class="nav-icon">⌂</span>Kembali ke Beranda</a>
        </nav>
        <div class="sidebar-help"><span class="help-art">☁</span><strong>Media siap digunakan</strong><p>Materi JELITA tersedia untuk mendampingi kegiatan belajar.</p><a href="{{ route('belajar') }}">Buka media belajar</a></div>
        <div class="sidebar-user"><div class="avatar avatar-small">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div><span><strong>{{ auth()->user()->name }}</strong><small>Guru JeLiTa</small></span></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><div class="breadcrumb"><a href="{{ route('dashboard.guru') }}">Dashboard</a><b>/</b><strong>{{ $section['title'] }}</strong></div><a class="back-home" href="{{ url('/') }}">Beranda</a><div class="top-actions"><div class="avatar avatar-top">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div><div class="top-user"><span><strong>{{ auth()->user()->name }}</strong><small>Guru</small></span></div><form method="POST" action="{{ route('auth.logout') }}">@csrf<button class="back-home" type="submit">Keluar</button></form></div></header>
        <div class="content-wrap">
            <section class="welcome-row section-welcome"><div>@if (!in_array($bagian, ['siswa', 'kuis'], true))<div class="eyebrow"><span class="eyebrow-dot"></span>Dashboard Guru JELITA</div>@endif<h1>{{ $section['title'] }}</h1>@if (!in_array($bagian, ['siswa', 'kuis', 'pengaturan'], true))<p>{{ $section['description'] }}</p>@endif</div></section>

            @if ($bagian === 'kelas')
                <section class="panel siswa-management">
                    <div class="panel-heading"><div><h2>Daftar Kelas</h2><p>Informasi kelas yang tersedia di JELITA</p></div></div>
                    @if ($kelasList->isEmpty())<div class="empty-state"><strong>Belum ada data kelas</strong><p>Tambahkan kelas terlebih dahulu agar siswa dapat dikelola.</p></div>
                    @else <div class="kelas-chips">@foreach ($kelasList as $kelas)<div class="kelas-chip"><span class="class-emblem {{ $loop->even ? 'emblem-teal' : 'emblem-blue' }}">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($kelas->nama_kelas, 0, 2)) }}</span><span><strong>{{ $kelas->nama_kelas }}</strong><small>{{ $kelas->siswa_count }} siswa · Kode: {{ $kelas->kode_masuk }}</small></span></div>@endforeach</div>@endif
                </section>

                <section class="panel siswa-management leaderboard-panel">
                    <div class="panel-heading leaderboard-heading"><div><h2>Leaderboard Kelas</h2><p>Peringkat siswa berdasarkan total XP yang terkumpul.</p></div>
                        @if ($kelasList->isNotEmpty())<form method="GET" action="{{ route('dashboard.guru.bagian', 'kelas') }}" class="leaderboard-filter"><label for="leaderboard-kelas">Pilih kelas</label><select id="leaderboard-kelas" name="leaderboard_kelas" onchange="this.form.submit()">@foreach ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}" @selected($selectedKelas && $selectedKelas->kelas_id === $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@endforeach</select></form>@endif
                    </div>
                    @if (!$selectedKelas)<div class="empty-state"><strong>Leaderboard belum tersedia</strong><p>Tambahkan kelas dan siswa terlebih dahulu.</p></div>
                    @elseif ($leaderboard->isEmpty())<div class="empty-state"><strong>Belum ada siswa di kelas {{ $selectedKelas->nama_kelas }}</strong><p>Tambahkan siswa ke kelas ini untuk mulai melihat peringkatnya.</p></div>
                    @else <div class="table-scroll"><table class="leaderboard-table"><thead><tr><th>Peringkat</th><th>Nama Siswa</th><th>Level</th><th>Total XP</th></tr></thead><tbody>@foreach ($leaderboard as $peserta)<tr><td><span class="rank-badge rank-{{ $loop->iteration <= 3 ? $loop->iteration : 'other' }}">{{ $loop->iteration }}</span></td><td><strong>{{ $peserta->nama }}</strong><small class="leaderboard-nisn">NISN {{ $peserta->nisn }}</small></td><td>Level {{ $peserta->level ?? 1 }}</td><td><strong class="xp-total">{{ number_format($peserta->total_xp ?? 0, 0, ',', '.') }} XP</strong></td></tr>@endforeach</tbody></table></div>@endif
                </section>

            @elseif ($bagian === 'siswa')
                @if (session('success'))<div class="siswa-alert success-alert" role="status">{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="siswa-alert error-alert" role="alert"><strong>Periksa kembali isian berikut:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                <section class="panel siswa-management siswa-directory">
                    <div class="siswa-toolbar"><form class="siswa-search" method="GET" action="{{ route('dashboard.guru.bagian', 'siswa') }}"><label class="sr-only" for="siswa-q">Cari nama atau NISN</label><div><input id="siswa-q" type="search" name="q" value="{{ $search }}" placeholder="Cari nama atau NISN"><button type="submit">Cari</button>@if ($search !== '')<a href="{{ route('dashboard.guru.bagian', 'siswa') }}">Reset</a>@endif</div></form><a class="primary-button" href="{{ route('siswa.create') }}"><span>＋</span>Tambah Siswa</a></div>
                    @if ($siswaList->isEmpty())<div class="empty-state"><strong>{{ $search !== '' ? 'Siswa tidak ditemukan' : 'Belum ada data siswa' }}</strong><p>{{ $search !== '' ? 'Coba kata kunci nama atau NISN yang lain.' : 'Gunakan tombol Tambah Siswa untuk memasukkan data pertama.' }}</p></div>
                    @else
                    <div class="table-scroll"><table class="siswa-table"><thead><tr><th>NISN</th><th>Nama Siswa</th><th>Kelas</th><th>Kode Masuk</th><th>Aksi</th></tr></thead><tbody>@foreach ($siswaList as $siswa)<tr><td>{{ $siswa->nisn }}</td><td><strong>{{ $siswa->nama }}</strong></td><td>{{ $siswa->kelas?->nama_kelas ?? '—' }}</td><td><span class="student-code">{{ $siswa->kode_masuk }}</span></td><td><div class="student-actions"><a class="edit-button" href="{{ route('siswa.edit', $siswa) }}">Edit</a><form method="POST" action="{{ route('siswa.destroy', $siswa) }}" onsubmit="return confirm('Hapus data siswa {{ addslashes($siswa->nama) }}? Tindakan ini tidak dapat dibatalkan.');">@csrf @method('DELETE')<button class="delete-button" type="submit">Hapus</button></form></div></td></tr>@endforeach</tbody></table></div>
                    <div class="siswa-pagination">{{ $siswaList->links() }}</div>@endif
                </section>

                @if ($formSiswa)
                    <div class="siswa-modal-backdrop"><section class="panel siswa-form-panel" role="dialog" aria-modal="true" aria-labelledby="siswa-form-title"><div class="panel-heading"><div><h2 id="siswa-form-title">{{ $formSiswa->exists ? 'Edit Data Siswa' : 'Tambah Siswa' }}</h2><p>Lengkapi informasi siswa di bawah ini.</p></div><a class="modal-close" href="{{ route('dashboard.guru.bagian', 'siswa') }}" aria-label="Tutup">×</a></div>
                        <form method="POST" action="{{ $formSiswa->exists ? route('siswa.update', $formSiswa) : route('siswa.store') }}">@csrf @if ($formSiswa->exists) @method('PUT') @endif
                            <label for="nisn">NISN</label><input id="nisn" name="nisn" value="{{ old('nisn', $formSiswa->nisn) }}" maxlength="20" required>
                            <label for="nama">Nama siswa</label><input id="nama" name="nama" value="{{ old('nama', $formSiswa->nama) }}" maxlength="100" required>
                            <label for="kelas_id">Kelas</label><select id="kelas_id" name="kelas_id" required><option value="">Pilih kelas</option>@foreach ($kelasOptions as $kelas)<option value="{{ $kelas->kelas_id }}" @selected(old('kelas_id', $formSiswa->kelas_id) == $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@endforeach</select>
                            <label for="kode_masuk">Kode masuk</label><input id="kode_masuk" name="kode_masuk" value="{{ old('kode_masuk', $formSiswa->kode_masuk) }}" maxlength="20" required>
                            <div class="siswa-form-actions"><a class="cancel-button" href="{{ route('dashboard.guru.bagian', 'siswa') }}">Batal</a><button class="primary-button" type="submit">{{ $formSiswa->exists ? 'Simpan Perubahan' : 'Simpan Siswa' }}</button></div>
                        </form>
                    </section></div>
                @endif
            @elseif ($bagian === 'materi')
                <section class="section-card-list">
                    @foreach ($learningSections as $key => $learningSection)
                    <article class="panel resource-card"><span class="stat-icon icon-{{ $loop->even ? 'blue' : 'teal' }}">{{ strtoupper($key) }}</span><div><h2>{{ $learningSection['title'] }}</h2><p>{{ $learningSection['description'] }}</p></div><a class="primary-button" href="{{ route('belajar', ['bagian' => $key]) }}">Buka Bagian {{ strtoupper($key) }}</a></article>
                    @endforeach
                </section>
            @elseif ($bagian === 'kuis')
                <section class="panel detail-list quiz-results-list"><div class="panel-heading"><div><h2>Ringkasan Evaluasi Akhir Bab 2</h2><p>Nilai percobaan terbaru setiap siswa per kelas.</p></div></div>
                    @forelse ($assessmentSummaries as $summary)
                        <div class="activity-row"><span class="activity-avatar avatar-lavender">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($summary->kelas, 0, 1)) }}</span><div class="activity-copy"><p><strong>{{ $summary->kelas }}</strong><span class="quiz-title">{{ $summary->siswa }} siswa · {{ $summary->lulus }} tuntas · {{ $summary->belum_tuntas }} belum tuntas · {{ $summary->belum_mulai }} belum mengerjakan</span></p><small>Rata-rata nilai terakhir peserta yang sudah mengirim</small></div><span class="score {{ $summary->rata_rata >= 75 ? 'score-good' : 'score-low' }}">{{ $summary->rata_rata }}%</span></div>
                    @empty<div class="empty-state"><strong>Belum ada hasil Evaluasi Akhir Bab 2</strong></div>@endforelse
                </section>
                <section class="panel siswa-management"><div class="panel-heading"><div><h2>Status Evaluasi Siswa</h2><p>Status dan hasil terbaru seluruh siswa yang terdaftar.</p></div></div>
                    @if ($assessmentStudents->isEmpty())<div class="empty-state"><strong>Belum ada data siswa</strong></div>
                    @else<div class="table-scroll"><table class="siswa-table"><thead><tr><th>Nama / NISN</th><th>Kelas</th><th>Status</th><th>Nilai terbaru</th><th>Percobaan</th><th>Tanggal pengumpulan</th></tr></thead><tbody>@foreach ($assessmentStudents as $studentResult)<tr><td><strong>{{ $studentResult->nama_siswa }}</strong><small class="leaderboard-nisn">NISN {{ $studentResult->nisn }}</small></td><td>{{ $studentResult->nama_kelas ?? 'Tanpa kelas' }}</td><td>{{ $studentResult->attempt_number ? ($studentResult->passed ? 'Tuntas' : 'Belum Tuntas') : 'Belum Mengerjakan' }}</td><td>{{ $studentResult->final_score !== null ? $studentResult->final_score.'/100' : '—' }}</td><td>{{ $studentResult->attempt_number ?? '—' }}</td><td>{{ $studentResult->submitted_at ? \Illuminate\Support\Carbon::parse($studentResult->submitted_at)->format('d/m/Y H:i') : '—' }}</td></tr>@endforeach</tbody></table></div>@endif
                </section>
                <section class="panel siswa-management"><div class="panel-heading"><div><h2>Peserta Evaluasi Akhir Bab 2</h2><p>NISN, percobaan, nilai, status KKM, dan waktu pengumpulan.</p></div></div>
                    @if ($assessmentAttempts->isEmpty())<div class="empty-state"><strong>Belum ada hasil evaluasi akhir</strong></div>
                    @else<div class="table-scroll"><table class="siswa-table"><thead><tr><th>Nama / NISN</th><th>Kelas</th><th>Percobaan</th><th>Poin</th><th>Nilai akhir</th><th>Status KKM</th><th>Waktu pengumpulan</th></tr></thead><tbody>@foreach ($assessmentAttempts as $attempt)<tr><td><strong>{{ $attempt->nama_siswa }}</strong><small class="leaderboard-nisn">NISN {{ $attempt->nisn }}</small></td><td>{{ $attempt->nama_kelas ?? 'Tanpa kelas' }}</td><td>{{ $attempt->attempt_number }}</td><td>{{ $attempt->total_points }}/15</td><td><strong>{{ $attempt->final_score }}/100</strong></td><td>{{ $attempt->passed ? 'Tuntas' : 'Belum Tuntas' }}</td><td>{{ \Illuminate\Support\Carbon::parse($attempt->submitted_at)->format('d/m/Y H:i') }}</td></tr>@endforeach</tbody></table></div>@endif
                </section>
                <section class="panel detail-list quiz-results-list"><div class="panel-heading"><div><h2>Hasil Kuis Terbaru</h2></div></div>
                    @forelse ($quizAttempts as $attempt)
                        <div class="activity-row"><span class="activity-avatar avatar-lavender">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($attempt->nama_siswa, 0, 1)) }}</span><div class="activity-copy"><p><strong>{{ $attempt->nama_siswa }}</strong><span class="quiz-title">{{ $attempt->judul }}</span></p><small>{{ $attempt->nama_kelas ?? 'Tanpa kelas' }} <span>·</span> {{ $attempt->selesai_pada ? \Illuminate\Support\Carbon::parse($attempt->selesai_pada)->diffForHumans() : 'Waktu tidak tersedia' }}</small></div><span class="score {{ $attempt->nilai >= 75 ? 'score-good' : 'score-low' }}">{{ $attempt->nilai }}%</span></div>
                    @empty
                        <div class="empty-state"><strong>Belum ada hasil kuis</strong></div>
                    @endforelse
                </section>
            @elseif ($bagian === 'aktivitas')
                <section class="panel detail-list"><div class="panel-heading"><div><h2>Aktivitas terbaru</h2><p>Ringkasan hasil belajar siswa</p></div><span class="soft-pill">Terbaru</span></div>
                    <div class="activity-row"><div class="activity-avatar avatar-lavender">NA</div><div class="activity-copy"><p><strong>Nadia Aulia</strong> menyelesaikan <b>Kuis Sistem Pernapasan</b></p><small>Kelas 4A <span>·</span> 10 menit lalu</small></div><span class="score score-good">92</span></div>
                    <div class="activity-row"><div class="activity-avatar avatar-peach">RP</div><div class="activity-copy"><p><strong>Rizky Pratama</strong> menyelesaikan <b>Evaluasi Bab 2</b></p><small>Kelas 4B <span>·</span> 35 menit lalu</small></div><span class="score score-good">88</span></div>
                    <div class="activity-row"><div class="activity-avatar avatar-mint">DP</div><div class="activity-copy"><p><strong>Dina Putri</strong> menyelesaikan <b>Materi Organ Pernapasan</b></p><small>Kelas 4A <span>·</span> 1 jam lalu</small></div><span class="score score-good">100</span></div>
                </section>
            @elseif ($bagian === 'perhatian')
                <section class="panel detail-list"><div class="panel-heading"><div><h2>Yang perlu ditindaklanjuti</h2><p>Pengingat untuk membantu memantau kelas</p></div><span class="todo-count">2</span></div>
                    <div class="todo-item"><span class="todo-icon todo-pink">✎</span><span><strong>Siswa belum aktif minggu ini</strong><small>3 siswa belum membuka media belajar</small></span><a class="text-link" href="{{ route('dashboard.guru.bagian', 'kelas') }}">Lihat kelas</a></div>
                    <div class="todo-item"><span class="todo-icon todo-yellow">◷</span><span><strong>Pantau progres kelas</strong><small>Progres rata-rata kelas saat ini 78%</small></span><a class="text-link" href="{{ route('dashboard.guru.bagian', 'kelas') }}">Lihat progres</a></div>
                    <div class="todo-item"><span class="todo-icon todo-blue">▤</span><span><strong>Media pembelajaran tersedia</strong><small>Sistem Pernapasan · 3 bagian IPAS Kelas VI SD siap dipelajari</small></span><a class="text-link" href="{{ route('dashboard.guru.bagian', 'materi') }}">Buka materi</a></div>
                </section>
            @else
                <div class="settings-grid">
                    <section class="panel settings-card" aria-labelledby="settings-display-title">
                        <div class="settings-control-row"><div class="settings-card-heading"><span class="settings-icon">Aa</span><div><h2 id="settings-display-title">Tampilan</h2><p>Atur ukuran teks di dashboard.</p></div></div>
                            <div class="settings-control"><select id="dashboard-text-size" class="settings-select" aria-label="Ukuran teks"><option value="normal">Normal</option><option value="large">Besar</option></select></div>
                        </div>
                        <p class="settings-status" id="settings-status" role="status" aria-live="polite"></p>
                    </section>
                    <section class="panel settings-card" aria-labelledby="settings-class-title">
                        <div class="settings-control-row"><div class="settings-card-heading"><span class="settings-icon settings-icon-teal">K</span><div><h2 id="settings-class-title">Kelas Default</h2><p>Kelas yang dibuka pertama kali di dashboard.</p></div></div>
                            <div class="settings-control"><select id="dashboard-default-class" class="settings-select" aria-label="Kelas default"><option value="">Kelas pertama dalam daftar</option>@foreach ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}">{{ $kelas->nama_kelas }}</option>@endforeach</select></div>
                        </div>
                        <p class="settings-status" id="class-settings-status" role="status" aria-live="polite"></p>
                    </section>
                    <section class="panel settings-card" aria-labelledby="settings-learning-title">
                        <div class="settings-card-heading"><span class="settings-icon settings-icon-teal">i</span><div><h2 id="settings-learning-title">Informasi Pembelajaran</h2><p>Materi dan ketentuan kuis.</p></div></div>
                        <dl class="settings-facts"><div><dt>Sekolah</dt><dd>SDN Berangas Timur 2</dd></div><div><dt>Materi</dt><dd>IPAS Kelas VI SD · Sistem Pernapasan</dd></div><div><dt>Batas lulus kuis</dt><dd>75</dd></div></dl>
                        <a class="settings-link" href="{{ route('dashboard.guru.bagian', 'kuis') }}">Lihat hasil kuis</a>
                    </section>
                </div>
            @endif
            <footer class="page-footer"><span>© 2026 JELITA · Jelajahi Tubuh Kita</span></footer>
        </div>
    </main>
</div>
<script src="{{ asset('js/dashboard-pengaturan.js') }}" defer></script>
</body>
</html>
