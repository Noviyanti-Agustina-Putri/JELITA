<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="JELITA — petualangan belajar IPAS kelas 5 untuk menjelajahi tubuh manusia.">
    <title>JELITA — Jelajahi Tubuh Kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/jelita.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="nav container" aria-label="Navigasi utama">
            <a class="brand" href="/" aria-label="JELITA, halaman utama">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 5.5c-2.4 0-4.3 1.9-4.3 4.3v7.8h-7a4.2 4.2 0 0 0 0 8.4h7v4.3a4.3 4.3 0 0 0 8.6 0V26h6.2a4.2 4.2 0 0 0 0-8.4h-6.2V9.8A4.3 4.3 0 0 0 20 5.5Z" fill="currentColor"/><circle cx="9" cy="10" r="2" fill="#f4b942"/><circle cx="31" cy="8" r="1.7" fill="#f4b942"/></svg></span>
                <span class="brand-copy"><strong>JELITA</strong><small>Jelajahi Tubuh Kita</small></span>
            </a>
            <div class="nav-actions"><a class="nav-login" href="{{ route('belajar') }}">Masuk Siswa <span aria-hidden="true">↗</span></a><a class="nav-teacher" href="#guru">Guru <span aria-hidden="true">→</span></a></div>
        </nav>
    </header>

    <main>
        <section class="hero container" id="mulai">
            <div class="hero-copy">
                <div class="eyebrow"><span class="eyebrow-dot"></span> Platform Belajar Interaktif IPAS Kelas 5</div>
                <h1>Jelajahi <span class="word-body">Tubuh</span><br><span class="word-us">Kita</span>, yuk!</h1>
                <p class="hero-description">JELITA adalah platform pembelajaran interaktif yang mengajakmu menjadi <strong>Body Explorer</strong>. Jelajahi sistem pernapasan manusia melalui materi, animasi, mini game, dan tantangan yang seru!</p>
                <div class="hero-actions"><a class="button button-primary" href="{{ route('belajar') }}">Mulai Petualangan <span aria-hidden="true">→</span></a><a class="button button-secondary" href="#cara-belajar"><span class="play-icon" aria-hidden="true">▶</span> Pelajari Lebih</a></div>
                <div class="stats" aria-label="Ringkasan pembelajaran JELITA"><div class="stat"><span class="stat-icon icon-world" aria-hidden="true">◎</span><span><strong>1 Topik</strong><small>Sistem Pernapasan</small></span></div><div class="stat"><span class="stat-icon icon-subtopic" aria-hidden="true">☷</span><span><strong>5 Subtopik</strong><small>Petualangan untuk dijelajahi</small></span></div><div class="stat"><span class="stat-icon icon-xp" aria-hidden="true">⚡</span><span><strong>XP</strong><small>Kumpulkan dari aktivitas</small></span></div></div>
            </div>
            <div class="hero-art" aria-label="Ilustrasi Body Explorer siap memulai petualangan">
                <div class="art-sun"></div><span class="sparkle sparkle-one">✦</span><span class="sparkle sparkle-two">✧</span><span class="sparkle sparkle-three">✦</span>
                <div class="art-ground"></div>
                <svg class="explorer" viewBox="0 0 390 410" role="img" aria-label="Body Explorer berdiri tegak dengan ransel, siap memulai petualangan">
                    <ellipse cx="195" cy="374" rx="83" ry="12" fill="#dcecf3"/>
                    <!-- Ransel berada di belakang bahu dan badan. -->
                    <path d="M241 157c20-10 43 1 48 24l14 75c4 20-4 37-20 42l-26 6-27-122Z" fill="#6FA8DC"/>
                    <rect x="260" y="237" width="37" height="28" rx="8" fill="#6FA8DC"/>
                    <path d="M163 262h31v91h-29c-7 0-11-5-10-12l8-79Zm35 0h31l8 79c1 7-4 12-11 12h-28Z" fill="#354d6c"/>
                    <path d="M164 344h30v14h-33c-7 0-10-5-7-10l4-6Zm35 0h30l6 7c3 5 0 11-7 11h-33Z" fill="#f0b986"/>
                    <path d="M157 354h39v13h-47c-5 0-8-4-5-8l4-3c2-1 5-2 9-2Zm43 0h39c4 0 7 1 9 3l4 3c3 4 0 8-5 8h-47Z" fill="#243B5A"/>
                    <!-- Tangan kiri menyapa; tangan kanan meraih tali ransel. -->
                    <path d="M147 162Q127 150 112 132" fill="none" stroke="#f0b986" stroke-width="18" stroke-linecap="round"/>
                    <path d="M147 151Q133 145 121 132l-13 15q8 18 31 31Z" fill="#6FA8DC"/>
                    <path d="M111 137 98 126 84 105q-4-6 1-10 5-3 9 3l9 11-7-19q-2-6 3-8 6-2 8 4l8 18-4-20q-1-6 5-7 6 0 7 6l3 21 3-15q1-6 7-4 5 2 3 8l-5 22q-2 13-13 22l-7 8Z" fill="#f0b986" stroke="#d99a72" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M246 161Q263 173 270 192" fill="none" stroke="#f0b986" stroke-width="18" stroke-linecap="round"/>
                    <!-- Badan memanjang dan tegak dengan jaket explorer. -->
                    <path d="M143 149c9-12 23-19 41-19h18c19 0 35 7 45 20l16 93c3 17-7 29-23 29h-93c-16 0-26-12-23-29Z" fill="#6FA8DC"/>
                    <path d="m163 139 29 25 30-25 13 11-18 112h-48l-18-112Z" fill="#fff"/>
                    <path d="m192 164-11 19 11 13 12-13-12-19Z" fill="#F9D77E"/>
                    <path d="M162 142c-8 10-13 22-14 38l-8 67c-2 13 5 24 18 25l-1-119Zm62-2c9 10 14 23 15 40l7 67c2 13-5 24-18 25l1-120Z" fill="#6FA8DC"/>
                    <path d="M244 155c9 13 14 32 16 54" fill="none" stroke="#477ba9" stroke-width="5" stroke-linecap="round"/>
                    <path d="M259 187q5-5 9 0l1 7 4-4q5-2 5 3l-7 11-10-6-4-7q-2-4 2-4Z" fill="#f0b986"/>
                    <path d="M187 258h11v8h-11Z" fill="#e8a978"/>
                    <!-- Kepala dan rambut; proporsi anak usia sekolah. -->
                    <path d="M143 89c0-34 21-57 51-57s52 23 52 57v25c0 37-23 63-52 63s-51-26-51-63Z" fill="#f0b986"/>
                    <path d="M139 94c-5-42 18-68 57-68 35 0 57 22 54 63-12-4-21-13-27-27-18 15-43 23-76 22l-3 24-5-14Z" fill="#35445f"/>
                    <path d="M151 84c9-22 28-35 52-36 19-1 35 8 46 24-16-3-26-9-33-18-16 15-38 23-65 24Z" fill="#35445f"/>
                    <path d="M157 106c6-5 14-5 20 0m31 0c6-5 14-5 20 0" fill="none" stroke="#5b4546" stroke-width="3.5" stroke-linecap="round"/>
                    <ellipse cx="168" cy="116" rx="3.5" ry="4.5" fill="#243B5A"/><ellipse cx="218" cy="116" rx="3.5" ry="4.5" fill="#243B5A"/>
                    <path d="M179 138c8 8 19 8 27 0" fill="none" stroke="#bc6f69" stroke-width="3.5" stroke-linecap="round"/>
                    <ellipse cx="151" cy="130" rx="7" ry="4" fill="#F4A6B8" opacity=".65"/><ellipse cx="235" cy="130" rx="7" ry="4" fill="#F4A6B8" opacity=".65"/>
                    <path d="M150 92c-12 4-16 16-10 25l8 4Zm91-1c12 4 16 16 10 25l-8 4Z" fill="#f0b986"/>
                    <path d="M273 204c7 0 12-5 12-11" fill="none" stroke="#d99a72" stroke-width="2"/>
                </svg>
                <div class="float-chip explorer-chip"><span class="explorer-mark">✦</span><span><strong>Body Explorer</strong><small>Petualangan dimulai!</small></span></div>
                <div class="float-chip xp-chip"><span class="xp-bolt">⚡</span><strong>Raih XP!</strong></div>
                <div class="art-caption"><span class="caption-icon">✿</span> Belajar jadi lebih seru!</div>
            </div>
        </section>

        <section class="how-section" id="cara-belajar"><div class="container"><div class="section-kicker">ALUR DI SETIAP SUBTOPIK</div><h2>Cara Belajar di JELITA</h2><p class="flow-intro">Ikuti alur yang sama di setiap subtopik, dari memahami materi hingga mendapatkan XP.</p><div class="steps">
            <div class="step"><span class="step-icon step-learn">▤</span><span class="step-number">01</span><h3>Pelajari</h3><p>Materi interaktif</p></div><span class="step-arrow" aria-hidden="true">→</span>
            <div class="step"><span class="step-icon step-explore">⌕</span><span class="step-number">02</span><h3>Jelajahi</h3><p>Animasi dan eksplorasi</p></div><span class="step-arrow" aria-hidden="true">→</span>
            <div class="step"><span class="step-icon step-play">▶</span><span class="step-number">03</span><h3>Mainkan</h3><p>Mini game seru</p></div><span class="step-arrow" aria-hidden="true">→</span>
            <div class="step"><span class="step-icon step-xp">⚡</span><span class="step-number">04</span><h3>Dapatkan XP</h3><p>Kumpulkan poin</p></div><span class="step-arrow" aria-hidden="true">→</span>
            <div class="step"><span class="step-icon step-eval">✓</span><span class="step-number">05</span><h3>Evaluasi</h3><p>Uji pemahamanmu</p></div>
        </div></div></section>

        <section class="world-section container" id="subtopik"><div class="world-heading"><div><div class="section-kicker">TOPIK A · SISTEM PERNAPASAN</div><h2>Petualangan Sistem Pernapasan</h2></div><p>Jelajahi lima subtopik untuk mengenal cara kerja sistem pernapasan manusia.</p></div>
            <div class="world-grid subtopic-grid">
                <article class="world-card subtopic-card subtopic-blue"><div class="world-visual"><span class="world-label">SUBTOPIK 1</span><svg viewBox="0 0 150 116" aria-hidden="true"><path d="M75 23v34m0-20-18 18m18-18 18 18m-18-7v12" fill="none" stroke="#6FA8DC" stroke-width="7" stroke-linecap="round"/><path d="M57 55c-17-4-24 7-23 23 1 15 11 22 24 15 10-6 13-17 17-27m18-11c17-4 24 7 23 23-1 15-11 22-24 15-10-6-13-17-17-27" fill="#fff" stroke="#6FA8DC" stroke-width="5" stroke-linejoin="round"/><circle cx="74" cy="25" r="5" fill="#F4A6B8"/></svg></div><div class="world-info"><div class="world-title"><span class="world-emoji">◎</span><span><h3>Mengenal Organ Pernapasan</h3><p>Kenali bagian tubuh yang bekerja saat bernapas.</p></span></div><div class="world-bottom"><span>Kenali organ-organ yang membantu kita bernapas, dari hidung hingga alveolus.</span></div><a href="{{ route('belajar', ['subtopik' => 1, 'aktivitas' => 'materi']) }}" class="card-link" aria-label="Mulai materi Mengenal Organ Pernapasan">→</a></div></article>
                <article class="world-card subtopic-card subtopic-teal"><div class="world-visual"><span class="world-label">SUBTOPIK 2</span><svg viewBox="0 0 150 116" aria-hidden="true"><path d="M30 59h83m-15-15 15 15-15 15" fill="none" stroke="#6FA8DC" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="39" cy="59" r="22" fill="#fff" stroke="#6FA8DC" stroke-width="5"/><path d="M39 46v13l9 7" fill="none" stroke="#6FA8DC" stroke-width="4" stroke-linecap="round"/><circle cx="116" cy="59" r="7" fill="#F4A6B8"/><path d="M116 44v-7m0 44v-7" stroke="#6FA8DC" stroke-width="3" stroke-linecap="round"/></svg></div><div class="world-info"><div class="world-title"><span class="world-emoji">↔</span><span><h3>Bagaimana Proses Kita Bernapas?</h3><p>Ikuti perjalanan udara di dalam tubuh.</p></span></div><div class="world-bottom"><span>Ikuti perjalanan udara saat kita menarik dan membuang napas.</span></div><a href="#cara-belajar" class="card-link" aria-label="Pelajari subtopik Bagaimana Proses Kita Bernapas">→</a></div></article>
                <article class="world-card subtopic-card subtopic-yellow"><div class="world-visual"><span class="world-label">SUBTOPIK 3</span><svg viewBox="0 0 150 116" aria-hidden="true"><path d="M75 25v34m0-18-17 18m17-18 17 18" fill="none" stroke="#6FA8DC" stroke-width="6" stroke-linecap="round"/><path d="M57 54c-16-3-21 9-20 24 1 13 9 19 21 12 10-6 14-16 17-25m18-11c16-3 21 9 20 24-1 13-9 19-21 12-10-6-14-16-17-25" fill="#fff" stroke="#6FA8DC" stroke-width="5" stroke-linejoin="round"/><path d="M47 91h56" stroke="#6FA8DC" stroke-width="5" stroke-linecap="round"/></svg></div><div class="world-info"><div class="world-title"><span class="world-emoji">☼</span><span><h3>Bagaimana Paru-paru Bekerja?</h3><p>Amati paru-paru dan diafragma.</p></span></div><div class="world-bottom"><span>Pelajari bagaimana paru-paru dan diafragma bekerja saat kita bernapas.</span></div><a href="#cara-belajar" class="card-link" aria-label="Pelajari subtopik Bagaimana Paru-paru Bekerja">→</a></div></article>
                <article class="world-card subtopic-card subtopic-pink"><div class="world-visual"><span class="world-label">SUBTOPIK 4</span><svg viewBox="0 0 150 116" aria-hidden="true"><path d="M75 24 112 39v27c0 21-15 34-37 44C53 100 38 87 38 66V39Z" fill="#fff" stroke="#6FA8DC" stroke-width="6" stroke-linejoin="round"/><path d="M75 48v25m0 12v1" stroke="#6FA8DC" stroke-width="8" stroke-linecap="round"/><circle cx="112" cy="28" r="6" fill="#F4A6B8"/><circle cx="34" cy="80" r="5" fill="#6FA8DC"/></svg></div><div class="world-info"><div class="world-title"><span class="world-emoji">♡</span><span><h3>Gangguan Sistem Pernapasan</h3><p>Kenali dan pahami cara menjaganya.</p></span></div><div class="world-bottom"><span>Kenali beberapa gangguan yang dapat memengaruhi sistem pernapasan.</span></div><a href="#cara-belajar" class="card-link" aria-label="Pelajari subtopik Gangguan Sistem Pernapasan">→</a></div></article>
                <article class="world-card subtopic-card subtopic-mint"><div class="world-visual"><span class="world-label">SUBTOPIK 5</span><svg viewBox="0 0 150 116" aria-hidden="true"><path d="M75 95V56m0 20C56 76 48 63 49 47c16 0 26 8 26 22m0-8c1-16 12-26 28-25 0 15-10 27-28 28" fill="#fff" stroke="#6FA8DC" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/><path d="M75 56c-3-13-1-22 7-30" fill="none" stroke="#6FA8DC" stroke-width="5" stroke-linecap="round"/><circle cx="86" cy="21" r="10" fill="#F9D77E"/><path d="M44 97h62" stroke="#6FA8DC" stroke-width="5" stroke-linecap="round"/></svg></div><div class="world-info"><div class="world-title"><span class="world-emoji">✿</span><span><h3>Menjaga Kesehatan Organ Pernapasan</h3><p>Pilih kebiasaan sehat setiap hari.</p></span></div><div class="world-bottom"><span>Temukan kebiasaan yang membantu menjaga organ pernapasan tetap sehat.</span></div><a href="#cara-belajar" class="card-link" aria-label="Pelajari subtopik Menjaga Kesehatan Organ Pernapasan">→</a></div></article>
            </div>
        </section>

        <section class="gamification-section"><div class="container gamification-inner"><div class="gamification-copy"><div class="section-kicker">LANGKAH KECIL, XP BERTAMBAH</div><h2>Raih XP dan Lihat Peringkatmu</h2><p>Setiap aktivitas dan evaluasi memberikan kesempatan untuk mendapatkan XP. Kumpulkan XP dan lihat peringkatmu di leaderboard.</p></div><div class="gamification-cards"><article class="game-card xp-game"><span class="game-icon">⚡</span><div><h3>XP</h3><p>Kumpulkan poin dari aktivitas belajar dan evaluasi.</p></div></article><article class="game-card board-game"><span class="game-icon">☷</span><div><h3>Leaderboard</h3><p>Lihat peringkat berdasarkan XP yang diperoleh.</p></div></article></div></div></section>

        <section class="cta-section" id="guru"><div class="cta-inner container"><div class="cta-spark cta-spark-left">✦</div><div class="cta-copy"><span class="cta-eyebrow">PETUALANGANMU MENUNGGU</span><h2>Siap Jadi Body Explorer?</h2><p>Mulai petualanganmu dan jelajahi sistem pernapasan manusia bersama JELITA.</p><a class="button button-cta" href="{{ route('belajar') }}">Mulai Petualangan <span aria-hidden="true">→</span></a></div><div class="cta-doodle" aria-hidden="true"><svg viewBox="0 0 220 175"><path d="M55 129h110M75 128l14-40 20-15 23 15 14 40M94 88l15 16 17-16" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><circle cx="110" cy="53" r="25" fill="#f5c75f"/><path d="M97 52h2m23 0h2m-19 12c4 4 9 4 13 0" stroke="#315b89" stroke-width="3" stroke-linecap="round"/><path d="M67 25v12m-6-6h12m77 29v10m-5-5h10" stroke="#b9d9f5" stroke-width="4" stroke-linecap="round"/><path d="m165 101 5 10 11 2-8 7 2 11-10-6-10 6 2-11-8-7 11-2Z" fill="#f5c75f"/></svg></div><div class="cta-spark cta-spark-right">✧</div></div></section>
    </main>
    <footer class="footer container"><a class="brand" href="/"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 5.5c-2.4 0-4.3 1.9-4.3 4.3v7.8h-7a4.2 4.2 0 0 0 0 8.4h7v4.3a4.3 4.3 0 0 0 8.6 0V26h6.2a4.2 4.2 0 0 0 0-8.4h-6.2V9.8A4.3 4.3 0 0 0 20 5.5Z" fill="currentColor"/></svg></span><span class="brand-copy"><strong>JELITA</strong><small>Jelajahi Tubuh Kita</small></span></a><p>Belajar sistem pernapasan jadi petualangan.</p><span class="footer-note">© {{ date('Y') }} JELITA · IPAS Kelas 5</span></footer>
</body>
</html>
