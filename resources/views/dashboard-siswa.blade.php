<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo.png') }}">
    <meta name="theme-color" content="#F5FAFF">
    <title>Dashboard Siswa — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard-siswa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-siswa-pages.css') }}">
</head>
<body>
<div class="student-app">
    <aside class="sidebar">
        <a class="brand" href="{{ url('/') }}" aria-label="JELITA beranda"><img class="brand-logo" src="{{ asset('img/jelita-logo.png') }}" alt="JELITA — Jelajahi Tubuh Kita"></a>
        <section class="student-card"><span class="welcome-label">Profil siswa</span><strong>{{ $siswa->nama }} <span>🎉</span></strong><small>Siswa · {{ $siswa->kelas?->nama_kelas ?? 'Kelas belum ditentukan' }}</small></section>
        <nav aria-label="Navigasi utama">
            <p class="nav-label">MENU UTAMA</p>
            <a class="nav-item" href="{{ route('belajar') }}"><span class="nav-icon">▤</span>Belajar</a>
            <a class="nav-item active" href="{{ route('dashboard.siswa') }}"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="nav-item" href="#leaderboard"><span class="nav-icon">★</span>Leaderboard Kelas</a>
            <a class="nav-item" href="#profil"><span class="nav-icon">⚙</span>Pengaturan</a>
            <a class="nav-item" href="#informasi"><span class="nav-icon">ⓘ</span>Informasi</a>
        </nav>
        <div class="sidebar-bottom"><a class="logout" href="{{ url('/') }}">Keluar</a><small>JELITA · Media Belajar IPAS</small></div>
    </aside>

    <main class="main-content">
        <header class="topbar"><div><span class="crumb-muted">Halaman</span><span class="crumb-separator">/</span><strong>Dashboard</strong></div><button class="menu-button" aria-label="Menu">☰</button><a class="back-home" href="{{ url('/') }}">Kembali</a><div class="top-user"><span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siswa->nama, 0, 1)) }}</span><span><strong>{{ $siswa->nama }}</strong><small>Siswa</small></span><span class="chevron">⌄</span></div></header>
        <div class="content-wrap">
            <section class="page-heading"><div><span class="eyebrow"><i></i>RUANG BELAJAR SISWA</span><h1>Hai, {{ $siswa->nama }}! <span>🌷</span></h1><p>Yuk, kenali sistem pernapasan dan cara menjaga kesehatannya.</p></div><a class="primary-button" href="{{ route('belajar') }}"><span>▶</span> Lanjutkan belajar</a></section>

            <section class="progress-card"><div class="progress-copy"><div><span class="section-icon blue-icon">3</span><div><h2>Materi yang tersedia</h2><p>IPAS Kelas VI SD | Sistem Pernapasan</p></div></div><span class="progress-percent">{{ $overallProgress }}<small>% selesai</small></span></div><div class="progress-track"><span style="width: {{ $overallProgress }}%"></span></div><div class="progress-foot"><span>Progres tiga bagian pembelajaran</span><strong>Ayo mulai belajar!</strong></div></section>

            <section class="dashboard-grid">
                <article class="panel profile-panel" id="profil"><div class="panel-heading"><div><span class="section-icon pink-icon">♡</span><h2>Profil Siswa</h2></div><button class="dots" aria-label="Opsi profil">•••</button></div><div class="profile-art"><div class="portrait"><span class="hair"></span><span class="face"></span><span class="body"></span></div><span class="art-sparkle sparkle-one">✦</span><span class="art-sparkle sparkle-two">✧</span></div><div class="profile-details"><div><strong>Nama</strong><span>{{ $siswa->nama }}</span></div><div><strong>NISN</strong><span>{{ $siswa->nisn }}</span></div><div><strong>Status</strong><span>Siswa</span></div><div><strong>Kelas</strong><span>{{ $siswa->kelas?->nama_kelas ?? 'Belum ditentukan' }}</span></div><div><strong>Total XP</strong><span>{{ number_format($totalXp, 0, ',', '.') }} XP</span></div></div><a class="edit-link" href="#profil">Lihat profil</a></article>

                <article class="panel grades-panel" id="materi"><div class="panel-heading"><div><span class="section-icon teal-icon">3</span><h2>Materi Belajar</h2></div><a class="text-link" href="{{ route('materi.index') }}">Lihat daftar materi</a></div><div class="grade-summary"><div><small>IPAS Kelas VI SD</small><strong class="material-summary">Sistem Pernapasan</strong></div><div class="grade-badge">3 bagian</div></div><div class="table-wrap"><table><thead><tr><th>Bagian</th><th>Fokus Materi</th><th>Progres</th><th>Akses</th></tr></thead><tbody>
                    @foreach ($learningSections as $key => $section)<tr><td><span class="type-dot pink-dot"></span>Bagian {{ strtoupper($key) }}</td><td>{{ $section['title'] }}</td><td>{{ $sectionProgress[$key] ?? 0 }}%</td><td><a class="status" href="{{ route('belajar', ['bagian' => $key]) }}">Mulai belajar</a></td></tr>@endforeach
                </tbody></table></div></article>
            </section>
            <section class="panel student-leaderboard" id="leaderboard">
                <div class="panel-heading leaderboard-heading"><div><span class="section-icon yellow-icon">★</span><div><h2>Leaderboard Kelas</h2><p>Lihat peringkat teman sekelas berdasarkan total XP.</p></div></div>
                    @if ($kelasList->isNotEmpty())<form method="GET" action="{{ route('dashboard.siswa') }}#leaderboard" class="student-leaderboard-filter"><label for="kelas-leaderboard">Pilih kelas</label><select id="kelas-leaderboard" name="kelas_id" onchange="this.form.submit()">@foreach ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}" @selected($selectedKelas && $selectedKelas->kelas_id === $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@endforeach</select></form>@endif
                </div>
                @if (!$selectedKelas)<div class="student-leaderboard-empty"><strong>Leaderboard belum tersedia</strong><p>Belum ada kelas yang bisa ditampilkan.</p></div>
                @elseif ($leaderboard->isEmpty())<div class="student-leaderboard-empty"><strong>Belum ada siswa di kelas {{ $selectedKelas->nama_kelas }}</strong><p>Begitu siswa bergabung dan mendapatkan XP, peringkatnya akan terlihat di sini.</p></div>
                @else <div class="table-wrap"><table class="student-rank-table"><thead><tr><th>Peringkat</th><th>Nama Siswa</th><th>Level</th><th>Total XP</th></tr></thead><tbody>@foreach ($leaderboard as $peserta)<tr><td><span class="student-rank rank-{{ $loop->iteration <= 3 ? $loop->iteration : 'other' }}">{{ $loop->iteration }}</span></td><td><strong>{{ $peserta->nama }}</strong></td><td>Level {{ $peserta->level ?? 1 }}</td><td><strong class="student-xp">{{ number_format($peserta->total_xp ?? 0, 0, ',', '.') }} XP</strong></td></tr>@endforeach</tbody></table></div>@endif
            </section>
            <footer class="page-footer"><span>© 2025 JELITA · Jelajahi Tubuh Kita</span><span>Belajar dengan hati, tumbuh setiap hari <b>♡</b></span></footer>
        </div>
    </main>
</div>
</body>
</html>
