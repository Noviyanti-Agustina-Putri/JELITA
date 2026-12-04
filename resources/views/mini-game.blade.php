<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="description" content="Coba simulasi perjalanan udara menuju paru-paru sebagai Body Explorer di mini game JELITA.">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="stylesheet" href="{{ asset('css/mini-game.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <script src="{{ asset('js/mini-game.js') }}" defer></script>
    <title>Apa yang Terjadi pada Paru-Paruku? | JELITA</title>
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body data-lung-model="{{ asset('models/lung-anatomy-3d-model.glb') }}">
    <header class="game-header">
        <a class="game-brand" href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA, Jelajahi Tubuh Kita"></a>
        <nav aria-label="Navigasi mini game"><a href="{{ route('home') }}">Beranda</a><span>Mini Game</span></nav>
    </header>
    <main class="game-shell">
        <div class="game-topline"><span class="game-kicker">BODY EXPLORER</span><div id="progressSummary" class="progress-summary" aria-live="polite">Siap menjelajah</div></div>

        <section class="game-screen is-active" id="screen-intro" data-screen="intro" aria-labelledby="introTitle">
            <div class="intro-copy">
                <span class="friendly-label">SIMULASI INTERAKTIF · IPAS KELAS VI</span>
                <h1 id="introTitle">Apa yang Terjadi pada <em>Paru-Paruku?</em></h1>
                <p>Coba berbagai kondisi udara dan lihat bagaimana pengaruhnya terhadap sistem pernapasanmu!</p>
                <div class="guide-note"><span class="guide-avatar" aria-hidden="true">🧑‍🚀</span><span><strong>Halo, Body Explorer!</strong><small>Ayo ikuti perjalanan udara menuju paru-paru.</small></span></div>
                <div class="intro-actions"><button class="button button-primary" id="startGame" type="button">Mulai Bermain</button><a class="text-link jelita-back-button" href="{{ route('home') }}">Kembali</a></div>
            </div>
            <div class="intro-art" aria-label="Ilustrasi paru-paru dan perjalanan udara"><div class="art-orbit"></div><div class="art-lungs" aria-hidden="true">🫁</div><span class="art-cloud cloud-one">✦</span><span class="art-cloud cloud-two">✧</span><div class="art-caption">Jelajahi jalur udara</div></div>
        </section>

        <section class="game-screen" id="screen-choose" data-screen="choose" aria-labelledby="chooseTitle" hidden>
            <div class="screen-heading"><span class="friendly-label">LANGKAH 1 · PILIH KONDISI</span><h1 id="chooseTitle">Udara seperti apa yang ingin kamu coba?</h1><p>Pilih satu kondisi untuk memulai simulasi. Kamu akan mencoba ketiganya.</p></div>
            <div class="condition-grid" id="conditionGrid" role="group" aria-label="Pilihan kondisi udara"></div>
            <div class="screen-actions"><button class="button button-primary" id="beginSimulation" type="button" disabled>Mulai Simulasi</button><span class="selection-help" id="selectionHelp">Pilih satu kartu terlebih dahulu.</span></div>
        </section>

        <section class="game-screen" id="screen-simulation" data-screen="simulation" aria-labelledby="simulationTitle" hidden>
            <div class="screen-heading simulation-heading"><div><span class="friendly-label">LANGKAH 2 · AMATI PERJALANAN UDARA</span><h1 id="simulationTitle">Simulasi Pernapasan</h1></div><span class="condition-pill" id="simulationCondition"></span></div>
            <div class="simulation-grid">
                <article class="model-card"><div class="card-heading"><div><span class="friendly-label">MODEL 3D</span><h2>Paru-paru manusia</h2></div><span class="rotate-hint">Geser untuk memutar · cubit untuk zoom</span></div>
                    <div class="model-stage"><model-viewer id="lungModel" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="1" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D paru-paru manusia JELITA"></model-viewer><div class="model-fallback" id="modelFallback" hidden><span aria-hidden="true">🫁</span><strong>Model 3D belum dapat dimuat</strong><small>Diagram jalur udara tetap bisa kamu ikuti.</small></div></div>
                    <div class="camera-actions"><button class="small-button" id="frontCamera" type="button">Tampilan depan</button><button class="small-button" id="resetCamera" type="button">Reset tampilan</button></div>
                </article>
                <article class="airflow-card" id="airflowCard"><div class="card-heading"><div><span class="friendly-label">SKEMA ALUR UDARA</span><h2>Ikuti jalurnya</h2></div><span class="illustration-label">Skema ilustratif</span></div>
                    <svg class="airway-diagram" id="airwayDiagram" viewBox="0 0 360 300" role="img" aria-label="Skema udara bergerak dari hidung melalui tenggorokan menuju paru-paru">
                        <path class="face-line" d="M116 24c-31 8-46 29-45 58l8 24-12 12 15 10-2 17c1 15 10 24 28 24h12v35"/>
                        <path class="airway-track" d="M108 109 C135 111 148 120 155 143 L155 187 C155 211 166 225 181 238 M181 238 C163 248 146 260 136 279 M181 238 C201 249 220 260 231 279"/>
                        <path class="airway-branch" d="M181 234 L181 213 M181 238L181 279"/>
                        <path class="lung-shape lung-left" d="M169 222c-27-11-48 4-49 34-2 26 8 42 27 37 18-4 30-31 29-60z"/>
                        <path class="lung-shape lung-right" d="M193 222c27-11 48 4 49 34 2 26-8 42-27 37-18-4-30-31-29-60z"/>
                        <circle class="route-node node-nose" cx="108" cy="109" r="8"/><circle class="route-node node-throat" cx="155" cy="158" r="8"/><circle class="route-node node-lungs" cx="181" cy="238" r="8"/>
                        <text class="diagram-label" x="31" y="103">Hidung</text><text class="diagram-label" x="34" y="160">Tenggorokan</text><text class="diagram-label" x="258" y="250">Paru-paru</text>
                        <path id="particlePath" d="M108 109 C135 111 148 120 155 143 L155 187 C155 211 166 225 181 238" fill="none" stroke="none"/>
                        <g class="air-particles" id="airParticles" aria-hidden="true"></g>
                    </svg>
                    <div class="stage-list" id="stageList" aria-live="polite"><div class="stage-item" data-stage="0"><b>1</b><span>Masuk melalui hidung</span></div><div class="stage-item" data-stage="1"><b>2</b><span>Melewati tenggorokan</span></div><div class="stage-item" data-stage="2"><b>3</b><span>Menuju paru-paru</span></div></div>
                    <p class="impact-note" id="impactNote" hidden>Ilustrasi dampak paparan. Perubahan ini bukan kerusakan instan.</p>
                </article>
            </div>
            <div class="simulation-controls"><div class="simulation-status" id="simulationStatus" aria-live="polite">Animasi sedang berjalan</div><div class="control-buttons"><button class="small-button" id="pauseSimulation" type="button">Jeda</button><button class="small-button" id="resumeSimulation" type="button" hidden>Lanjut</button><button class="small-button" id="replaySimulation" type="button">Putar Ulang Simulasi</button></div><button class="button button-primary" id="toExplanation" type="button" hidden>Lanjut ke Penjelasan</button></div>
        </section>

        <section class="game-screen" id="screen-explanation" data-screen="explanation" aria-labelledby="explanationTitle" hidden>
            <div class="screen-heading"><span class="friendly-label">LANGKAH 3 · PAHAMI YANG TERJADI</span><h1 id="explanationTitle">Apa yang terjadi?</h1></div>
            <article class="explanation-card" id="explanationCard"></article>
            <div class="screen-actions"><button class="button button-primary" id="toQuestion" type="button">Lanjut ke Pertanyaan</button><button class="small-button" id="replayFromExplanation" type="button">Ulangi Simulasi</button></div>
        </section>

        <section class="game-screen" id="screen-question" data-screen="question" aria-labelledby="questionTitle" hidden>
            <div class="screen-heading"><span class="friendly-label">LANGKAH 4 · PERTANYAAN MINI GAME</span><h1 id="questionTitle">Cek pemahamanmu</h1></div>
            <article class="question-card"><div class="question-number" id="questionCondition"></div><h2 id="questionPrompt"></h2><form id="answerForm"><div class="answer-options" id="answerOptions"></div><p class="answer-feedback" id="answerFeedback" role="status" hidden></p><div class="screen-actions"><button class="button button-primary" id="checkAnswer" type="submit">Periksa Jawaban</button><button class="small-button" id="replayFromQuestion" type="button">Ulangi Simulasi</button></div></form></article>
        </section>

        <section class="game-screen" id="screen-feedback" data-screen="feedback" aria-labelledby="feedbackTitle" hidden>
            <div class="feedback-mark" aria-hidden="true">✓</div><span class="friendly-label">JAWABAN BENAR</span><h1 id="feedbackTitle">Jawaban Benar!</h1><p class="feedback-copy" id="feedbackCopy"></p><div class="screen-actions feedback-actions"><button class="button button-primary" id="continueGame" type="button">Lanjut ke Kondisi Berikutnya</button><button class="small-button" id="replayFromFeedback" type="button">Ulangi Simulasi</button></div>
        </section>

        <section class="game-screen result-screen" id="screen-result" data-screen="result" aria-labelledby="resultTitle" hidden>
            <div class="result-confetti" aria-hidden="true">✦</div><span class="friendly-label">JELAJAH SELESAI</span><h1 id="resultTitle">Kamu Hebat!</h1><p class="result-intro">Kamu sudah mencoba semua kondisi udara.</p><div class="result-grid"><article class="result-card"><h2>Kondisi yang sudah dicoba</h2><ul id="resultConditions"></ul></article><article class="result-card"><h2>Yang sudah kamu pelajari</h2><p>Udara bergerak melalui hidung dan saluran pernapasan menuju paru-paru. Udara segar membantu tubuh memperoleh oksigen, sedangkan asap dapat mengganggu pernapasan. Yuk, jaga kesehatan sistem pernapasan!</p></article></div><div class="screen-actions result-actions"><button class="button button-primary" id="playAgain" type="button">Main Lagi</button><a class="small-button jelita-back-button" href="{{ route('home') }}">Kembali</a></div>
        </section>
    </main>
    <footer class="game-footer"><span>JELITA · Jelajahi Tubuh Kita</span><a href="{{ route('home') }}">Beranda</a></footer>
</body>
</html>
