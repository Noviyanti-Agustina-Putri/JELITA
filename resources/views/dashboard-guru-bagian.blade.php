<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        <a class="brand" href="{{ url('/') }}" aria-label="JELITA — Jelajahi Tubuh Kita"><img class="brand-logo" src="{{ asset('img/jelita-logo.png') }}" alt="JELITA — Jelajahi Tubuh Kita"></a>
        <div class="school-card"><span class="school-icon">⌂</span><span><strong>Dashboard Guru</strong><small>SDN Berangas Timur 2</small></span><span class="chevron">⌄</span></div>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item" href="{{ route('dashboard.guru') }}"><span class="nav-icon">▦</span>Dashboard</a>
            <a class="nav-item {{ $bagian === 'kelas' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'kelas') }}"><span class="nav-icon">♧</span>Kelas Saya<span class="nav-count">2</span></a>
            <a class="nav-item {{ $bagian === 'materi' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'materi') }}"><span class="nav-icon">▤</span>Materi</a>
            <a class="nav-item {{ $bagian === 'kuis' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'kuis') }}"><span class="nav-icon">✎</span>Kuis & Evaluasi<span class="nav-count">3</span></a>
            <p class="nav-label nav-spaced">PREFERENSI</p>
            <a class="nav-item {{ $bagian === 'pengaturan' ? 'active' : '' }}" href="{{ route('dashboard.guru.bagian', 'pengaturan') }}"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="{{ url('/') }}"><span class="nav-icon">&#8592;</span>Kembali ke Beranda</a>
        </nav>
        <div class="sidebar-help"><span class="help-art">☁</span><strong>Media siap digunakan</strong><p>Materi JELITA tersedia untuk mendampingi kegiatan belajar.</p><a href="{{ route('belajar') }}">Buka media belajar <span>→</span></a></div>
        <div class="sidebar-user"><div class="avatar avatar-small">SA</div><span><strong>Siti Aminah, S.Pd.</strong><small>Guru kelas · 4A</small></span><span class="more">•••</span></div>
    </aside>
    <main class="main-content">
        <header class="topbar"><div class="breadcrumb"><a href="{{ route('dashboard.guru') }}">Dashboard</a><b>/</b><strong>{{ $section['title'] }}</strong></div><a class="back-home" href="{{ url('/') }}">&#8592; Beranda</a><div class="top-actions"><div class="avatar avatar-top">SA</div><div class="top-user"><span><strong>Siti Aminah</strong><small>Guru</small></span></div></div></header>
        <div class="content-wrap">
            <section class="welcome-row section-welcome"><div><div class="eyebrow"><span class="eyebrow-dot"></span>Dashboard Guru JELITA</div><h1>{{ $section['title'] }}</h1><p>{{ $section['description'] }}</p></div><a class="text-link" href="{{ route('dashboard.guru') }}">← Kembali ke dashboard</a></section>

            @if ($bagian === 'kelas')
                <section class="section-card-list">
                    <article class="panel detail-card"><div class="class-emblem emblem-blue">4A</div><div class="detail-card-main"><h2>Kelas 4A</h2><p>32 siswa <span>·</span> Kode kelas: <b class="class-code">JELITA-4A</b></p><div class="detail-progress"><div class="progress-track"><i style="width:82%"></i></div><strong>82% progres</strong></div></div><a class="text-link" href="{{ route('dashboard.guru.bagian', 'aktivitas') }}">Lihat aktivitas →</a></article>
                    <article class="panel detail-card"><div class="class-emblem emblem-teal">4B</div><div class="detail-card-main"><h2>Kelas 4B</h2><p>32 siswa <span>·</span> Kode kelas: <b class="class-code">JELITA-4B</b></p><div class="detail-progress"><div class="progress-track teal-track"><i style="width:74%"></i></div><strong>74% progres</strong></div></div><a class="text-link" href="{{ route('dashboard.guru.bagian', 'aktivitas') }}">Lihat aktivitas →</a></article>
                </section>
            @elseif ($bagian === 'materi')
                <section class="section-card-list"><article class="panel resource-card"><span class="stat-icon icon-teal">▤</span><div><h2>Sistem Pernapasan</h2><p>Media pembelajaran JELITA · 5 subtopik</p></div><a class="primary-button" href="{{ route('belajar') }}">Buka media belajar →</a></article><article class="panel resource-card"><span class="stat-icon icon-blue">↗</span><div><h2>Siap digunakan di kelas</h2><p>Bagikan tautan media belajar kepada siswa.</p></div><a class="text-link" href="{{ route('belajar') }}">Lihat materi →</a></article></section>
            @elseif ($bagian === 'kuis' || $bagian === 'aktivitas')
                <section class="panel detail-list"><div class="panel-heading"><div><h2>{{ $bagian === 'kuis' ? 'Hasil kuis terbaru' : 'Aktivitas terbaru' }}</h2><p>Ringkasan hasil belajar siswa</p></div><span class="soft-pill">{{ $bagian === 'kuis' ? '3 hasil' : 'Terbaru' }}</span></div>
                    <div class="activity-row"><div class="activity-avatar avatar-lavender">NA</div><div class="activity-copy"><p><strong>Nadia Aulia</strong> menyelesaikan <b>Kuis Sistem Pernapasan</b></p><small>Kelas 4A <span>·</span> 10 menit lalu</small></div><span class="score score-good">92</span></div>
                    <div class="activity-row"><div class="activity-avatar avatar-peach">RP</div><div class="activity-copy"><p><strong>Rizky Pratama</strong> menyelesaikan <b>Evaluasi Bab 2</b></p><small>Kelas 4B <span>·</span> 35 menit lalu</small></div><span class="score score-good">88</span></div>
                    <div class="activity-row"><div class="activity-avatar avatar-mint">DP</div><div class="activity-copy"><p><strong>Dina Putri</strong> menyelesaikan <b>Materi Organ Pernapasan</b></p><small>Kelas 4A <span>·</span> 1 jam lalu</small></div><span class="score score-good">100</span></div>
                    <a class="primary-button detail-action" href="{{ route('belajar', ['subtopik' => 1, 'aktivitas' => 'kuis']) }}">Buka kuis & evaluasi →</a>
                </section>
            @elseif ($bagian === 'perhatian')
                <section class="panel detail-list"><div class="panel-heading"><div><h2>Yang perlu ditindaklanjuti</h2><p>Pengingat untuk membantu memantau kelas</p></div><span class="todo-count">2</span></div>
                    <div class="todo-item"><span class="todo-icon todo-pink">✎</span><span><strong>Siswa belum aktif minggu ini</strong><small>3 siswa belum membuka media belajar</small></span><a class="text-link" href="{{ route('dashboard.guru.bagian', 'kelas') }}">Lihat kelas →</a></div>
                    <div class="todo-item"><span class="todo-icon todo-yellow">◷</span><span><strong>Pantau progres kelas</strong><small>Progres rata-rata kelas saat ini 78%</small></span><a class="text-link" href="{{ route('dashboard.guru.bagian', 'kelas') }}">Lihat progres →</a></div>
                    <div class="todo-item"><span class="todo-icon todo-blue">▤</span><span><strong>Media pembelajaran tersedia</strong><small>Sistem Pernapasan · 5 subtopik siap dipelajari</small></span><a class="text-link" href="{{ route('dashboard.guru.bagian', 'materi') }}">Buka materi →</a></div>
                </section>
            @else
                <section class="panel detail-list"><div class="panel-heading"><div><h2>Preferensi Dashboard Guru</h2><p>Pengaturan akun dan tampilan akan tersedia di sini.</p></div></div><div class="empty-state"><span class="stat-icon icon-blue">⚙</span><strong>Pengaturan dasar</strong><p>Antarmuka pengaturan disiapkan untuk pengembangan berikutnya.</p></div></section>
            @endif
            <footer class="page-footer"><span>© 2026 JELITA · Jelajahi Tubuh Kita</span><a href="{{ route('dashboard.guru') }}">Kembali ke dashboard ↑</a></footer>
        </div>
    </main>
</div>
</body>
</html>
