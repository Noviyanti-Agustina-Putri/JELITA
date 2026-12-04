<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="description" content="Jelajahi perjalanan udara, kualitas udara, dan kebiasaan sehat dalam game 3D JELITA.">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/respiratory-run.css') }}?v={{ filemtime(public_path('css/respiratory-run.css')) }}">
    <title>BUKAH! | JELITA</title>
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/bukah-home.css') }}?v={{ filemtime(public_path('css/bukah-home.css')) }}">
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body class="bukah-page" data-asset-root="{{ asset('assets/respiratory-run') }}" data-progress-owner="{{ hash_hmac('sha256', 'siswa:'.session('auth_siswa_id'), config('app.key')) }}">
    <header class="rr-header">
        <a class="rr-brand" href="{{ route('mini-game') }}" aria-label="JELITA, BUKAH!"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA — Jelajahi Tubuh Kita"><span class="rr-brand-game">BUKAH!</span></a>
        <nav class="bukah-nav" aria-label="Navigasi game">
            <a href="{{ route('home') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg><span>Beranda</span></a>
            <a class="is-active" href="{{ route('mini-game') }}" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 8h10a4 4 0 0 1 3.8 2.8l1 3.1a2.2 2.2 0 0 1-3.5 2.4l-2.1-1.6H7.8l-2.1 1.6a2.2 2.2 0 0 1-3.5-2.4l1-3.1A4 4 0 0 1 7 8Z"/><path d="M7 10v4m-2-2h4m8-1h.01M18 13h.01"/></svg><span>Petualangan</span></a>
            <a href="{{ route('materi.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H20v17H7.5A3.5 3.5 0 0 0 4 22z"/><path d="M4 5.5V22m4-15h8m-8 4h8"/></svg><span>Materi</span></a>
        </nav>
        <div class="rr-head-actions"><span class="rr-header-chapter" id="headerChapter">PETA LAHAN BASAH</span><button type="button" id="musicButton" class="rr-icon-button" aria-label="Matikan musik latar" aria-pressed="true" title="Musik latar">♫</button><button type="button" id="muteButton" class="rr-icon-button" aria-label="Nyalakan efek suara" aria-pressed="false" title="Efek suara">🔇</button><button type="button" id="pauseButton" class="rr-icon-button" aria-label="Jeda permainan" disabled>Ⅱ</button><a class="rr-exit" href="{{ route('mini-game') }}">Keluar</a></div>
    </header>

    <main class="rr-main">
        <section class="rr-game-shell" aria-label="BUKAH!">
            <canvas id="runCanvas" aria-label="Area permainan 3D. Gunakan tombol panah atau tombol layar untuk bergerak."></canvas>
            <div class="rr-hud" id="gameHud" hidden>
                <div class="rr-hud-top"><div class="rr-chapter-chip"><small id="chapterKicker">CHAPTER 1</small><b id="chapterName">Perjalanan Udara</b></div><div class="rr-hud-stats"><span>POS <b id="checkpointCount">1/3</b></span><span>ORGAN <b id="collectCount">0</b></span><span>❤️ <b id="lifeCount">3</b></span></div></div>
                <div class="rr-progress"><div><span>PROGRES PERJALANAN</span><b id="distanceLabel">0 m</b></div><i><b id="progressBar"></b></i></div>
                <div class="rr-chaser"><span>🦎</span><div><b>Biawak <small id="chaserDistance">10 m</small></b><i><b id="chaserBar"></b></i></div></div>
                <div class="rr-toast" id="gameToast" role="status" aria-live="polite"></div>
                <div class="rr-controls" aria-label="Kontrol permainan"><button data-move="left" aria-label="Pindah ke kiri">Kiri</button><button data-move="jump" aria-label="Lompat">Lompat</button><button data-move="slide" aria-label="Berguling di bawah rintangan">Berguling</button><button data-move="right" aria-label="Pindah ke kanan">Kanan</button></div>
                <div class="rr-keys">A / D KIRI DAN KANAN <span>SPACE LOMPAT</span> S BERGULING</div>
            </div>

            <div class="rr-loading" id="loadingScreen"><div class="rr-spinner"></div><b id="loadingTitle">Menyiapkan petualangan 3D…</b><p id="loadingDetail">Memuat biawak dan lingkungan secara lokal.</p><div class="rr-load-track"><i id="loadProgress"></i></div><small id="loadPercent">0%</small></div>

            <section class="rr-overlay rr-start" id="startScreen" hidden>
                <div class="bukah-scene" aria-hidden="true">
                    <div class="bukah-scene-img"></div>
                    <div class="bukah-scene-scrim"></div>
                    <div class="bukah-clouds">
                        <svg class="bukah-cloud bukah-cloud--left" viewBox="0 0 120 52" fill="none">
                            <path d="M24 44h74a15 15 0 0 0 2-29.8A22 22 0 0 0 58 8a20 20 0 0 0-36 9.5A14 14 0 0 0 24 44Z" fill="#FFFFFF" fill-opacity="0.92"/>
                        </svg>
                        <svg class="bukah-cloud bukah-cloud--right" viewBox="0 0 150 62" fill="none">
                            <path d="M28 52h94a17 17 0 0 0 2-33.8A26 26 0 0 0 74 9a24 24 0 0 0-43 11.5A16 16 0 0 0 28 52Z" fill="#FFFFFF" fill-opacity="0.9"/>
                        </svg>
                    </div>
                    <svg class="bukah-kelotok" viewBox="0 0 200 100" fill="none">
                        <ellipse cx="102" cy="83" rx="74" ry="8" fill="#8DD3C7" fill-opacity="0.55"/>
                        <path d="M24 64c18 14 134 14 156 0l-12 14c-26 9-108 9-132 0L24 64Z" fill="#C98A56" stroke="#6E4627" stroke-width="3" stroke-linejoin="round"/>
                        <path d="M56 62V43h78v19" fill="#E8C28B" stroke="#6E4627" stroke-width="2.5"/>
                        <path d="M48 43l12-14h72l12 14H48Z" fill="#6FA8DC" stroke="#2D4D7E" stroke-width="2.5" stroke-linejoin="round"/>
                        <rect x="66" y="47" width="16" height="10" rx="2" fill="#F5FAFF" stroke="#6E4627" stroke-width="2"/>
                        <rect x="92" y="47" width="16" height="10" rx="2" fill="#F5FAFF" stroke="#6E4627" stroke-width="2"/>
                        <path d="M14 78c16-4 32 4 48 0s32 4 48 0 32 4 48 0 24 4 30 1" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round" stroke-opacity="0.75"/>
                    </svg>
                    <svg class="bukah-foliage-left" viewBox="0 0 220 140" fill="none">
                        <path d="M0 140C10 92 40 62 72 48c-4 34-18 68-42 92H0Z" fill="#63BA6B"/>
                        <path d="M22 140c16-36 48-58 84-62-12 28-32 48-56 62H22Z" fill="#8DD3C7"/>
                        <path d="M62 140c10-22 30-34 54-36-8 16-22 28-38 36H62Z" fill="#4BA25B"/>
                    </svg>
                    <svg class="bukah-foliage-right" viewBox="0 0 240 150" fill="none">
                        <path d="M240 150c-12-48-44-80-80-94 6 36 22 70 48 94h32Z" fill="#5DB667"/>
                        <path d="M214 150c-18-36-52-58-88-60 12 26 32 46 58 60h30Z" fill="#77C97E"/>
                        <circle cx="152" cy="118" r="10" fill="#F4A6B8"/>
                        <circle cx="176" cy="108" r="7" fill="#F9D77E"/>
                    </svg>
                </div>

                <div class="rr-start-copy">
                    <span class="rr-eyebrow">MISI MENYELAMATKAN UDARA BERSIH</span>
                    <div class="bukah-title-row">
                        <h1>BUKAH!</h1>
                        <svg class="bukah-title-lungs" viewBox="0 0 92 78" fill="none" aria-hidden="true">
                            <path d="M46 10v22m0 0-12 9m12-9 12 9" stroke="#2D4D7E" stroke-width="5" stroke-linecap="round"/>
                            <path d="M39 24c-16-4-30 10-31 28-1 14 7 21 18 19 10-2 16-12 16-26 0-10-1-19-3-21Z" fill="#F4A6B8" stroke="#2D4D7E" stroke-width="4" stroke-linejoin="round"/>
                            <path d="M53 24c16-4 30 10 31 28 1 14-7 21-18 19-10-2-16-12-16-26 0-10 1-19 3-21Z" fill="#F4A6B8" stroke="#2D4D7E" stroke-width="4" stroke-linejoin="round"/>
                            <path d="M23 40c4 3 7 8 7 14m39-14c-4 3-7 8-7 14" stroke="#FCE4EC" stroke-width="3.5" stroke-linecap="round"/>
                        </svg>
                        <svg class="bukah-title-spark" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <path d="M18 2 22 14l12 4-12 4-4 12-4-12-12-4 12-4 4-12Z" fill="#F9D77E" stroke="#E0A526" stroke-width="2" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <p class="bukah-tagline">Berlarilah, hindari bahaya, dan selamatkan pernapasanmu!</p>
                    <div class="rr-chapter-preview">
                        <span class="bukah-feature-pill"><span class="bukah-feature-icon bukah-feature-icon--air" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.7 4.3C12 4.3 6.8 8.3 5.5 14c-.3 1.3-.2 2.7.2 4l-2.4 2.4a1 1 0 1 0 1.4 1.4L7 19.5c1.3.4 2.7.5 4 .2 5.7-1.3 9.7-6.5 9.7-12.2 0-.9-.1-1.8-.3-2.5-.2-.4-.5-.7-1-.7h-1.7Zm-7.9 11.4c-.4.4-1 .4-1.4 0-.4-.4-.4-1 0-1.4l4.5-4.5c.4-.4 1-.4 1.4 0 .4.4.4 1 0 1.4l-4.5 4.5Z"/></svg></span><b>Perjalanan udara</b></span>
                        <span class="bukah-feature-pill"><span class="bukah-feature-icon bukah-feature-icon--clean" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M3 8h11a3 3 0 1 0-3-3"/><path d="M4 13h14a3 3 0 1 1-3 3"/><path d="M5 18h7"/></svg></span><b>Misi udara bersih</b></span>
                        <span class="bukah-feature-pill"><span class="bukah-feature-icon bukah-feature-icon--healthy" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 20.6 4.7 13.7A4.9 4.9 0 0 1 11.6 6.8l.4.5.4-.5a4.9 4.9 0 0 1 6.9 6.9L12 20.6Z"/></svg></span><b>Misi hidup sehat</b></span>
                    </div>
                    <div class="bukah-actions">
                        <button type="button" class="rr-primary bukah-btn-start" id="startButton">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 8h11a4 4 0 0 1 3.9 3l.8 3.6a2.3 2.3 0 0 1-3.7 2.3L16.3 15H7.7l-2.2 1.9a2.3 2.3 0 0 1-3.7-2.3l.8-3.6A4 4 0 0 1 6.5 8Z"/><path d="M7.5 10.5v3m-1.5-1.5h3m6.5-.8h.01M17.5 12.8h.01"/></svg>
                            <span>Mulai Petualangan</span>
                            <span class="bukah-btn-play-dot" aria-hidden="true"><svg viewBox="0 0 16 18" fill="currentColor"><path d="M3 1.8 14 9 3 16.2z"/></svg></span>
                        </button>
                        <button type="button" class="rr-primary rr-resume-save bukah-btn-resume" id="continueSaved" hidden>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 5.5A3.5 3.5 0 0 1 6.5 2H12v17H6.5A3.5 3.5 0 0 0 3 22V5.5Z"/><path d="M21 5.5A3.5 3.5 0 0 0 17.5 2H12v17h5.5A3.5 3.5 0 0 1 21 22V5.5Z"/></svg>
                            <span>Lanjutkan Perjalanan</span>
                        </button>
                    </div>
                    <div class="bukah-secondary-row">
                        <button type="button" class="rr-text-button bukah-btn-how" id="howButton">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5.5A3.5 3.5 0 0 1 7.5 2H20v17H7.5A3.5 3.5 0 0 0 4 22z"/><path d="M4 5.5V22m4-14h7m-7 4h5"/></svg>
                            <span>Cara Bermain</span>
                        </button>
                    </div>
                    <p class="rr-offline-note">Aset game disimpan di perangkat ini. Setelah pemuatan selesai, permainan bisa berjalan tanpa koneksi internet.</p>
                </div>

                <div class="rr-hero-badges">
                    <div class="rr-badge-forest">
                        <div class="bukah-card-art bukah-card-art--forest" aria-hidden="true">
                            <svg viewBox="0 0 72 56" fill="none">
                                <ellipse cx="36" cy="48" rx="28" ry="5" fill="#BEE9C4"/>
                                <rect x="21" y="32" width="6" height="16" rx="2" fill="#8B5A3C"/>
                                <rect x="43" y="30" width="7" height="18" rx="2" fill="#7D4E33"/>
                                <circle cx="24" cy="24" r="13" fill="#67BE72"/>
                                <circle cx="46" cy="22" r="15" fill="#4BA85B"/>
                                <circle cx="35" cy="17" r="12" fill="#81CF86"/>
                                <path d="M13 46c2-5 6-8 10-8m26 8c3-4 6-6 10-6" stroke="#4BA85B" stroke-width="2.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <span>Hutan Rawa</span>
                    </div>

                    <div class="bukah-orbit-outer">
                        <svg class="bukah-exclaim" viewBox="0 0 68 58" fill="none" aria-hidden="true">
                            <path d="M18 10 24 34M43 6 40 31" stroke="#FFFFFF" stroke-width="11" stroke-linecap="round"/>
                            <circle cx="26" cy="46" r="6" fill="#FFFFFF"/>
                            <circle cx="39" cy="43" r="6" fill="#FFFFFF"/>
                            <path d="M18 10 24 34M43 6 40 31" stroke="#EC6895" stroke-width="6.5" stroke-linecap="round"/>
                            <circle cx="26" cy="46" r="3.6" fill="#EC6895"/>
                            <circle cx="39" cy="43" r="3.6" fill="#EC6895"/>
                        </svg>
                        <svg class="bukah-star bukah-star--top" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <path d="M18 2 22 14l12 4-12 4-4 12-4-12-12-4 12-4 4-12Z" fill="#F9D77E" stroke="#DF9E23" stroke-width="2" stroke-linejoin="round"/>
                        </svg>
                        <svg class="bukah-star bukah-star--left" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                            <path d="M18 2 22 14l12 4-12 4-4 12-4-12-12-4 12-4 4-12Z" fill="#F9D77E" stroke="#DF9E23" stroke-width="2" stroke-linejoin="round"/>
                        </svg>
                        <div class="rr-badge-player">
                            <div class="bukah-mascot-crop">
                                <img class="bukah-mascot-img" src="{{ asset('img/bukah-mascot.jpg') }}" alt="Penjelajah cilik dan teman biawak">
                            </div>
                            <span class="bukah-ribbon">Penjelajah &amp; Teman Biawak</span>
                        </div>
                    </div>

                    <div class="rr-badge-river">
                        <div class="bukah-card-art bukah-card-art--river" aria-hidden="true">
                            <svg viewBox="0 0 72 56" fill="none">
                                <rect width="72" height="56" rx="10" fill="#DCF2FD"/>
                                <path d="M0 30c18-5 44-5 72 0v26H0V30Z" fill="#9DD6A6"/>
                                <path d="M26 26c9 6-6 14 2 22 4 4 10 6 16 8H18c-8-4-11-11-3-18 6-5 6-9 11-12Z" fill="#6FA8DC"/>
                                <path d="M23 39c6 1 9 5 7 9" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-opacity="0.7"/>
                                <rect x="44" y="19" width="14" height="10" rx="1.5" fill="#E8BE8B" stroke="#8B5A3C" stroke-width="1.5"/>
                                <path d="M42 20 51 12l9 8H42Z" fill="#D57A5B" stroke="#8B5A3C" stroke-width="1.5" stroke-linejoin="round"/>
                                <circle cx="14" cy="21" r="7" fill="#5CB668"/>
                                <circle cx="22" cy="23" r="5.5" fill="#77CA7F"/>
                            </svg>
                        </div>
                        <span>Sungai Kalimantan</span>
                    </div>
                </div>
            </section>

            <section class="rr-overlay" id="characterScreen" hidden><div class="rr-card rr-character-screen"><span class="rr-eyebrow">PILIH TEMAN PETUALANGANMU</span><h2>Pilih Karaktermu!</h2><p>Siapa yang akan menemanimu menjelajahi petualangan udara bersih?</p><div class="rr-character-options"><button type="button" class="rr-character-option" id="boyCharacterCard"><span class="rr-character-silhouette"><img class="rr-character-preview" id="boyCharacterPreview" alt="Pratinjau karakter anak laki-laki 3D" hidden><span class="rr-character-fallback" id="boyCharacterFallback" aria-hidden="true"><svg viewBox="0 0 64 76" fill="none"><circle cx="32" cy="24" r="14" fill="#F2C8A2"/><path d="M18 22c2-9 9-13 15-13 8 0 13 5 13 13-4-4-9-5-14-5s-10 1-14 5Z" fill="#4A3528"/><path d="M16 68c1-15 8-24 16-24s15 9 16 24H16Z" fill="#6FA8DC"/></svg></span></span><b>Anak laki-laki</b><small id="boyUnavailable" hidden>✓ Terpilih</small><small>Penjelajah 3D</small></button><button type="button" class="rr-character-option" id="girlCharacterCard"><span class="rr-character-silhouette"><img class="rr-character-preview" id="girlCharacterPreview" alt="Pratinjau karakter anak perempuan 3D" hidden><span class="rr-character-fallback" id="girlCharacterFallback" aria-hidden="true"><svg viewBox="0 0 64 76" fill="none"><circle cx="32" cy="24" r="14" fill="#FAD2BE"/><path d="M17 26c1-11 8-17 15-17s14 6 15 17c-4-4-8-6-15-6s-11 2-15 6Z" fill="#494446"/><path d="M16 68c2-15 8-24 16-24s14 9 16 24H16Z" fill="#A8C4E0"/><path d="M18 68l3-10h22l3 10H18Z" fill="#B64952"/></svg></span></span><b>Anak perempuan</b><small id="girlCharacterSelected" hidden>✓ Terpilih</small><small>Model 3D</small></button></div><div class="rr-character-actions"><button type="button" class="rr-text-button jelita-back-button" id="characterBackButton">Kembali</button><button type="button" class="rr-primary" id="characterStartButton" disabled>Mulai Petualangan</button></div></div></section>

            <section class="rr-overlay rr-instructions" id="instructionsScreen" hidden><div class="rr-card"><span class="rr-eyebrow">SIAP BERLARI?</span><h2>Cara bermain</h2><div class="rr-instruction-grid"><p>Tombol A dan D<b>Pindah tiga jalur</b></p><p>Tombol SPACE<b>Melompati kayu</b></p><p>Tombol S<b>Berguling di bawah dahan rendah</b></p><p>🎓 <b>Kuis muncul di 500, 1.000, dan 1.500 m setiap chapter</b></p><p>🌫️ <b>Hindari asap dan pilih jalur yang bersih</b></p><p>🦎 <b>Tersandung membuat biawak mendekat. Tabrakan lagi saat dekat berarti tertangkap.</b></p></div><button class="rr-primary jelita-back-button" type="button" id="instructionsBack">Kembali</button></div></section>

            <section class="rr-overlay" id="quizScreen" hidden aria-modal="true" role="dialog" aria-labelledby="quizTitle"><div class="rr-card rr-quiz-card"><div class="rr-quiz-top"><span class="rr-eyebrow" id="quizPart">POS KUIS</span><span id="quizCounter">POS 1</span></div><h2 id="quizTitle">Pertanyaan</h2><p id="quizQuestion"></p><div class="rr-answer-list" id="answerList"></div><div class="rr-hint-box" id="hintBox" hidden></div><div class="rr-quiz-actions"><button type="button" class="rr-text-button" id="hintButton">Bantu aku!</button><button type="button" class="rr-primary" id="checkAnswer" disabled>Periksa jawaban</button></div><div class="rr-feedback" id="quizFeedback" hidden></div><button type="button" class="rr-primary rr-continue" id="continueButton" hidden>Lanjut berlari</button></div></section>

            <section class="rr-overlay" id="pauseScreen" hidden><div class="rr-card rr-small-card"><span class="rr-eyebrow">WAKTU ISTIRAHAT</span><h2>Permainan dijeda</h2><p>Tarik napas sebentar. Perjalananmu menunggu.</p><button type="button" class="rr-primary" id="resumeButton">Lanjutkan</button></div></section>

            <section class="rr-overlay" id="resultScreen" hidden><div class="rr-card rr-result-card"><span class="rr-result-icon" id="resultIcon">🌟</span><span class="rr-eyebrow" id="resultKicker">PETUALANGAN SELESAI</span><h2 id="resultTitle">Hebat!</h2><p id="resultCopy"></p><div class="rr-result-stats rr-result-stats-wide"><span><b id="resultDistance">0 m</b>Jarak</span><span><b id="resultOrgans">0</b>Organ</span><span><b id="resultObjects">0</b>Objek</span><span><b id="resultCorrect">0</b>Jawaban benar</span><span><b id="resultWrong">0</b>Jawaban salah</span><span><b id="resultChapter">1</b>Chapter</span></div><div class="rr-result-learn" id="resultLearning"></div><div class="rr-result-actions"><button type="button" class="rr-primary" id="restartButton">Main lagi</button><a class="rr-result-leave" href="{{ route('mini-game') }}">Keluar</a></div><button type="button" class="rr-text-button rr-result-exit" id="learningButton">Lihat hasil belajar</button></div></section>
        </section>
        <footer class="rr-footer"><span>JELITA · IPAS Kelas V SD</span><a href="{{ route('materi.index') }}">Buka materi pembelajaran</a><span id="runStatus" role="status">Menyiapkan aset lokal…</span></footer>
    </main>
    <script>window.studentGameSyncConfig = {{ \Illuminate\Support\Js::from(['state' => $gameProgress, 'key' => 'jelita-respiratory-run-progress:'.hash_hmac('sha256', 'siswa:'.session('auth_siswa_id'), config('app.key')), 'url' => route('mini-game.progress.save', $gameKey), 'csrf' => csrf_token()]) }};</script>
    <script src="{{ asset('js/student-game-sync.js') }}?v={{ filemtime(public_path('js/student-game-sync.js')) }}"></script>
    <script type="module" src="{{ asset('js/respiratory-run/main.js') }}?v={{ filemtime(public_path('js/respiratory-run/main.js')) }}"></script>
<audio id="backgroundMusic" loop preload="none"><source src="{{ asset('assets/audio/respiratory-run-background.mpeg') }}" type="audio/mpeg"></audio>
</body>
</html>
