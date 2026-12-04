@php
$memoryOrgans = [
    ["name" => "Hidung", "file" => "hidung.glb", "description" => "Udara masuk melalui hidung. Rambut halus dan lendir membantu menyaring sebagian debu, serta menghangatkan dan melembapkan udara."],
    ["name" => "Faring", "file" => "faring.glb", "description" => "Faring berada di belakang hidung dan mulut. Bagian ini menjadi jalur udara menuju laring."],
    ["name" => "Laring", "file" => "laring.glb", "description" => "Laring menghubungkan faring dengan trakea dan menjadi bagian dari saluran udara."],
    ["name" => "Trakea", "file" => "trakea.glb", "description" => "Trakea membawa udara dari laring menuju bronkus. Lendir dan rambut getar membantu menangkap partikel."],
    ["name" => "Bronkus", "file" => "lung-anatomy-3d-model.glb", "description" => "Bronkus adalah dua cabang trakea yang membawa udara ke paru-paru kanan dan kiri. Model yang ditampilkan adalah model anatomi sistem pernapasan dari materi JELITA karena belum tersedia model bronkus terpisah."],
    ["name" => "Bronkiolus", "file" => "bronkiolus.glb", "description" => "Bronkiolus adalah cabang kecil dari bronkus yang membawa udara menuju alveolus."],
    ["name" => "Alveolus", "file" => "alveolus.glb", "description" => "Alveolus adalah kantung udara kecil di paru-paru. Di sinilah oksigen berpindah ke darah dan karbon dioksida berpindah ke udara."],
    ["name" => "Paru-paru kanan", "file" => "paru_paru_kanan.glb", "description" => "Paru-paru kanan berada di sisi kanan tubuh. Di dalamnya, bronkus bercabang menjadi saluran yang lebih kecil."],
    ["name" => "Paru-paru kiri", "file" => "paru_paru_kiri.glb", "description" => "Paru-paru kiri berada di sisi kiri tubuh. Bersama paru-paru kanan, organ ini menjadi tempat berakhirnya cabang saluran udara."],
    ["name" => "Diafragma", "file" => "diafragma.glb", "description" => "Diafragma adalah otot di bawah paru-paru. Saat menarik napas, otot ini berkontraksi dan bergerak turun."],
];
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/memory-flip-card.css') }}?v={{ filemtime(public_path('css/memory-flip-card.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
    <script src="{{ asset('js/memory-flip-card.js') }}?v={{ filemtime(public_path('js/memory-flip-card.js')) }}" defer></script>
    <title>Memory Flip Card | JELITA</title>
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body>
<header class="memory-header">
    <a class="memory-back jelita-back-button" href="{{ route('mini-game') }}" aria-label="Kembali ke daftar mini-game">Kembali</a>
    <a class="memory-brand" href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA - Jelajahi Tubuh Kita"></a>
</header>
<main class="memory-main" id="memoryGame" data-model-base="{{ asset('models') }}" data-models='@json($memoryOrgans)'>
    <section class="memory-intro" id="introScreen">
        <div class="memory-kicker"><span></span> JELAJAHI SAMBIL BERMAIN</div>
        <h1>MEMORY <em>FLIP CARD</em></h1>
        <p class="memory-instruction">Temukan pasangan gambar organ pernapasan yang sama! Buka dua kartu setiap giliran dan ingat posisi gambarnya.</p>
        <div class="memory-intro-art" aria-hidden="true"><img src="{{ asset('img/pernapasan.jpg') }}" alt=""><span class="intro-card intro-card-back">?</span><span class="intro-card intro-card-front">JELITA</span></div>
        <div class="difficulty-panel" aria-labelledby="difficultyTitle">
            <h2 id="difficultyTitle">Pilih Tingkat Kesulitan</h2>
            <div class="difficulty-options">
                <button class="difficulty-option selected" type="button" data-level="easy" aria-pressed="true"><strong>Mudah</strong><span>6 pasangan · 12 kartu</span></button>
                <button class="difficulty-option" type="button" data-level="medium" aria-pressed="false"><strong>Sedang</strong><span>8 pasangan · 16 kartu</span></button>
                <button class="difficulty-option" type="button" data-level="hard" aria-pressed="false"><strong>Sulit</strong><span>10 pasangan · 20 kartu</span></button>
            </div>
            <p class="memory-mode"><span>MODE SOLO</span> Cari semua pasangan dengan langkah dan waktu sesedikit mungkin.</p>
            <button class="memory-primary" id="startGame" type="button">Mulai Bermain</button>
        </div>
        <p class="memory-asset-note">Kartu memakai model 3D organ yang sama dengan materi JELITA. Model dimuat saat kartu dibuka agar halaman awal tetap ringan. Bronkus memakai model anatomi sistem pernapasan karena belum ada model bronkus terpisah.</p>
    </section>

    <section class="game-screen" id="gameScreen" hidden aria-labelledby="gameTitle">
        <div class="game-topline"><a href="{{ route('mini-game') }}" class="text-back jelita-back-button">Kembali</a><div class="game-controls"><button class="music-button" id="musicToggle" type="button" aria-pressed="true" aria-label="Matikan musik latar">♫ Musik: aktif</button><button class="restart-button" id="restartGame" type="button">↻ Mulai Ulang</button></div></div>
        <div class="game-title-row"><div><span class="memory-kicker"><span></span> MODE SOLO · <b id="currentLevelName">MUDAH</b></span><h1 id="gameTitle">Memory Flip Card</h1></div><p>Ingat letak organ dan temukan semua pasangannya.</p></div>
        <div class="memory-stats" aria-live="polite">
            <div class="stat-chip"><span>Skor</span><strong id="scoreValue">0</strong></div>
            <div class="stat-chip"><span>Waktu</span><strong id="timerValue">00:00</strong></div>
            <div class="stat-chip"><span>Langkah</span><strong id="movesValue">0</strong></div>
            <div class="stat-chip"><span>Pasangan</span><strong><span id="matchedValue">0</span>/<span id="totalValue">6</span></strong></div>
            <div class="stat-chip"><span>Akurasi</span><strong id="accuracyValue">0%</strong></div>
        </div>
        <p class="game-feedback" id="gameFeedback" role="status">Pilih satu kartu untuk memulai.</p>
        <div class="card-grid" id="cardGrid" aria-label="Kartu organ pernapasan"></div>
    </section>
</main>
<div class="result-overlay" id="resultOverlay" hidden>
    <section class="result-dialog" role="dialog" aria-modal="true" aria-labelledby="resultTitle">
        <div class="result-medal" aria-hidden="true">★</div><span class="memory-kicker"><span></span> PERMAINAN SELESAI</span>
        <h2 id="resultTitle">HEBAT, KAMU BERHASIL!</h2><p>Semua pasangan organ berhasil ditemukan.</p>
        <div class="result-stats"><div><span>Skor akhir</span><strong id="finalScore">0</strong></div><div><span>Langkah</span><strong id="finalMoves">0</strong></div><div><span>Waktu</span><strong id="finalTime">00:00</strong></div><div><span>Akurasi</span><strong id="finalAccuracy">0%</strong></div></div>
        <div class="result-actions"><button class="memory-primary" id="playAgain" type="button">Main Lagi</button><a class="memory-secondary jelita-back-button" href="{{ route('mini-game') }}">Kembali</a></div>
    </section>
</div>
<style>
.game-controls{display:flex;align-items:center;gap:9px}
.music-button{padding:9px 15px;border:1px solid #cfe2f1;border-radius:12px;background:#fff;color:#387eb2;font:inherit;font-weight:900;cursor:pointer}
.music-button:hover{background:#eff8ff}
.music-button[aria-pressed="false"]{color:#71869a;background:#f7fafc}
@media(max-width:420px){.game-controls{gap:6px}.music-button,.restart-button{padding:8px 10px;font-size:12px}}
</style>
<audio id="backgroundMusic" loop preload="none">
    <source src="{{ asset('assets/audio/memory-flip-card-background.mpeg') }}" type="audio/mpeg">
</audio>
</body>
</html>
