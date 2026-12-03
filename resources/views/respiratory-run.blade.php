<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="description" content="Jelajahi perjalanan udara, kualitas udara, dan kebiasaan sehat dalam game 3D JELITA.">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="stylesheet" href="{{ asset('css/respiratory-run.css') }}">
    <title>Respiratory Run | JELITA</title>
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
</head>
<body data-asset-root="{{ asset('assets/respiratory-run') }}" data-progress-owner="{{ hash_hmac('sha256', 'siswa:'.session('auth_siswa_id'), config('app.key')) }}">
    <header class="rr-header">
        <a class="rr-brand" href="{{ route('mini-game') }}"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA"><span><b>JELITA</b><small>RESPIRATORY RUN</small></span></a>
        <div class="rr-head-actions"><span class="rr-header-chapter" id="headerChapter">PETA LAHAN BASAH</span><button type="button" id="musicButton" class="rr-icon-button" aria-label="Matikan musik latar" aria-pressed="true" title="Musik latar">♫</button><button type="button" id="muteButton" class="rr-icon-button" aria-label="Matikan suara" title="Suara">♫</button><button type="button" id="pauseButton" class="rr-icon-button" aria-label="Jeda permainan" disabled>Ⅱ</button><a class="rr-exit" href="{{ route('mini-game') }}">Keluar</a></div>
    </header>

    <main class="rr-main">
        <section class="rr-game-shell" aria-label="Respiratory Run">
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
                <div class="rr-start-copy"><span class="rr-eyebrow">MISI MENYELAMATKAN UDARA BERSIH</span><h1>Respiratory <em>Run</em></h1><p>Berlarilah, hindari bahaya, dan selamatkan pernapasanmu!</p><div class="rr-chapter-preview"><span>🌿 <b>Perjalanan udara</b></span><span>💨 <b>Misi udara bersih</b></span><span>🌱 <b>Misi hidup sehat</b></span></div><button type="button" class="rr-primary" id="startButton">Mulai petualangan</button><button type="button" class="rr-primary rr-resume-save" id="continueSaved" hidden>Lanjutkan perjalanan</button><button type="button" class="rr-text-button" id="howButton">Cara bermain</button><p class="rr-offline-note">Aset game disimpan di perangkat ini. Setelah pemuatan selesai, permainan bisa berjalan tanpa koneksi internet.</p></div>
                <div class="rr-hero-badges"><div class="rr-badge-forest">🌳<span>Hutan rawa</span></div><div class="rr-badge-player"><span class="rr-mini-explorer">🧢</span><span class="rr-mini-monitor">🦎</span><small>Penjelajah &amp; teman biawak</small></div><div class="rr-badge-river">🌊<span>Sungai Kalimantan</span></div></div>
            </section>

            <section class="rr-overlay" id="characterScreen" hidden><div class="rr-card rr-character-screen"><span class="rr-eyebrow">PILIH TEMAN PETUALANGANMU</span><h2>Pilih Karaktermu!</h2><p>Siapa yang akan menemanimu menjelajahi petualangan udara bersih?</p><div class="rr-character-options"><button type="button" class="rr-character-option" id="boyCharacterCard"><span class="rr-character-silhouette">🧒</span><b>Anak laki-laki</b><small id="boyUnavailable" hidden>✓ Terpilih</small><small>Penjelajah 3D</small></button><button type="button" class="rr-character-option" id="girlCharacterCard"><span class="rr-character-silhouette">👧</span><b>Anak perempuan</b><small id="girlCharacterSelected" hidden>✓ Terpilih</small><small>Model 3D</small></button></div><div class="rr-character-actions"><button type="button" class="rr-text-button jelita-back-button" id="characterBackButton">Kembali</button><button type="button" class="rr-primary" id="characterStartButton" disabled>Mulai Petualangan</button></div></div></section>

            <section class="rr-overlay rr-instructions" id="instructionsScreen" hidden><div class="rr-card"><span class="rr-eyebrow">SIAP BERLARI?</span><h2>Cara bermain</h2><div class="rr-instruction-grid"><p>Tombol A dan D<b>Pindah tiga jalur</b></p><p>Tombol SPACE<b>Melompati kayu</b></p><p>Tombol S<b>Berguling di bawah dahan rendah</b></p><p>🎓 <b>Kuis muncul di 500, 1.000, dan 1.500 m setiap chapter</b></p><p>🌫️ <b>Hindari asap dan pilih jalur yang bersih</b></p><p>🦎 <b>Tersandung membuat biawak mendekat. Tabrakan lagi saat dekat berarti tertangkap.</b></p></div><button class="rr-primary jelita-back-button" type="button" id="instructionsBack">Kembali</button></div></section>

            <section class="rr-overlay" id="quizScreen" hidden aria-modal="true" role="dialog" aria-labelledby="quizTitle"><div class="rr-card rr-quiz-card"><div class="rr-quiz-top"><span class="rr-eyebrow" id="quizPart">POS KUIS</span><span id="quizCounter">POS 1</span></div><h2 id="quizTitle">Pertanyaan</h2><p id="quizQuestion"></p><div class="rr-answer-list" id="answerList"></div><div class="rr-hint-box" id="hintBox" hidden></div><div class="rr-quiz-actions"><button type="button" class="rr-text-button" id="hintButton">Bantu aku!</button><button type="button" class="rr-primary" id="checkAnswer" disabled>Periksa jawaban</button></div><div class="rr-feedback" id="quizFeedback" hidden></div><button type="button" class="rr-primary rr-continue" id="continueButton" hidden>Lanjut berlari</button></div></section>

            <section class="rr-overlay" id="pauseScreen" hidden><div class="rr-card rr-small-card"><span class="rr-eyebrow">WAKTU ISTIRAHAT</span><h2>Permainan dijeda</h2><p>Tarik napas sebentar. Perjalananmu menunggu.</p><button type="button" class="rr-primary" id="resumeButton">Lanjutkan</button></div></section>

            <section class="rr-overlay" id="resultScreen" hidden><div class="rr-card rr-result-card"><span class="rr-result-icon" id="resultIcon">🌟</span><span class="rr-eyebrow" id="resultKicker">PETUALANGAN SELESAI</span><h2 id="resultTitle">Hebat!</h2><p id="resultCopy"></p><div class="rr-result-stats rr-result-stats-wide"><span><b id="resultDistance">0 m</b>Jarak</span><span><b id="resultOrgans">0</b>Organ</span><span><b id="resultObjects">0</b>Objek</span><span><b id="resultCorrect">0</b>Jawaban benar</span><span><b id="resultWrong">0</b>Jawaban salah</span><span><b id="resultChapter">1</b>Chapter</span></div><div class="rr-result-learn" id="resultLearning"></div><button type="button" class="rr-primary" id="restartButton">Main lagi</button><button type="button" class="rr-text-button rr-result-exit" id="learningButton">Lihat hasil belajar</button><a class="rr-text-button rr-result-exit jelita-back-button" href="{{ route('mini-game') }}">Kembali</a></div></section>
        </section>
        <footer class="rr-footer"><span>JELITA · IPAS Kelas V SD</span><a href="{{ route('materi.index') }}">Buka materi pembelajaran</a><span id="runStatus" role="status">Menyiapkan aset lokal…</span></footer>
    </main>
    <script type="module" src="{{ asset('js/respiratory-run/main.js') }}?v={{ filemtime(public_path('js/respiratory-run/main.js')) }}"></script>
<audio id="backgroundMusic" loop preload="none"><source src="{{ asset('assets/audio/respiratory-run-background.mpeg') }}" type="audio/mpeg"></audio>
</body>
</html>
