<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Susun potongan gambar paru-paru dan kenali organ pernapasan manusia dalam mini game Puzzle Paru-Paru JELITA.">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/puzzle-paru.css') }}?v={{ filemtime(public_path('css/puzzle-paru.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
    <title>Puzzle Paru-Paru | JELITA</title>
</head>
<body
    data-puzzle-image="{{ asset('assets/tebak-organ/percabangan-saluran.png') }}"
    data-progress-url="{{ route('mini-game.puzzle-paru.progress') }}"
    data-total-xp="{{ $totalXp }}"
>
    <audio id="background-music" loop preload="auto">
        <source src="{{ asset('assets/audio/breath-hunter-background.mpeg') }}" type="audio/mpeg">
    </audio>

    <header class="pp-header">
        <a class="pp-brand" href="{{ route('mini-game') }}" aria-label="JELITA, Mini Game">
            <img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA — Jelajahi Tubuh Kita">
            <span class="pp-brand-tag">PUZZLE PARU-PARU</span>
        </a>
        <div class="pp-header-actions">
            <span class="pp-xp-pill" aria-label="Total XP">★ <b id="header-xp">{{ number_format($totalXp, 0, ',', '.') }}</b> XP</span>
            <button type="button" class="pp-icon-btn" id="music-toggle" aria-pressed="true" aria-label="Matikan musik latar">♫ Musik: aktif</button>
            <button type="button" class="pp-icon-btn" id="sfx-toggle" aria-pressed="true" aria-label="Matikan efek suara">🔊 Suara: aktif</button>
            <a class="jelita-back-button pp-exit-link" href="{{ route('mini-game') }}">Kembali</a>
        </div>
    </header>

    <main class="pp-main">
        <!-- A. HALAMAN AWAL -->
        <section id="intro" class="pp-intro" aria-labelledby="intro-title">
            <div class="pp-intro-copy">
                <span class="pp-eyebrow">MINI GAME EDUKASI · IPAS KELAS VI</span>
                <h1 id="intro-title">PUZZLE PARU-PARU</h1>
                <p class="pp-tagline">Susun Organ, Kenali Pernapasan!</p>
                <p class="pp-desc">Yuk, susun potongan gambar paru-paru dan kenali organ pernapasan manusia!</p>

                <div class="pp-level-badges" aria-label="Tingkat kesulitan">
                    <span class="pp-chip pp-chip--blue"><b>Level 1 · Mudah</b> 4 potongan</span>
                    <span class="pp-chip pp-chip--teal"><b>Level 2 · Sedang</b> 9 potongan</span>
                    <span class="pp-chip pp-chip--pink"><b>Level 3 · Menantang</b> 16 potongan</span>
                </div>

                <div class="pp-intro-actions">
                    <button type="button" class="pp-btn pp-btn-primary" id="start-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2a3 3 0 0 0-3 3v1H6a2 2 0 0 0-2 2v3h1a2.5 2.5 0 0 1 0 5H4v3a2 2 0 0 0 2 2h3v-1a2.5 2.5 0 0 1 5 0v1h3a2 2 0 0 0 2-2v-3h-1a2.5 2.5 0 0 1 0-5h1V8a2 2 0 0 0-2-2h-3V5a3 3 0 0 0-3-3Z"/></svg>
                        <span>Mulai Bermain</span>
                    </button>
                    <button type="button" class="pp-btn pp-btn-secondary" id="select-level-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/></svg>
                        <span>Pilih Level</span>
                    </button>
                    <button type="button" class="pp-btn pp-btn-text" id="how-to-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H20v17H7.5A3.5 3.5 0 0 0 4 22z"/><path d="M4 5.5V22m4-14h7m-7 4h5"/></svg>
                        <span>Cara Bermain</span>
                    </button>
                </div>

                <p class="pp-progress-note" id="intro-progress-summary">Progres tersimpan: 0 dari 3 level selesai.</p>
            </div>

            <div class="pp-intro-art">
                <div class="pp-art-card">
                    <span class="pp-art-tag pp-art-tag--trakea">Trakea</span>
                    <span class="pp-art-tag pp-art-tag--bronkus">Bronkus</span>
                    <span class="pp-art-tag pp-art-tag--paru">Paru-paru</span>
                    <img
                        src="{{ asset('assets/tebak-organ/percabangan-saluran.png') }}"
                        alt="Ilustrasi paru-paru, trakea, dan cabang bronkus manusia"
                    >
                </div>
            </div>
        </section>

        <!-- B. HALAMAN PERMAINAN -->
        <section id="game" class="pp-game" hidden aria-labelledby="game-title">
            <div class="pp-game-bar">
                <div class="pp-game-heading">
                    <span class="pp-eyebrow" id="level-kicker">LEVEL 1 · MUDAH</span>
                    <h1 id="game-title">PUZZLE PARU-PARU</h1>
                </div>

                <div class="pp-hud-stats">
                    <div class="pp-stat-pill pp-stat-pill--score">✦ Skor: <b id="score-value">0</b></div>
                    <div class="pp-stat-pill pp-stat-pill--xp">★ XP: <b id="xp-value">{{ number_format($totalXp, 0, ',', '.') }}</b></div>
                    <div class="pp-progress-pill">
                        <div class="pp-progress-text">
                            <span>Progres</span>
                            <b id="progress-count">0 / 4 potongan</b>
                        </div>
                        <div class="pp-progress-track"><i id="progress-bar"></i></div>
                    </div>
                </div>

                <div class="pp-game-controls">
                    <button type="button" class="pp-control-btn pp-hint-btn" id="hint-btn">💡 Petunjuk</button>
                    <button type="button" class="pp-control-btn" id="reset-board-btn">↻ Acak Ulang</button>
                    <button type="button" class="pp-control-btn jelita-back-button" id="back-to-intro-btn">Kembali</button>
                </div>
            </div>

            <div class="pp-workspace">
                <section class="pp-board-card" aria-label="Area penyusunan puzzle">
                    <div class="pp-card-head">
                        <h2>Area Puzzle</h2>
                        <span id="board-status" class="pp-board-status">Seret potongan ke posisi yang sesuai</span>
                    </div>
                    <div class="pp-board-wrap" id="puzzle-board-wrap">
                        <canvas id="puzzle-board" aria-label="Papan puzzle paru-paru"></canvas>
                    </div>
                    <div class="pp-feedback" id="game-feedback" role="status" aria-live="polite">
                        Ayo seret potongan gambar paru-paru ke area puzzle!
                    </div>
                </section>

                <aside class="pp-tray-card" aria-label="Potongan gambar puzzle">
                    <div class="pp-card-head">
                        <h2>Potongan Gambar</h2>
                        <span id="tray-remaining" class="pp-tray-count">4 tersisa</span>
                    </div>
                    <p class="pp-tray-tip">Seret potongan ke papan puzzle, atau ketuk potongan lalu ketuk kotak tujuannya.</p>
                    <div class="pp-tray-grid" id="piece-tray"></div>
                </aside>
            </div>
        </section>

        <!-- C. HALAMAN SELESAI -->
        <section id="complete" class="pp-complete" hidden aria-labelledby="complete-title">
            <div class="pp-complete-card">
                <div class="pp-sparkles" aria-hidden="true">
                    <span>✦</span><span>★</span><span>✦</span>
                </div>
                <span class="pp-eyebrow" id="complete-badge">LEVEL SELESAI!</span>
                <h2 id="complete-title">Hebat! Paru-Paru Tersusun Utuh!</h2>

                <div class="pp-complete-body">
                    <div class="pp-complete-image-wrap">
                        <img
                            src="{{ asset('assets/tebak-organ/percabangan-saluran.png') }}"
                            alt="Gambar paru-paru utuh setelah puzzle selesai disusun"
                        >
                    </div>
                    <div class="pp-complete-info">
                        <div class="pp-complete-stats">
                            <div class="pp-complete-stat">
                                <small>Skor Akhir</small>
                                <strong id="complete-score">40</strong>
                            </div>
                            <div class="pp-complete-stat">
                                <small>Potongan Terpasang</small>
                                <strong id="complete-pieces">4 / 4</strong>
                            </div>
                            <div class="pp-complete-stat">
                                <small>XP Diperoleh</small>
                                <strong id="complete-xp">+20 XP</strong>
                            </div>
                        </div>

                        <div class="pp-edu-box">
                            <span class="pp-edu-label">TAHUKAH KAMU?</span>
                            <p id="complete-fact">Paru-paru merupakan organ utama dalam sistem pernapasan. Paru-paru berfungsi sebagai tempat pertukaran oksigen dan karbon dioksida.</p>
                        </div>

                        <p class="pp-save-note" id="complete-save-note" role="status"></p>

                        <div class="pp-complete-actions">
                            <button type="button" class="pp-btn pp-btn-primary" id="next-level-btn">Lanjut Level</button>
                            <button type="button" class="pp-btn pp-btn-secondary" id="replay-btn">Main Lagi</button>
                            <a class="jelita-back-button" id="complete-back-btn" href="{{ route('mini-game') }}">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <dialog id="modal" class="pp-modal" aria-labelledby="modal-title">
        <button type="button" class="pp-modal-close" id="modal-close" aria-label="Tutup">×</button>
        <div id="modal-content"></div>
    </dialog>

    <script>
        window.puzzleParuInitial = {{ \Illuminate\Support\Js::from($progress) }};
    </script>
    <script src="{{ asset('js/puzzle-paru.js') }}?v={{ filemtime(public_path('js/puzzle-paru.js')) }}" defer></script>
</body>
</html>
