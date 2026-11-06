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
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span class="nav-icon">♧</span>Kelas Saya<span class="nav-count">2</span></a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'siswa') }}"><span class="nav-icon">♙</span>Data Siswa</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="nav-icon">▤</span>Materi</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kuis') }}"><span class="nav-icon">✎</span>Kuis & Evaluasi<span class="nav-count">3</span></a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'pengaturan') }}"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="{{ url('/') }}"><span class="nav-icon">⌂</span>Kembali ke Beranda</a>
        </nav>
        <div class="sidebar-help"><span class="help-art">☁</span><strong>Media siap digunakan</strong><p>Materi JELITA tersedia untuk mendampingi kegiatan belajar.</p><a href="{{ route('belajar') }}">Buka media belajar </a></div>
        <div class="sidebar-user"><div class="avatar avatar-small">SA</div><span><strong>Siti Aminah, S.Pd.</strong><small>Guru kelas · 4A</small></span><span class="more">•••</span></div>
    </aside>

    <main class="main-content" id="dashboard">
        <header class="topbar"><div class="breadcrumb"><span>Halaman</span><b>/</b><strong>Dashboard</strong></div><a class="back-home" href="{{ url('/') }}">Kembali</a><div class="top-actions"><button class="icon-button" aria-label="Notifikasi">♧<i></i></button><div class="top-divider"></div><div class="top-user"><div class="avatar avatar-top">SA</div><span><strong>Siti Aminah</strong><small>Guru</small></span></div></div></header>
        <div class="content-wrap">
            <section class="welcome-row"><div><div class="eyebrow"><span class="eyebrow-dot"></span>MEDIA PEMBELAJARAN JELITA</div><h1>Selamat datang, Guru! <span>☀</span></h1><p>Media pembelajaran siap digunakan untuk mendampingi kegiatan belajar di kelas.</p></div><a class="primary-button" href="{{ route('belajar') }}"><span>▶</span> Buka media belajar</a></section>

            <section class="stats-grid dashboard-stats" aria-label="Ringkasan kelas">
                <article class="stat-card"><div class="stat-top"><span>Total Siswa</span><span class="stat-icon icon-blue">♧</span></div><div class="stat-value">{{ $totalSiswa }} <small>siswa</small></div><div class="stat-foot">{{ $selectedKelas?->nama_kelas ?? 'Belum ada kelas' }}</div><div class="mini-bars bars-blue"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Media Tersedia</span><span class="stat-icon icon-teal">3</span></div><div class="stat-value">3 <small>bagian</small></div><div class="stat-foot"><span class="soft-pill">IPAS Kelas VI SD</span> siap digunakan</div><div class="mini-bars bars-teal"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Rata-rata Progres</span><span class="stat-icon icon-yellow">◷</span></div><div class="stat-value">{{ $rataRataProgres }}<small>%</small></div><div class="stat-foot">Progres siswa {{ $selectedKelas?->nama_kelas ?? '' }}</div><div class="mini-bars bars-yellow"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
            </section>

            <section class="panel student-progress-panel" aria-labelledby="student-progress-title">
                <div class="panel-heading student-progress-heading"><div><h2 id="student-progress-title">Progres dan Aktivitas Siswa</h2><p>Pantau perkembangan siswa tanpa membuka halaman kelas.</p></div>
                    <form method="GET" action="{{ route('dashboard.guru') }}" class="class-filter"><label for="dashboard-kelas">Pilih kelas</label><select id="dashboard-kelas" name="kelas_id" onchange="this.form.submit()">@forelse ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}" @selected($selectedKelas && $selectedKelas->kelas_id === $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@empty<option value="">Belum ada kelas</option>@endforelse</select></form>
                </div>
                @if (!$selectedKelas || $siswaList->isEmpty())
                    <div class="empty-state"><strong>{{ $selectedKelas ? 'Belum ada siswa di kelas ini' : 'Belum ada data kelas' }}</strong><p>{{ $selectedKelas ? 'Siswa yang bergabung akan muncul di daftar ini.' : 'Tambahkan kelas dan siswa untuk mulai memantau progres.' }}</p></div>
                @else
                    <div class="student-progress-list">
                        @foreach ($siswaList as $siswa)
                        <article class="student-progress-row"><span class="student-progress-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siswa->nama, 0, 1)) }}</span><div class="student-progress-name"><strong>{{ $siswa->nama }}</strong><small>{{ $siswa->aktivitasTerakhir ? 'Aktif ' . \Illuminate\Support\Carbon::parse($siswa->aktivitasTerakhir)->diffForHumans() : 'Belum ada aktivitas' }}</small><small>{{ $siswa->jumlahPercobaanKuis ? 'Kuis terakhir ' . $siswa->nilaiKuisTerakhir . '% · ' . $siswa->jumlahPercobaanKuis . ' percobaan' : 'Belum ada percobaan kuis' }}</small></div><div class="student-progress-meter"><div class="progress-track"><i style="width: {{ $siswa->progress }}%"></i></div><small>Progres belajar</small></div><strong class="student-progress-percent">{{ $siswa->progress }}%</strong><span class="student-xp-total">{{ number_format($siswa->total_xp ?? 0, 0, ',', '.') }} XP</span></article>
                        @endforeach
                    </div>
                @endif
            </section>
            <section class="dashboard-links secondary-dashboard-links" aria-label="Menu ringkas">
                <a class="dashboard-link-card" href="{{ route('dashboard.guru.bagian', 'perhatian') }}"><span class="dashboard-link-icon icon-pink">✎</span><span><strong>Perlu Perhatian</strong><small>3 siswa belum aktif minggu ini</small></span></a>
                <a class="dashboard-link-card" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="dashboard-link-icon icon-yellow">▤</span><span><strong>Materi Belajar</strong><small>3 bagian IPAS Kelas VI SD</small></span></a>
            </section>
            <footer class="page-footer"><span>© 2026 JELITA · Jelajahi Tubuh Kita</span><span>Dibuat untuk pengalaman belajar yang lebih menyenangkan <b>♡</b></span></footer>
        </div>
    </main>
</div>
</body>
</html>

