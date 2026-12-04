<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <title>Bab 2: Tarik dan Embuskan - JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/belajar-pendahuluan.css') }}?v=wetland-2-{{ filemtime(public_path('css/belajar-pendahuluan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body>
    <header class="intro-topbar">
        <a class="intro-brand" href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA - Jelajahi Tubuh Kita"></a>
        <nav aria-label="Navigasi utama"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">›</span><strong>Bab 2: Tarik dan Embuskan</strong></nav>
        <a class="intro-back" href="{{ route('materi.index') }}">Daftar materi</a>
    </header>
    <main class="intro-main">
        <section class="chapter-hero" aria-labelledby="chapterTitle">
            <div class="hero-copy">
                <span class="chapter-number">IPAS KELAS VI · BAB 2</span>
                <h1 id="chapterTitle">Tarik dan<br>Embuskan</h1>
                <p>Mengenal sistem pernapasan dan cara menjaganya</p>
            </div>
            <div class="hero-note"><strong>Udara di sekitar kita</strong><p>Lahan basah Kalimantan menjadi rumah bagi banyak makhluk hidup. Bagaimana keadaan udara di sekitar kita memengaruhi pernapasan?</p><span>Yuk, kita pelajari bersama.</span></div>
        </section>

        <section class="question-panel" aria-labelledby="questionTitle">
            <div class="panel-heading"><div><span class="heading-mark" aria-hidden="true">?</span><div><p class="panel-eyebrow">SEBELUM MULAI BELAJAR</p><h2 id="questionTitle">Pertanyaan Pemantik</h2></div></div><span class="think-together">Pikirkan, lalu diskusikan</span></div>
            <div class="question-layout">
                <div class="question-art"><img src="{{ asset('img/pernapasan.png') }}" alt="Ilustrasi sementara anak sedang berpikir tentang pernapasan"><span>Ilustrasi sementara</span></div>
                <ol class="question-list">
                    <li><span>1</span><p>Ke mana udara mengalir di dalam tubuh kita saat kita bernapas?</p></li>
                    <li><span>2</span><p>Mengapa udara yang kita hirup perlu dijaga kebersihannya?</p></li>
                    <li><span>3</span><p>Jika suatu hari udara di sekitar rumah tampak berkabut dan berbau asap, apa yang mungkin kamu amati atau rasakan?</p></li>
                    <li><span>4</span><p>Apa yang dapat kita lakukan untuk menjaga kesehatan pernapasan dan lingkungan sekitar?</p></li>
                </ol>
            </div>
        </section>

        <section class="think-panel" aria-label="Arahan diskusi">
            <div class="think-icon" aria-hidden="true">✓</div>
            <div><h2>Coba Kamu Pikirkan</h2><p>Amati lingkungan sekitar dengan aman. Pikirkan jawabanmu, lalu diskusikan bersama teman. Jika udara di luar kurang baik, gunakan cerita, gambar, atau data dari guru sebagai bahan pengamatan.</p></div>
            <figure class="wetland-photo" style="margin:0 0 0 auto;flex:0 0 150px;width:150px;max-width:100%;overflow:hidden;border-radius:12px;background:#fff;text-align:center">
                <img src="{{ asset('img/lahan-basah-header.jpeg') }}" alt="Pepohonan dan genangan air di lahan basah" style="display:block;width:100%;height:72px;object-fit:cover">
                <figcaption>Lahan Basah Kalimantan</figcaption>
            </figure>
        </section>
        <div class="start-wrap"><a class="start-button" href="{{ route('belajar', ['bagian' => 'a', 'aktivitas' => 'materi']) }}">Mulai Jelajah Materi <span aria-hidden="true">›</span></a></div>
    </main>
</body>
</html>
