<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="nav-icon">▤</span>Materi</a>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'kuis') }}"><span class="nav-icon">✎</span>Kuis & Evaluasi<span class="nav-count">3</span></a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item" href="{{ route('dashboard.guru.bagian', 'pengaturan') }}"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="{{ url('/') }}"><span class="nav-icon">&#8592;</span>Kembali ke Beranda</a>
        </nav>
        <div class="sidebar-help"><span class="help-art">☁</span><strong>Media siap digunakan</strong><p>Materi JELITA tersedia untuk mendampingi kegiatan belajar.</p><a href="{{ route('belajar') }}">Buka media belajar </a></div>
        <div class="sidebar-user"><div class="avatar avatar-small">SA</div><span><strong>Siti Aminah, S.Pd.</strong><small>Guru kelas · 4A</small></span><span class="more">•••</span></div>
    </aside>

    <main class="main-content" id="dashboard">
        <header class="topbar"><div class="breadcrumb"><span>Halaman</span><b>/</b><strong>Dashboard</strong></div><a class="back-home" href="{{ url('/') }}">&#8592; Beranda</a><div class="top-actions"><button class="icon-button" aria-label="Notifikasi">♧<i></i></button><div class="top-divider"></div><div class="top-user"><div class="avatar avatar-top">SA</div><span><strong>Siti Aminah</strong><small>Guru</small></span></div></div></header>
        <div class="content-wrap">
            <section class="welcome-row"><div><div class="eyebrow"><span class="eyebrow-dot"></span>MEDIA PEMBELAJARAN JELITA</div><h1>Selamat datang, Guru! <span>☀</span></h1><p>Media pembelajaran siap digunakan untuk mendampingi kegiatan belajar di kelas.</p></div><a class="primary-button" href="{{ route('belajar') }}"><span>▶</span> Buka media belajar</a></section>

            <section class="stats-grid dashboard-stats" aria-label="Ringkasan kelas">
                <article class="stat-card"><div class="stat-top"><span>Total Siswa</span><span class="stat-icon icon-blue">♧</span></div><div class="stat-value">64 <small>siswa</small></div><div class="stat-foot"><span class="trend">8%</span> dibanding bulan lalu</div><div class="mini-bars bars-blue"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Media Tersedia</span><span class="stat-icon icon-teal">▤</span></div><div class="stat-value">5 <small>subtopik</small></div><div class="stat-foot"><span class="soft-pill">Siap digunakan</span> oleh guru & murid</div><div class="mini-bars bars-teal"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Rata-rata Progres</span><span class="stat-icon icon-yellow">◷</span></div><div class="stat-value">78<small>%</small></div><div class="stat-foot"><span class="trend">12%</span> progres belajar siswa</div><div class="mini-bars bars-yellow"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
            </section>

            <section class="dashboard-links" aria-label="Menu ringkas">
                <a class="dashboard-link-card" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span class="dashboard-link-icon icon-blue">♧</span><span><strong>Kelas Saya</strong><small>Lihat 2 kelas dan progresnya</small></span></a>
                <a class="dashboard-link-card" href="{{ route('dashboard.guru.bagian', 'aktivitas') }}"><span class="dashboard-link-icon icon-teal">◷</span><span><strong>Aktivitas Siswa</strong><small>Lihat hasil belajar terbaru</small></span></a>
                <a class="dashboard-link-card" href="{{ route('dashboard.guru.bagian', 'perhatian') }}"><span class="dashboard-link-icon icon-pink">✎</span><span><strong>Perlu Perhatian</strong><small>3 siswa belum aktif minggu ini</small></span></a>
                <a class="dashboard-link-card" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="dashboard-link-icon icon-yellow">▤</span><span><strong>Materi Belajar</strong><small>5 subtopik siap digunakan</small></span></a>
            </section>
            <footer class="page-footer"><span>© 2026 JELITA · Jelajahi Tubuh Kita</span><span>Dibuat untuk pengalaman belajar yang lebih menyenangkan <b>♡</b></span></footer>
        </div>
    </main>
</div>
</body>
</html>

