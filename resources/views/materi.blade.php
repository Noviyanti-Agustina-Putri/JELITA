<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="description" content="Daftar isi materi IPAS kelas 5 tentang sistem pernapasan manusia.">
    <title>Daftar Materi — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/materi.css') }}">
</head>
<body>
    <header class="materi-header">
        <a class="brand" href="{{ route('home') }}" aria-label="JELITA beranda"><span class="brand-mark">✦</span><span>JELITA<small>Jelajahi Tubuh Kita</small></span></a>
        <nav aria-label="Navigasi utama"><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('materi.index') }}">Materi</a></nav>
        <a class="header-cta" href="{{ route('belajar') }}">Mulai belajar <span>→</span></a>
    </header>

    <main class="materi-main">
        <div class="page-intro"><a class="back-link" href="{{ route('home') }}">← Kembali ke beranda</a><p class="eyebrow"><i></i> MEDIA PEMBELAJARAN IPAS · KELAS 5</p><h1>Daftar Isi Materi</h1><p class="intro-copy">Pilih subtopik untuk mulai mengenal cara tubuh kita bernapas.</p></div>
        <section class="topic-heading"><span class="topic-icon">A</span><div><small>TOPIK A</small><h2>Sistem Pernapasan Manusia</h2></div><span class="topic-count">5 subtopik</span></section>
        <section class="lesson-grid" aria-label="Daftar subtopik sistem pernapasan">
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-blue">01</span><span class="lesson-tag">Mengenal tubuh</span></div><h3>Mengenal Organ Pernapasan</h3><p>Kenali bagian tubuh yang membantu kita menarik dan mengembuskan napas.</p><ul><li>Materi dan ilustrasi</li><li>Eksplorasi organ</li><li>Rangkuman dan kuis</li></ul><a href="{{ route('belajar', ['subtopik' => 1]) }}">Buka subtopik <b>→</b></a></article>
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-teal">02</span><span class="lesson-tag">Proses bernapas</span></div><h3>Bagaimana Proses Kita Bernapas?</h3><p>Ikuti perjalanan udara saat masuk dan keluar dari tubuh.</p><ul><li>Materi dan ilustrasi</li><li>Eksplorasi proses</li><li>Rangkuman dan kuis</li></ul><a href="{{ route('belajar', ['subtopik' => 2]) }}">Buka subtopik <b>→</b></a></article>
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-yellow">03</span><span class="lesson-tag">Kenali paru-paru</span></div><h3>Bagaimana Paru-paru Bekerja?</h3><p>Pahami peran paru-paru dan bagian penting di dalamnya.</p><ul><li>Materi dan ilustrasi</li><li>Eksplorasi paru-paru</li><li>Rangkuman dan kuis</li></ul><a href="{{ route('belajar', ['subtopik' => 3]) }}">Buka subtopik <b>→</b></a></article>
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-pink">04</span><span class="lesson-tag">Jaga kesehatan</span></div><h3>Gangguan Sistem Pernapasan</h3><p>Kenali beberapa gangguan yang dapat memengaruhi pernapasan.</p><ul><li>Materi dan ilustrasi</li><li>Kenali gejala umum</li><li>Rangkuman dan kuis</li></ul><a href="{{ route('belajar', ['subtopik' => 4]) }}">Buka subtopik <b>→</b></a></article>
            <article class="lesson-card"><div class="card-top"><span class="lesson-number number-lavender">05</span><span class="lesson-tag">Kebiasaan sehat</span></div><h3>Menjaga Kesehatan Organ Pernapasan</h3><p>Temukan kebiasaan sederhana untuk menjaga kesehatan pernapasan.</p><ul><li>Materi dan ilustrasi</li><li>Tips hidup sehat</li><li>Rangkuman dan kuis</li></ul><a href="{{ route('belajar', ['subtopik' => 5]) }}">Buka subtopik <b>→</b></a></article>
            <article class="activity-card"><span class="activity-icon">✦</span><small>SELESAI BELAJAR</small><h3>Uji pemahamanmu</h3><p>Setelah membaca materi, lanjutkan dengan rangkuman dan kuis.</p><a href="{{ route('belajar', ['subtopik' => 1, 'aktivitas' => 'kuis']) }}">Mulai kuis <b>→</b></a></article>
        </section>
    </main>

    <footer class="materi-footer"><a class="footer-brand" href="{{ route('home') }}">JELITA</a><span>© {{ date('Y') }} · Media Pembelajaran IPAS Kelas 5</span><a href="{{ route('home') }}">Kembali ke beranda ↑</a></footer>
</body>
</html>
