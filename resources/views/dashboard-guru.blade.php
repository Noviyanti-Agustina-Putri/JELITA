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
</head>
<body>
<div class="dashboard-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}"><span class="brand-mark">✦</span><span><strong>JELITA</strong><small>Jelajahi Tubuh Kita</small></span></a>
        <div class="school-card"><span class="school-icon">⌂</span><span><strong>Ruang Guru</strong><small>SD Negeri Harapan</small></span><span class="chevron">⌄</span></div>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item active" href="#dashboard"><span class="nav-icon">▦</span>Dashboard</a>
            <a class="nav-item" href="#kelas"><span class="nav-icon">♧</span>Kelas Saya<span class="nav-count">2</span></a>
            <a class="nav-item" href="#materi"><span class="nav-icon">▤</span>Materi</a>
            <a class="nav-item" href="#kuis"><span class="nav-icon">✎</span>Kuis & Evaluasi<span class="nav-count">3</span></a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item" href="#pengaturan"><span class="nav-icon">⚙</span>Pengaturan</a>
        </nav>
        <div class="sidebar-help"><span class="help-art">☁</span><strong>Media siap digunakan</strong><p>Materi JELITA tersedia untuk mendampingi kegiatan belajar.</p><a href="{{ route('belajar') }}">Buka media belajar <span>→</span></a></div>
        <div class="sidebar-user"><div class="avatar avatar-small">SA</div><span><strong>Siti Aminah, S.Pd.</strong><small>Guru kelas · 4A</small></span><span class="more">•••</span></div>
    </aside>

    <main class="main-content" id="dashboard">
        <header class="topbar"><div class="breadcrumb"><span>Halaman</span><b>/</b><strong>Dashboard</strong></div><div class="top-actions"><button class="icon-button" aria-label="Notifikasi">♧<i></i></button><div class="top-divider"></div><div class="top-user"><div class="avatar avatar-top">SA</div><span><strong>Siti Aminah</strong><small>Guru</small></span><span class="chevron">⌄</span></div></div></header>
        <div class="content-wrap">
            <section class="welcome-row"><div><div class="eyebrow"><span class="eyebrow-dot"></span>MEDIA PEMBELAJARAN JELITA</div><h1>Selamat datang, Guru! <span>☀</span></h1><p>Media pembelajaran siap digunakan untuk mendampingi kegiatan belajar di kelas.</p></div><a class="primary-button" href="{{ route('belajar') }}"><span>▶</span> Buka media belajar</a></section>

            <section class="stats-grid" aria-label="Ringkasan kelas">
                <article class="stat-card"><div class="stat-top"><span>Total Siswa</span><span class="stat-icon icon-blue">♧</span></div><div class="stat-value">64 <small>siswa</small></div><div class="stat-foot"><span class="trend">↗ 8%</span> dibanding bulan lalu</div><div class="mini-bars bars-blue"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Media Tersedia</span><span class="stat-icon icon-teal">▤</span></div><div class="stat-value">5 <small>subtopik</small></div><div class="stat-foot"><span class="soft-pill">Siap digunakan</span> oleh guru & murid</div><div class="mini-bars bars-teal"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
                <article class="stat-card"><div class="stat-top"><span>Rata-rata Progres</span><span class="stat-icon icon-yellow">◷</span></div><div class="stat-value">78<small>%</small></div><div class="stat-foot"><span class="trend">↗ 12%</span> progres belajar siswa</div><div class="mini-bars bars-yellow"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></article>
            </section>

            <section class="overview-grid">
                <article class="panel progress-panel"><div class="panel-heading"><div><h2>Progres Belajar</h2><p>Pantau perkembangan siswa di setiap kelas</p></div><button class="select-button">7 hari terakhir <span>⌄</span></button></div><div class="chart-legend"><span><i class="legend-blue"></i>Kelas 4A</span><span><i class="legend-teal"></i>Kelas 4B</span></div><div class="chart"><div class="y-labels"><span>100%</span><span>75%</span><span>50%</span><span>25%</span><span>0%</span></div><div class="chart-area"><div class="grid-line"></div><div class="grid-line"></div><div class="grid-line"></div><div class="grid-line"></div><div class="grid-line"></div><svg viewBox="0 0 720 180" preserveAspectRatio="none" aria-label="Grafik progres belajar kelas"><defs><linearGradient id="blueFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#6FA8DC" stop-opacity=".20"/><stop offset="1" stop-color="#6FA8DC" stop-opacity="0"/></linearGradient></defs><path d="M0 142 C70 135 72 112 144 120 S220 102 288 105 S365 80 432 91 S505 65 576 72 S650 45 720 40 L720 180 L0 180Z" fill="url(#blueFill)"/><path d="M0 142 C70 135 72 112 144 120 S220 102 288 105 S365 80 432 91 S505 65 576 72 S650 45 720 40" fill="none" stroke="#6FA8DC" stroke-width="3" vector-effect="non-scaling-stroke"/><path d="M0 157 C70 150 75 143 144 149 S220 128 288 138 S360 112 432 121 S505 101 576 110 S650 91 720 97" fill="none" stroke="#8DD3C7" stroke-width="3" vector-effect="non-scaling-stroke"/><g fill="#fff" stroke="#6FA8DC" stroke-width="3"><circle cx="144" cy="120" r="4"/><circle cx="288" cy="105" r="4"/><circle cx="432" cy="91" r="4"/><circle cx="576" cy="72" r="4"/><circle cx="720" cy="40" r="4"/></g></svg><div class="x-labels"><span>08 Mei</span><span>09 Mei</span><span>10 Mei</span><span>11 Mei</span><span>12 Mei</span><span>13 Mei</span><span>14 Mei</span></div></div></div></article>
                <article class="panel class-panel" id="kelas"><div class="panel-heading"><div><h2>Kelas Saya</h2><p>Ringkasan aktivitas kelas</p></div><a class="text-link" href="#kelas">Lihat semua <span>→</span></a></div><div class="class-list"><div class="class-row"><div class="class-emblem emblem-blue">4A</div><div class="class-copy"><strong>Kelas 4A</strong><small>32 siswa <span>·</span> Kode kelas: <b class="class-code">JELITA-4A</b></small></div><div class="class-progress"><div><span>Progres</span><b>82%</b></div><div class="progress-track"><i style="width:82%"></i></div></div><span class="row-arrow">›</span></div><div class="class-row"><div class="class-emblem emblem-teal">4B</div><div class="class-copy"><strong>Kelas 4B</strong><small>32 siswa <span>·</span> Kode kelas: <b class="class-code">JELITA-4B</b></small></div><div class="class-progress"><div><span>Progres</span><b>74%</b></div><div class="progress-track teal-track"><i style="width:74%"></i></div></div><span class="row-arrow">›</span></div></div><div class="class-footer"><span>Rata-rata progres kedua kelas</span><strong>78%</strong></div></article>
            </section>

            <section class="bottom-grid">
                <article class="panel activity-panel"><div class="panel-heading"><div><h2>Aktivitas Terbaru</h2><p>Aktivitas dan hasil belajar siswa</p></div><a class="text-link" href="#aktivitas">Lihat semua <span>→</span></a></div><div class="activity-list"><div class="activity-row"><div class="activity-avatar avatar-lavender">NA</div><div class="activity-copy"><p><strong>Nadia Aulia</strong> menyelesaikan <b>Kuis Sistem Pernapasan</b></p><small>Kelas 4A <span>·</span> 10 menit lalu</small></div><span class="score score-good">92</span></div><div class="activity-row"><div class="activity-avatar avatar-peach">RP</div><div class="activity-copy"><p><strong>Rizky Pratama</strong> menyelesaikan <b>Evaluasi Bab 2</b></p><small>Kelas 4B <span>·</span> 35 menit lalu</small></div><span class="score score-good">88</span></div><div class="activity-row"><div class="activity-avatar avatar-mint">DP</div><div class="activity-copy"><p><strong>Dina Putri</strong> menyelesaikan <b>Materi Organ Pernapasan</b></p><small>Kelas 4A <span>·</span> 1 jam lalu</small></div><span class="score score-good">100</span></div></div></article>
                <article class="panel todo-panel"><div class="panel-heading"><div><h2>Perlu Perhatian</h2><p>Hal yang dapat ditindaklanjuti</p></div><span class="todo-count">2</span></div><div class="todo-list"><div class="todo-item"><span class="todo-icon todo-pink">✎</span><span><strong>Siswa belum aktif minggu ini</strong><small>3 siswa belum membuka media belajar</small></span><span class="todo-arrow">›</span></div><div class="todo-item"><span class="todo-icon todo-yellow">◷</span><span><strong>Pantau progres kelas</strong><small>Ringkasan perkembangan siswa tersedia</small></span><span class="todo-arrow">›</span></div><div class="todo-item"><span class="todo-icon todo-blue">▤</span><span><strong>Media pembelajaran tersedia</strong><small>Sistem Pernapasan · 5 subtopik siap dipelajari</small></span><span class="todo-arrow">›</span></div></div></article>
            </section>
            <section class="export-note" aria-label="Ekspor nilai"><div><strong>Ekspor nilai</strong><small>Unduh rekap nilai siswa saat fitur ekspor tersedia.</small></div><div class="export-options"><button type="button" disabled aria-label="Ekspor ke Excel segera tersedia">Excel</button><button type="button" disabled aria-label="Ekspor ke PDF segera tersedia">PDF</button></div></section>
            <footer class="page-footer"><span>© 2026 JELITA · Jelajahi Tubuh Kita</span><span>Dibuat untuk pengalaman belajar yang lebih menyenangkan <b>♡</b></span></footer>
        </div>
    </main>
</div>
</body>
</html>

