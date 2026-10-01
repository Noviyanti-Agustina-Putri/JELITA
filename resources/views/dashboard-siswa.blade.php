<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <title>Dashboard Siswa — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard-siswa.css') }}">
</head>
<body>
<div class="student-app">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}"><span class="brand-mark">✦</span><span><strong>JELITA</strong><small>Jelajahi Tubuh Kita</small></span></a>
        <section class="student-card"><span class="welcome-label">Selamat datang</span><strong>Noviyanti Agustina Putri <span>🎉</span></strong><small>Siswa · Kelas V</small></section>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item" href="{{ route('belajar') }}"><span class="nav-icon">▤</span>Belajar<span class="nav-arrow">›</span></a>
            <a class="nav-item active" href="{{ route('dashboard.siswa') }}"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="nav-item" href="#profil"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="#informasi"><span class="nav-icon">ⓘ</span>Informasi</a>
        </nav>
        <div class="sidebar-bottom"><a class="logout" href="{{ url('/') }}"><span>↪</span>Keluar</a><small>JELITA · Media Belajar IPAS</small></div>
    </aside>

    <main class="main-content">
        <header class="topbar"><div><span class="crumb-muted">Halaman</span><span class="crumb-separator">/</span><strong>Dashboard</strong></div><button class="menu-button" aria-label="Menu">☰</button><div class="top-user"><span class="avatar">N</span><span><strong>Noviyanti</strong><small>Siswa</small></span><span class="chevron">⌄</span></div></header>
        <div class="content-wrap">
            <section class="page-heading"><div><span class="eyebrow"><i></i>RUANG BELAJAR SISWA</span><h1>Hai, Noviyanti! <span>🌷</span></h1><p>Terus semangat belajar dan jelajahi hal baru hari ini.</p></div><a class="primary-button" href="{{ route('belajar') }}"><span>▶</span> Lanjutkan belajar</a></section>

            <section class="progress-card"><div class="progress-copy"><div><span class="section-icon blue-icon">↗</span><div><h2>Progres Belajarmu</h2><p>Perjalanan belajarmu makin dekat ke garis akhir!</p></div></div><span class="progress-percent">80<small>%</small></span></div><div class="progress-track"><span></span></div><div class="progress-foot"><span>4 dari 5 subtopik selesai</span><strong>Semangat, sedikit lagi! ✨</strong></div></section>

            <section class="dashboard-grid">
                <article class="panel profile-panel" id="profil"><div class="panel-heading"><div><span class="section-icon pink-icon">♡</span><h2>Data Profil</h2></div><button class="dots" aria-label="Opsi profil">•••</button></div><div class="profile-art"><div class="portrait"><span class="hair"></span><span class="face"></span><span class="body"></span></div><span class="art-sparkle sparkle-one">✦</span><span class="art-sparkle sparkle-two">✧</span></div><div class="profile-details"><div><strong>Nama</strong><span>Noviyanti Agustina Putri</span></div><div><strong>NIM/NIP</strong><span>2410131220028</span></div><div><strong>Email</strong><span>noviyantiagustinaputri@gmail.com</span></div><div><strong>Status</strong><span>Mahasiswa</span></div><div><strong>Kelas</strong><span>PCD2025</span></div></div><a class="edit-link" href="#profil">Lihat profil <span>→</span></a></article>

                <article class="panel grades-panel"><div class="panel-heading"><div><span class="section-icon teal-icon">◇</span><h2>Daftar Nilai</h2></div><a class="text-link" href="#nilai">Lihat semua <span>→</span></a></div><div class="grade-summary"><div><small>Rata-rata nilai</small><strong>92<span>/100</span></strong></div><div class="grade-badge">🌟 Bagus sekali!</div></div><div class="table-wrap"><table><thead><tr><th>No</th><th>Jenis</th><th>Bab</th><th>Nilai tertinggi</th><th>Keterangan</th></tr></thead><tbody>
                    <tr><td>01</td><td><span class="type-dot pink-dot"></span>Kuis</td><td>Pendahuluan</td><td class="score">100</td><td><span class="status">Lulus</span></td></tr>
                    <tr><td>02</td><td><span class="type-dot blue-dot"></span>Kuis</td><td>Pengantar Citra Digital</td><td class="score">95</td><td><span class="status">Lulus</span></td></tr>
                    <tr><td>03</td><td><span class="type-dot teal-dot"></span>Kuis</td><td>Bit-Plane dalam Gambar Digital</td><td class="score">90</td><td><span class="status">Lulus</span></td></tr>
                    <tr><td>04</td><td><span class="type-dot yellow-dot"></span>Kuis</td><td>Steganografi pada Gambar Digital</td><td class="score">88</td><td><span class="status">Lulus</span></td></tr>
                    <tr><td>05</td><td><span class="type-dot pink-dot"></span>Kuis</td><td>Teknik Penyisipan LSB</td><td class="score">92</td><td><span class="status">Lulus</span></td></tr>
                    <tr><td>06</td><td><span class="type-dot blue-dot"></span>Kuis</td><td>Evaluasi Hasil Steganografi</td><td class="score">86</td><td><span class="status">Lulus</span></td></tr>
                    <tr><td>07</td><td><span class="type-dot teal-dot"></span>Evaluasi</td><td>Ujian Akhir</td><td class="score">94</td><td><span class="status">Lulus</span></td></tr>
                </tbody></table></div></article>
            </section>
            <footer class="page-footer"><span>© 2025 JELITA · Jelajahi Tubuh Kita</span><span>Belajar dengan hati, tumbuh setiap hari <b>♡</b></span></footer>
        </div>
    </main>
</div>
</body>
</html>
