<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <meta name="theme-color" content="#F5FAFF">
    <title>Dashboard Guru — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-guru-redesign.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body>
<div class="dashboard-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}" aria-label="JELITA — Jelajahi Tubuh Kita"><img class="brand-logo" src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA — Jelajahi Tubuh Kita"></a>
        <div class="school-card"><span class="school-icon">♙</span><span><strong>Dashboard Guru</strong><small>Media Pembelajaran JELITA</small></span></div>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item active" href="#dashboard"><span class="nav-icon">▦</span>Dashboard</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span class="nav-icon">♧</span>Kelas Saya</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'siswa') }}"><span class="nav-icon">♙</span>Data Siswa</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kuis') }}"><span class="nav-icon">✎</span>Kuis & Evaluasi</a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'pengaturan') }}"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="{{ route('account.settings') }}"><span class="nav-icon">◎</span>Akun Saya</a>
            <a class="nav-item" href="{{ url('/') }}"><span class="nav-icon">⌂</span>Kembali ke Beranda</a>
        </nav>
        <div class="sidebar-user"><div class="avatar avatar-small">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div><span><strong>{{ auth()->user()->name }}</strong><small>Guru JELITA</small></span><form method="POST" action="{{ route('auth.logout') }}">@csrf<button class="more" type="submit" aria-label="Keluar">Keluar</button></form></div>
    </aside>

    <main class="main-content" id="dashboard">
        <header class="topbar"><div class="breadcrumb"><span>Halaman</span><b>/</b><strong>Dashboard</strong></div><a class="back-home jelita-back-button" href="{{ route('home') }}">Kembali</a><a class="top-user" href="{{ route('account.settings') }}" aria-label="Pengaturan akun {{ auth()->user()->name }}"><div class="avatar avatar-top">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</div><span><strong>{{ auth()->user()->name }}</strong><small>Guru</small></span><span class="chevron">⌄</span></a></header>
        <div class="content-wrap">
            <section class="welcome-row dashboard-welcome"><div class="welcome-copy"><div class="eyebrow"><span class="eyebrow-dot"></span>MEDIA PEMBELAJARAN JELITA</div><h1>Selamat datang, <span>Guru!</span></h1><p>Kelola kelas, pantau perkembangan belajar, dan lihat hasil evaluasi siswa di JELITA.</p><a class="primary-button" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span aria-hidden="true">▶</span> Lihat kelas</a></div><div class="welcome-illustration"><img src="{{ asset('img/jelita-brand-2026.png') }}?v={{ filemtime(public_path('img/jelita-brand-2026.png')) }}" alt="Logo JELITA — Jelajahi Tubuh Kita"></div></section>

            <section class="stats-grid dashboard-stats" aria-label="Ringkasan kelas">
                <article class="stat-card total-students-card"><div class="stat-icon icon-pink" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 19v-1a6 6 0 0 1 12 0v1H3Zm14-8a3 3 0 1 0-1-5.8M18 14a5 5 0 0 1 3 4.6V19h-3"/></svg></div><div class="stat-copy"><div class="stat-top">Total Siswa</div><div class="stat-value">{{ $totalSiswa }} <small>siswa</small></div><div class="stat-foot">{{ $selectedKelas?->nama_kelas ?? 'Belum ada kelas' }}</div></div><svg class="stat-decoration students-decoration" viewBox="0 0 120 70" aria-hidden="true"><circle cx="60" cy="20" r="12"/><circle cx="27" cy="26" r="10"/><circle cx="94" cy="26" r="10"/><path d="M35 66V54a25 25 0 0 1 50 0v12H35Zm-33 0V55a20 20 0 0 1 26-19 32 32 0 0 0-7 20v10H2Zm91 0V56a32 32 0 0 0-7-20 20 20 0 0 1 26 19v11H93Z"/></svg></article>
                <article class="stat-card average-progress-card"><div class="stat-icon icon-blue" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 20h16M6 17V9h3v8m3 0V5h3v12m3 0v-6h3v6"/></svg></div><div class="stat-copy"><div class="stat-top">Rata-rata Progres</div><div class="stat-value">{{ $totalSiswa > 0 ? $rataRataProgres : '—' }}@if ($totalSiswa > 0)<small>%</small>@endif</div><div class="stat-foot">Kelas {{ $selectedKelas?->nama_kelas ?? '—' }}</div></div><svg class="stat-decoration lungs-decoration" viewBox="0 0 100 86" aria-hidden="true"><path d="M47 14v27c-7-13-13-20-20-18-9 3-17 22-19 39-2 13 7 18 18 14 13-5 18-17 21-32m6-30v27c7-13 13-20 20-18 9 3 17 22 19 39 2 13-7 18-18 14-13-5-18-17-21-32M50 14v28m-3-1-13 8m16-8 13 8"/></svg></article>
            </section>

            <section class="panel student-progress-panel" aria-labelledby="student-progress-title">
                <div class="panel-heading student-progress-heading"><div><h2 id="student-progress-title">Progres dan Aktivitas Siswa</h2><p>Kelas {{ $selectedKelas?->nama_kelas ?? 'belum dipilih' }}</p></div></div>
                @if (!$selectedKelas || $siswaList->isEmpty())
                    <div class="empty-state"><strong>{{ $selectedKelas ? 'Belum ada siswa di kelas ini' : 'Belum ada data kelas' }}</strong></div>
                @else
                    <div class="student-progress-list">
                        @foreach ($siswaList as $siswa)
                        <article class="student-progress-row"><span class="student-progress-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siswa->nama, 0, 1)) }}</span><div class="student-progress-name"><strong>{{ $siswa->nama }}</strong><small>{{ $siswa->aktivitasTerakhir ? 'Aktivitas belajar ' . \Illuminate\Support\Carbon::parse($siswa->aktivitasTerakhir)->diffForHumans() : 'Belum ada aktivitas belajar' }}</small><small>{{ $siswa->jumlahPercobaanKuis ? 'Kuis terakhir ' . $siswa->nilaiKuisTerakhir . '% · ' . $siswa->jumlahPercobaanKuis . ' percobaan' : 'Belum ada percobaan kuis' }}</small><small>{{ $siswa->breathHunterEvidenceCount ? 'Breath Hunter: misi ' . $siswa->breathHunterCompletedLevels . '/3 · ' . $siswa->breathHunterEvidenceCount . '/15 bukti · ' . ($siswa->breath_hunter_score ?? 0) . ' poin' : 'Breath Hunter: belum dimainkan' }}</small>@if ($siswa->gameProgress->has('kelotok'))<small>Kelotok: {{ (int) ($siswa->gameProgress['kelotok']['completed'] ?? 0) }}/5 misi</small>@endif @if ($siswa->gameProgress->has('respiratory-run'))<small>Respiratory Run: bab {{ min(3, max(1, (int) ($siswa->gameProgress['respiratory-run']['chapter'] ?? 0) + 1)) }}/3</small>@endif</div><div class="student-progress-meter"><div class="progress-track"><i style="width: {{ $siswa->progress }}%"></i></div><small>Progres belajar</small></div><strong class="student-progress-percent">{{ $siswa->progress }}%</strong><span class="student-xp-total">{{ number_format($siswa->total_xp ?? 0, 0, ',', '.') }} XP</span></article>
                        @endforeach
                    </div>
                @endif
            </section>
            <section class="panel assessment-dashboard-panel" aria-labelledby="assessment-dashboard-title">
                <div class="panel-heading assessment-dashboard-heading">
                    <div><h2 id="assessment-dashboard-title">Rekap Nilai Evaluasi Siswa</h2><p>Nilai evaluasi akhir Bab 2 · Kelas {{ $selectedKelas?->nama_kelas ?? 'belum tersedia' }}</p></div>
                    <div class="assessment-dashboard-actions">
                        <form method="GET" action="{{ route('dashboard.guru') }}" class="class-filter"><label for="dashboard-kelas">Pilih kelas</label><select id="dashboard-kelas" name="kelas_id" onchange="this.form.submit()">@forelse ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}" @selected($selectedKelas && $selectedKelas->kelas_id === $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@empty<option value="">Belum ada kelas</option>@endforelse</select></form>
                        <a class="assessment-export-button" href="{{ route('dashboard.guru.evaluasi.export', $selectedKelas ? ['kelas_id' => $selectedKelas->kelas_id] : []) }}">Ekspor Nilai ke Excel</a>
                    </div>
                </div>
                <div class="assessment-summary-cards">
                    <article><span class="evaluation-icon evaluation-blue" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 4h8l2 2h3v15H3V6h3l2-2Zm-1 8 2 2 5-5m-5-1h7"/></svg></span><small>Siswa menyelesaikan</small><strong>{{ $assessmentSummary['completed'] }}</strong></article>
                    <article><span class="evaluation-icon evaluation-green" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m7.5 12 3 3 6-6"/></svg></span><small>Mencapai KKM</small><strong class="assessment-good">{{ $assessmentSummary['passed'] }}</strong></article>
                    <article><span class="evaluation-icon evaluation-pink" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/></svg></span><small>Belum mencapai KKM</small><strong class="assessment-low">{{ $assessmentSummary['not_passed'] }}</strong></article>
                    <article><span class="evaluation-icon evaluation-yellow" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/></svg></span><small>Rata-rata nilai</small><strong>{{ $assessmentSummary['average'] === null ? '—' : number_format($assessmentSummary['average'], 1, ',', '.') }}@if ($assessmentSummary['average'] !== null)<small>/100</small>@endif</strong></article>
                </div>
                @if ($assessmentRows->isEmpty())
                    <div class="empty-state"><strong>{{ $selectedKelas ? 'Belum ada siswa di kelas ini' : 'Belum ada kelas untuk ditampilkan' }}</strong><p>Rekap nilai siswa akan muncul setelah siswa terdaftar di kelas.</p></div>
                @else
                    <div class="table-scroll"><table class="siswa-table assessment-table"><thead><tr><th>Nama / NISN</th><th>Percobaan</th><th>Poin</th><th>Nilai</th><th>Status KKM</th><th>Tanggal pengumpulan</th></tr></thead><tbody>
                        @foreach ($assessmentRows as $row)<tr><td><strong>{{ $row->nama_siswa }}</strong><small class="leaderboard-nisn">NISN {{ $row->nisn }}</small></td><td>{{ $row->attempt_number ?? '—' }}</td><td>{{ $row->total_points === null ? '—' : $row->total_points.'/15' }}</td><td><strong>{{ $row->final_score === null ? '—' : $row->final_score.'/100' }}</strong></td><td><span class="assessment-status {{ $row->attempt_number === null ? 'status-neutral' : ((bool) $row->passed ? 'status-passed' : 'status-not-passed') }}">{{ $row->attempt_number === null ? 'Belum mengerjakan' : ((bool) $row->passed ? 'Mencapai KKM' : 'Belum mencapai KKM') }}</span></td><td>{{ $row->submitted_at ? \Illuminate\Support\Carbon::parse($row->submitted_at)->format('d/m/Y H:i') : '—' }}</td></tr>@endforeach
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

