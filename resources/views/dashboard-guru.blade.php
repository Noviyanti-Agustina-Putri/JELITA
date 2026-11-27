<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo.png') }}">
    <meta name="theme-color" content="#F5FAFF">
    <title>Dashboard Guru — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru-pages.css') }}">
</head>
<body>
<div class="dashboard-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}" aria-label="JELITA — Jelajahi Tubuh Kita"><img class="brand-logo" src="{{ asset('img/jelita-logo.png') }}" alt="JELITA — Jelajahi Tubuh Kita"></a>
        <div class="school-card"><span class="school-icon">⌂</span><span><strong>Dashboard Guru</strong><small>SDN Berangas Timur 2</small></span></div>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item active" href="#dashboard"><span class="nav-icon">▦</span>Dashboard</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span class="nav-icon">♧</span>Kelas Saya</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'siswa') }}"><span class="nav-icon">♙</span>Data Siswa</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="nav-icon">▤</span>Materi</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kuis') }}"><span class="nav-icon">✎</span>Kuis & Evaluasi</a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'pengaturan') }}"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="{{ route('account.settings') }}"><span class="nav-icon">◎</span>Akun Saya</a>
            <a class="nav-item" href="{{ url('/') }}"><span class="nav-icon">⌂</span>Kembali ke Beranda</a>
        </nav>
        <div class="sidebar-help"><span class="help-art">☁</span><strong>Media siap digunakan</strong><p>Materi JELITA tersedia untuk mendampingi kegiatan belajar.</p><a href="{{ route('belajar') }}">Buka media belajar </a></div>
        <div class="sidebar-user"><div class="avatar avatar-small">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div><span><strong>{{ auth()->user()->name }}</strong><small>Guru JeLiTa</small></span><form method="POST" action="{{ route('auth.logout') }}">@csrf<button class="more" type="submit" aria-label="Keluar">Keluar</button></form></div>
    </aside>

    <main class="main-content" id="dashboard">
        <header class="topbar"><div class="breadcrumb"><span>Halaman</span><b>/</b><strong>Dashboard</strong></div><a class="back-home" href="{{ url('/') }}">Kembali</a><div class="top-actions"><div class="top-user"><div class="avatar avatar-top">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div><span><strong>{{ auth()->user()->name }}</strong><small>Guru</small></span></div></div></header>
        <div class="content-wrap">
            <section class="welcome-row"><div><div class="eyebrow"><span class="eyebrow-dot"></span>MEDIA PEMBELAJARAN JELITA</div><h1>Selamat datang, Guru!</h1></div><a class="primary-button" href="{{ route('belajar') }}"><span>▶</span> Buka media belajar</a></section>

            <section class="stats-grid dashboard-stats" aria-label="Ringkasan kelas">
                <article class="stat-card"><div class="stat-top"><span>Total Siswa</span><span class="stat-icon icon-blue">♧</span></div><div class="stat-value">{{ $totalSiswa }} <small>siswa</small></div><div class="stat-foot">{{ $selectedKelas?->nama_kelas ?? 'Belum ada kelas' }}</div></article>
                <article class="stat-card"><div class="stat-top"><span>Rata-rata Progres</span><span class="stat-icon icon-yellow">◷</span></div><div class="stat-value">{{ $totalSiswa > 0 ? $rataRataProgres : '—' }}@if ($totalSiswa > 0)<small>%</small>@endif</div><div class="stat-foot">Kelas {{ $selectedKelas?->nama_kelas ?? '—' }}</div></article>
            </section>

            <section class="panel student-progress-panel" aria-labelledby="student-progress-title">
                <div class="panel-heading student-progress-heading"><div><h2 id="student-progress-title">Progres dan Aktivitas Siswa</h2><p>Kelas {{ $selectedKelas?->nama_kelas ?? 'belum dipilih' }}</p></div></div>
                @if (!$selectedKelas || $siswaList->isEmpty())
                    <div class="empty-state"><strong>{{ $selectedKelas ? 'Belum ada siswa di kelas ini' : 'Belum ada data kelas' }}</strong></div>
                @else
                    <div class="student-progress-list">
                        @foreach ($siswaList as $siswa)
                        <article class="student-progress-row"><span class="student-progress-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siswa->nama, 0, 1)) }}</span><div class="student-progress-name"><strong>{{ $siswa->nama }}</strong><small>{{ $siswa->aktivitasTerakhir ? 'Aktif ' . \Illuminate\Support\Carbon::parse($siswa->aktivitasTerakhir)->diffForHumans() : 'Belum ada aktivitas' }}</small><small>{{ $siswa->jumlahPercobaanKuis ? 'Kuis terakhir ' . $siswa->nilaiKuisTerakhir . '% · ' . $siswa->jumlahPercobaanKuis . ' percobaan' : 'Belum ada percobaan kuis' }}</small><small>{{ $siswa->breathHunterEvidenceCount ? 'Breath Hunter: misi ' . $siswa->breathHunterCompletedLevels . '/3 · ' . $siswa->breathHunterEvidenceCount . '/15 bukti · ' . ($siswa->breath_hunter_score ?? 0) . ' poin' : 'Breath Hunter: belum dimainkan' }}</small></div><div class="student-progress-meter"><div class="progress-track"><i style="width: {{ $siswa->progress }}%"></i></div><small>Progres belajar</small></div><strong class="student-progress-percent">{{ $siswa->progress }}%</strong><span class="student-xp-total">{{ number_format($siswa->total_xp ?? 0, 0, ',', '.') }} XP</span></article>
                        @endforeach
                    </div>
                @endif
            </section>
            <section class="panel assessment-dashboard-panel" aria-labelledby="assessment-dashboard-title">
                <div class="panel-heading assessment-dashboard-heading">
                    <div><h2 id="assessment-dashboard-title">Rekap Nilai Evaluasi Siswa</h2><p>Nilai evaluasi akhir Bab 2 · Kelas {{ $selectedKelas?->nama_kelas ?? 'belum tersedia' }}</p></div>
                    <div class="assessment-dashboard-actions">
                        <form method="GET" action="{{ route('dashboard.guru') }}" class="class-filter"><label for="dashboard-kelas">Pilih kelas</label><select id="dashboard-kelas" name="kelas_id" onchange="this.form.submit()">@forelse ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}" @selected($selectedKelas && $selectedKelas->kelas_id === $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@empty<option value="">Belum ada kelas</option>@endforelse</select></form>
                        <a class="assessment-export-button" href="{{ route('dashboard.guru.evaluasi.export', $selectedKelas ? ['kelas_id' => $selectedKelas->kelas_id] : []) }}"><span aria-hidden="true">↓</span> Ekspor Nilai ke Excel</a>
                    </div>
                </div>
                <div class="assessment-summary-cards">
                    <article><small>Siswa menyelesaikan</small><strong>{{ $assessmentSummary['completed'] }}</strong></article>
                    <article><small>Mencapai KKM</small><strong class="assessment-good">{{ $assessmentSummary['passed'] }}</strong></article>
                    <article><small>Belum mencapai KKM</small><strong class="assessment-low">{{ $assessmentSummary['not_passed'] }}</strong></article>
                    <article><small>Rata-rata nilai</small><strong>{{ $assessmentSummary['average'] === null ? '—' : number_format($assessmentSummary['average'], 1, ',', '.') }}@if ($assessmentSummary['average'] !== null)<small>/100</small>@endif</strong></article>
                </div>
                @if ($assessmentRows->isEmpty())
                    <div class="empty-state"><strong>{{ $selectedKelas ? 'Belum ada siswa di kelas ini' : 'Belum ada kelas untuk ditampilkan' }}</strong><p>Rekap nilai siswa akan muncul setelah siswa terdaftar di kelas.</p></div>
                @else
                    <div class="table-scroll"><table class="siswa-table assessment-table"><thead><tr><th>Nama / NISN</th><th>Percobaan</th><th>Poin</th><th>Nilai</th><th>Status KKM</th><th>Tanggal pengumpulan</th></tr></thead><tbody>
                        @foreach ($assessmentRows as $row)<tr><td><strong>{{ $row->nama_siswa }}</strong><small class="leaderboard-nisn">NISN {{ $row->nisn }}</small></td><td>{{ $row->attempt_number ?? '—' }}</td><td>{{ $row->total_points === null ? '—' : $row->total_points.'/15' }}</td><td><strong>{{ $row->final_score === null ? '—' : $row->final_score.'/100' }}</strong></td><td>{{ $row->attempt_number === null ? 'Belum mengerjakan' : ((bool) $row->passed ? 'Mencapai KKM' : 'Belum mencapai KKM') }}</td><td>{{ $row->submitted_at ? \Illuminate\Support\Carbon::parse($row->submitted_at)->format('d/m/Y H:i') : '—' }}</td></tr>@endforeach
                    </tbody></table></div>
                @endif
            </section>
            <footer class="page-footer"><span>© 2026 JELITA · Jelajahi Tubuh Kita</span></footer>
        </div>
    </main>
</div>
<script src="{{ asset('js/dashboard-pengaturan.js') }}" defer></script>
</body>
</html>

