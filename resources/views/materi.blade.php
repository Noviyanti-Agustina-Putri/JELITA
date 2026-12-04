<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="description" content="Materi IPAS Kelas VI SD tentang sistem pernapasan manusia.">
    <title>Daftar Materi - JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/materi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
<style>.lesson-locked{display:inline-block;padding:10px 14px;border-radius:10px;background:#e9eef3;color:#526579;font-weight:800;font-size:13px}</style>
</head>
<body>
    <header class="materi-header">
        <a class="brand" href="{{ route('home') }}" aria-label="JELITA beranda"><img class="brand-logo" src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA - Jelajahi Tubuh Kita"></a>
        <nav aria-label="Navigasi utama"><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('materi.index') }}">Materi</a><a href="{{ route('dashboard.siswa') }}">Dashboard Siswa</a></nav>
        <a class="header-cta" href="{{ route('belajar') }}">Mulai belajar</a>
    </header>
    <main class="materi-main">
        <div class="page-intro"><a class="back-link jelita-back-button" href="{{ route('home') }}">Kembali</a><p class="eyebrow"><i></i> MEDIA PEMBELAJARAN IPAS | KELAS VI SD</p><h1>Daftar Materi</h1><p class="intro-copy">Pelajari perjalanan udara, kualitas lingkungan, dan kebiasaan yang menjaga kesehatan pernapasan.</p></div>
        <section class="topic-heading"><span class="topic-icon">A</span><div><small>IPAS KELAS VI SD</small><h2>Sistem Pernapasan Manusia</h2></div><span class="topic-count">3 bagian</span></section>
        @if (session('locked_message'))<p role="status">{{ session('locked_message') }}</p>@endif
        <section class="lesson-grid" aria-label="Daftar bagian sistem pernapasan">
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-blue">A</span><span class="lesson-tag">Organ dan proses</span></div><h3>Begini Perjalanan Udara di Tubuhmu</h3><p>Mempelajari organ pernapasan, jalur udara, inspirasi dan ekspirasi, gerakan diafragma, serta pertukaran gas di alveoli.</p><ul><li>Materi pembelajaran</li><li>Eksplorasi proses bernapas</li><li>Rangkuman dan kuis</li></ul><a href="{{ route('belajar', ['bagian' => 'a', 'aktivitas' => 'materi']) }}">Mulai Bagian A</a></article>
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-teal">B</span><span class="lesson-tag">Kualitas udara</span></div><h3>Bersih Udaranya, Sehat Tubuhnya</h3><p>Mempelajari kualitas udara, polutan, asap kendaraan, asap pembakaran, asap rokok atau vape, serta dampaknya terhadap sistem pernapasan.</p><ul><li>Materi dan pengamatan lingkungan</li><li>Faktor yang memengaruhi pernapasan</li><li>Rangkuman dan kuis</li></ul>@if ($sectionUnlocked['b'])<a href="{{ route('belajar', ['bagian' => 'b', 'aktivitas' => 'materi']) }}">Mulai Bagian B</a>@else<span class="lesson-locked" role="status"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci - selesaikan bagian sebelumnya</span>@endif</article>
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-yellow">C</span><span class="lesson-tag">Gaya hidup sehat</span></div><h3>Gaya Hidupmu Cermin Kesehatan Ragamu</h3><p>Mempelajari aktivitas fisik, kapasitas paru-paru, kebiasaan berisiko, dan cara menjaga kesehatan pernapasan.</p><ul><li>Materi kapasitas paru-paru</li><li>Pengamatan kebiasaan sehari-hari</li><li>Rangkuman dan kuis</li></ul>@if ($sectionUnlocked['c'])<a href="{{ route('belajar', ['bagian' => 'c', 'aktivitas' => 'materi']) }}">Mulai Bagian C</a>@else<span class="lesson-locked" role="status"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci - selesaikan bagian sebelumnya</span>@endif</article>
        </section>
        <section class="final-evaluation" aria-labelledby="final-evaluation-title">
            <div class="evaluation-mark" aria-hidden="true">✓</div>
            <div class="evaluation-copy"><p class="eyebrow">SETELAH MENYELESAIKAN MATERI</p><h2 id="final-evaluation-title">Evaluasi Akhir Bab 2</h2><p>Uji pemahamanmu tentang organ pernapasan, kualitas udara, dan kebiasaan yang menjaga kesehatan tubuh.</p><span>15 soal pilihan ganda</span></div>
            @if ($evaluationUnlocked)<a href="{{ route('evaluasi-akhir') }}">Mulai evaluasi</a>@else<span class="lesson-locked" role="status"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci - selesaikan semua materi dan kuis</span>@endif
        </section>
    </main>
    <footer class="materi-footer"><a class="footer-brand" href="{{ route('home') }}">JELITA</a><span>{{ date('Y') }} | Media Pembelajaran IPAS Kelas VI SD</span><a href="{{ route('dashboard.siswa') }}">Dashboard siswa</a><a class="jelita-back-button" href="{{ route('home') }}">Kembali</a></footer>
</body>
</html>
