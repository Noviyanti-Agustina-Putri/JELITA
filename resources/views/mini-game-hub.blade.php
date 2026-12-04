<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#F5FAFF">
<meta name="description" content="Pilih permainan belajar tentang udara dan sistem pernapasan di JELITA."><link rel="icon" href="{{ asset('img/jelita-logo-display.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/mini-game-hub.css') }}?v={{ filemtime(public_path('css/mini-game-hub.css')) }}"><title>Mini Game | JELITA</title>
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
<style>.games-locked-notice{padding:16px;border-radius:14px;background:#fff;color:#315b83;text-align:center;font-weight:800}.games-locked-notice a{text-decoration:underline}.game-card.is-locked{cursor:not-allowed;filter:saturate(.65)}.game-lock{position:absolute;z-index:5;right:14px;top:14px;padding:7px 10px;border-radius:999px;background:#fff;color:#344e69;font-size:12px;font-weight:900;box-shadow:0 2px 8px #0002}</style>
</head>
<body>
<header class="hub-header">
    <a class="hub-brand" href="{{ route('home') }}" aria-label="JELITA, beranda"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA, Jelajahi Tubuh Kita"></a>
    <nav class="hub-nav" aria-label="Navigasi utama">
        <a href="{{ route('home') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Beranda</span></a>
        <a class="active" href="{{ route('mini-game') }}" aria-current="page"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8h10a4 4 0 0 1 3.8 2.8l1 3.1a2.2 2.2 0 0 1-3.5 2.4l-2.1-1.6H7.8l-2.1 1.6a2.2 2.2 0 0 1-3.5-2.4l1-3.1A4 4 0 0 1 7 8Z"/><path d="M7 10v4m-2-2h4m8-1h.01M18 13h.01"/></svg><span>MINI GAME</span></a>
        <a href="{{ route('materi.index') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H20v17H7.5A3.5 3.5 0 0 0 4 22z"/><path d="M4 5.5V22m4-15h8m-8 4h8"/></svg><span>Materi</span></a>
    </nav>
    <a class="hub-profile" href="{{ route('auth.redirect') }}" aria-label="Buka akun"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.4"/><path d="M5.2 20a6.8 6.8 0 0 1 13.6 0"/></svg></a>
</header>
<main class="hub-main">
    <section class="hub-intro" aria-labelledby="page-title">
        <div class="hero-game-icon" aria-hidden="true"><svg viewBox="0 0 96 64"><path d="M23 12h50a15 15 0 0 1 14.4 10.8l5.2 18a9.4 9.4 0 0 1-14.2 10.5L66 43H30L17.6 51.3A9.4 9.4 0 0 1 3.4 40.8l5.2-18A15 15 0 0 1 23 12Z"/><path d="M28 23v16M20 31h16"/><circle cx="67" cy="27" r="3.5"/><circle cx="76" cy="35" r="3.5"/></svg><i class="spark spark-one"></i><i class="spark spark-two"></i></div>
        <span class="eyebrow">JELAJAHI SAMBIL BERMAIN</span>
        <h1 id="page-title">Mini Game</h1>
        <span class="hero-ribbon">Pilih Permainan</span>
        <p>Belajar tentang udara dan sistem pernapasan lewat permainan yang seru dan menantang!</p>
    </section>

    @if (!$gamesUnlocked)<p class="games-locked-notice" role="status"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Selesaikan semua bagian materi dan kuis untuk membuka permainan. <a href="{{ route('materi.index') }}">Lanjutkan belajar</a></p>@endif
    <section class="game-grid" aria-label="Daftar mini game">
        <a class="game-card game-kelotok {{ !$gamesUnlocked ? 'is-locked' : '' }}" @if ($gamesUnlocked) href="{{ route('mini-game.kelotok') }}" @else aria-disabled="true" @endif>
            @if (!$gamesUnlocked)<span class="game-lock" aria-label="Terkunci"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci</span>@endif
            <div class="game-art art-kelotok" aria-hidden="true"><img class="art-backdrop" src="{{ asset('assets/pixel-art/scene-backdrop.svg') }}" alt=""><img class="art-boat" src="{{ asset('assets/pixel-art/boats/kelotok-topdown.svg') }}" alt=""><img class="art-explorer" src="{{ asset('assets/pixel-art/characters/body-explorer.svg') }}" alt=""><span class="art-ripple ripple-one"></span><span class="art-ripple ripple-two"></span></div>
            <div class="card-copy"><div class="card-heading"><span class="card-number">01</span><span class="game-type">Petualangan</span></div><h2>Petualangan Kelotok: Misi Udara Bersih</h2><p>Jelajahi sungai, hindari asap, dan pelajari hubungan hutan dengan udara bersih.</p><span class="play-button"><svg viewBox="0 0 16 18" aria-hidden="true"><path d="M2 1.5 14 9 2 16.5z"/></svg>Mulai Bermain</span></div>
        </a>
        <a class="game-card game-run {{ !$gamesUnlocked ? 'is-locked' : '' }}" @if ($gamesUnlocked) href="{{ route('mini-game.respiratory-run') }}" @else aria-disabled="true" @endif>
            @if (!$gamesUnlocked)<span class="game-lock" aria-label="Terkunci"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci</span>@endif
            <div class="game-art art-run" aria-hidden="true"><img class="run-thumbnail" src="{{ asset('img/respiratory-run-thumbnail.webp') }}" alt=""></div>
            <div class="card-copy"><div class="card-heading"><span class="card-number">02</span><span class="game-type">Pelari 3D · 3 babak</span></div><h2>BUKAH!</h2><p>Berlari menjelajahi lahan basah Kalimantan, hindari rintangan, kumpulkan pengetahuan tentang sistem pernapasan, dan waspadai kejaran biawak di setiap perjalanan!</p><span class="play-button"><svg viewBox="0 0 16 18" aria-hidden="true"><path d="M2 1.5 14 9 2 16.5z"/></svg>Mulai Bermain</span></div>
        </a>
        <a class="game-card game-puzzle {{ !$gamesUnlocked ? 'is-locked' : '' }}" @if ($gamesUnlocked) href="{{ route('mini-game.puzzle-paru') }}" @else aria-disabled="true" @endif>
            @if (!$gamesUnlocked)<span class="game-lock" aria-label="Terkunci"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci</span>@endif
            <div class="game-art art-puzzle" aria-hidden="true"><img class="puzzle-thumb-img" src="{{ asset('assets/tebak-organ/percabangan-saluran.png') }}" alt=""><span class="puzzle-piece-badge piece-one"></span><span class="puzzle-piece-badge piece-two"></span></div>
            <div class="card-copy"><div class="card-heading"><span class="card-number">03</span><span class="game-type">Puzzle 2D · 3 level</span></div><h2>Puzzle Paru-Paru</h2><p>Susun potongan gambar paru-paru dari 4 hingga 16 bagian dan kenali organ pernapasan manusia!</p><span class="play-button"><svg viewBox="0 0 16 18" aria-hidden="true"><path d="M2 1.5 14 9 2 16.5z"/></svg>Mulai Bermain</span></div>
        </a>
        <a class="game-card game-ladder {{ !$gamesUnlocked ? 'is-locked' : '' }}" @if ($gamesUnlocked) href="{{ route('mini-game.breath-ladder.show') }}" @else aria-disabled="true" @endif>
            @if (!$gamesUnlocked)<span class="game-lock" aria-label="Terkunci"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci</span>@endif
            <div class="game-art art-ladder" aria-hidden="true"><span class="board-path path-one"></span><span class="board-path path-two"></span><img class="board-ladder" src="{{ asset('assets/breath-ladder/ladder.svg') }}" alt=""><img class="board-dice" src="{{ asset('assets/breath-ladder/dice-6.svg') }}" alt=""><img class="board-pawn pawn-blue" src="{{ asset('assets/breath-ladder/pawn-oxy.svg') }}" alt=""><img class="board-pawn pawn-pink" src="{{ asset('assets/breath-ladder/pawn-explorer.svg') }}" alt=""><span class="board-heart">♡</span></div>
            <div class="card-copy"><div class="card-heading"><span class="card-number">04</span><span class="game-type">Papan edukasi · solo / 2 pemain</span></div><h2>Ular Tangga</h2><p>Lempar dadu, jelajahi 40 petak, dan uji pengetahuan tentang pernapasan serta udara bersih.</p><span class="play-button"><svg viewBox="0 0 16 18" aria-hidden="true"><path d="M2 1.5 14 9 2 16.5z"/></svg>Mulai Bermain</span></div>
        </a>
        <a class="game-card game-memory {{ !$gamesUnlocked ? 'is-locked' : '' }}" @if ($gamesUnlocked) href="{{ route('mini-game.memory-flip-card') }}" @else aria-disabled="true" @endif>
            @if (!$gamesUnlocked)<span class="game-lock" aria-label="Terkunci"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci</span>@endif
            <div class="game-art art-memory" aria-hidden="true"><img src="{{ asset('img/pernapasan.jpg') }}" alt=""><span class="memory-thumb-card thumb-one">?</span><span class="memory-thumb-card thumb-two">?</span><span class="memory-thumb-card thumb-three">?</span></div>
            <div class="card-copy"><div class="card-heading"><span class="card-number">05</span><span class="game-type">Edukasi · Puzzle</span></div><h2>Kartu Memori</h2><p>Latih daya ingatmu dengan mencocokkan gambar organ sistem pernapasan!</p><span class="play-button"><svg viewBox="0 0 16 18" aria-hidden="true"><path d="M2 1.5 14 9 2 16.5z"/></svg>Mulai Bermain</span></div>
        </a>
        <a class="game-card game-organ {{ !$gamesUnlocked ? 'is-locked' : '' }}" @if ($gamesUnlocked) href="{{ route('mini-game.tebak-organ.show') }}" @else aria-disabled="true" @endif>
            @if (!$gamesUnlocked)<span class="game-lock" aria-label="Terkunci"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display:inline-block;vertical-align:middle;flex:none"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> Terkunci</span>@endif
            <div class="game-art art-organ" aria-hidden="true"><img src="{{ asset('img/pernapasan.png') }}" alt=""></div>
            <div class="card-copy"><div class="card-heading"><span class="card-number">06</span><span class="game-type">Tebak kata · 9 organ</span></div><h2>Tebak Organ: Lengkapi Huruf</h2><p>Amati gambar, lengkapi huruf, dan kenali organ pernapasan.</p><span class="play-button"><svg viewBox="0 0 16 18" aria-hidden="true"><path d="M2 1.5 14 9 2 16.5z"/></svg>Mulai Bermain</span></div>
        </a>
    </section>
</main>
<footer class="hub-footer"><span>JELITA · Jelajahi Tubuh Kita</span><span>Media Pembelajaran IPAS Kelas VI SD</span></footer>
</body>
</html>
