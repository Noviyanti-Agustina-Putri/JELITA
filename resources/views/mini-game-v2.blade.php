<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="description" content="Jadilah Body Explorer dan selesaikan tiga misi tentang udara dan kesehatan paru-paru.">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mini-game-v2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mini-game-v2-extra.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <script src="{{ asset('js/mini-game-v2.js') }}" defer></script>
    <title>Apa yang Terjadi pada Paru-Paruku? | JELITA</title>
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body data-model-url="{{ asset('models/lung-anatomy-3d-model.glb') }}" data-alveolus-model-url="{{ asset('models/alveolus.glb') }}" data-bronchioles-model-url="{{ asset('models/bronkiolus.glb') }}" data-diaphragm-model-url="{{ asset('models/diafragma.glb') }}">
    <header class="mg-header">
        <a class="mg-logo" href="{{ route('home') }}" aria-label="Kembali ke beranda JELITA"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA"></a>
        <div class="mg-header-title"><strong>Mini Game</strong><span>Apa yang Terjadi pada Paru-Paruku?</span></div>
        <div class="mg-header-actions">
            <span class="mg-account">XP Mini Game · <b><span id="totalXp">0</span> XP</b></span>
            <a class="mg-exit jelita-back-button" href="{{ route('mini-game') }}">Kembali</a>
        </div>
    </header>

    <main class="mg-main">
        <section class="mg-screen mg-intro" id="introScreen" hidden aria-labelledby="gameTitle">
            <div class="mg-intro-copy">
                <span class="mg-eyebrow">MISI BODY EXPLORER · IPAS KELAS VI</span>
                <h1 id="gameTitle">Apa yang Terjadi pada <em>Paru-Paruku?</em></h1>
                <p>Jelajahi perjalanan udara dan cari tahu bagaimana udara bersih serta asap memengaruhi sistem pernapasan.</p>
                <div class="mg-mission-list"><span><b>1</b> Udara Segar</span><span><b>2</b> Asap Pembakaran</span><span><b>3</b> Asap Rokok</span></div>
                <div class="mg-control-note"><strong>Cara bermain</strong><span>Seret kelompok partikel ke titik hidung pada model 3D, jelajahi nama organ, lalu selesaikan tantangan tiap eksperimen.</span></div>
                <button class="mg-primary" id="startGame" type="button">Mulai Permainan</button>
            </div>
            <div class="mg-intro-visual">
                <div class="mg-visual-orbit"></div><span class="mg-big-lungs" aria-hidden="true">🫁</span>
                <div class="mg-explorer" aria-label="Karakter Body Explorer"><div class="mg-explorer-head"><i></i><b></b><span></span></div><div class="mg-explorer-body"><i class="mg-badge">✦</i></div><div class="mg-explorer-arm"></div></div>
                <span class="mg-visual-label">Siap menjelajah?</span>
            </div>
        </section>

        <section class="mg-selection-screen" id="experimentSelectScreen" aria-labelledby="selectionTitle">
            <div class="mg-selection-heading">
                <span class="mg-eyebrow">PILIH PETUALANGANMU</span>
                <h1 id="selectionTitle">Eksperimen mana yang ingin kamu coba?</h1>
                <p>Semua eksperimen bisa dimulai kapan saja. Kamu juga bisa kembali dan mengulanginya.</p>
            </div>
            <div class="mg-selection-progress"><strong id="selectionProgress">0 dari 3 eksperimen selesai</strong><div class="mg-progress-track"><i id="selectionProgressFill"></i></div></div>
            <div class="mg-experiment-choices" id="experimentChoices" aria-live="polite"></div>
            <a class="mg-selection-home jelita-back-button" href="{{ route('home') }}">Kembali</a>
        </section>

            <div class="mg-progress-head" id="progressHead" hidden>
                <div><span class="mg-eyebrow">PETUALANGANMU</span><h2 id="currentMissionTitle">Eksperimen 1</h2></div>
                <div class="mg-progress-right"><span id="experimentCounter">0 dari 3 eksperimen selesai</span><div class="mg-progress-track"><i id="progressFill"></i></div></div>
                <button class="mg-secondary mg-back-selection" id="backToSelection" type="button">Pilih eksperimen lain</button>
            </div>

            <section class="mg-screen mg-play-screen" id="playScreen" hidden aria-label="Area permainan">
                <aside class="mg-guide-panel">
                    <div class="mg-guide-character" aria-hidden="true"><span class="mg-guide-face">●‿●</span><span class="mg-guide-coat">✦</span></div>
                    <span class="mg-eyebrow">PANDUAN BODY EXPLORER</span><h2 id="guideTitle">Ayo mulai!</h2><p id="guideDialogue">Seret kelompok partikel ke hidung untuk mengikuti perjalanan udara.</p>
                    <div class="mg-hint-box" id="guideHint">Pilih nama organ untuk menyorotnya pada model 3D.</div>
                    <div class="mg-task-status"><span id="taskStatusIcon">○</span><span id="taskStatusText">Misi sedang berjalan</span></div>
                </aside>

                <section class="mg-anatomy-panel" aria-label="Model 3D anatomi dan penjelasan organ">
                    <div class="mg-panel-heading"><div><span class="mg-eyebrow">ANATOMI INTERAKTIF</span><h2>Jelajahi sistem pernapasan</h2></div><span class="mg-model-badge">Model 3D JELITA</span></div>
                    <div class="mg-model-wrap anatomy-viewer-wrap" id="gameViewerWrap"><model-viewer id="gameModel" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="0.25" shadow-intensity="0.25" camera-orbit="0deg 75deg auto" alt="Model 3D anatomi sistem pernapasan JELITA"></model-viewer><svg class="airflow-route-overlay" id="airflowRouteOverlay" aria-hidden="true" preserveAspectRatio="none"><path class="airflow-stream-base" data-flow-path="0"></path><path class="airflow-stream-glint" data-flow-path="0"></path><path class="airflow-stream-base" data-flow-path="1"></path><path class="airflow-stream-glint" data-flow-path="1"></path><g id="routeParticles"></g></svg><p class="model-loading" id="modelLoadingMessage" role="status" aria-live="polite">Memuat model anatomi 3D JELITA...</p><div class="mg-model-fallback" id="modelFallback" hidden><span aria-hidden="true">🫁</span><strong>Model 3D belum termuat</strong><small>Periksa koneksi, lalu muat ulang halaman.</small></div><div class="mg-camera-tag">Geser untuk memutar · cubit untuk zoom</div></div>
                    <div class="mg-camera-actions"><button type="button" id="cameraOverview">Tampilan paru-paru</button><button type="button" id="cameraReset">Reset kamera</button></div>
                    <div class="mg-organ-explorer-wrap"><div class="mg-organ-heading"><div><span class="mg-eyebrow">EKSPLORASI ORGAN</span><h3>Pilih organ untuk melihat fungsinya</h3></div></div>
                        <div class="respiratory-exploration-list mg-organ-choices" id="gameOrganChoices" aria-label="Pilih organ pernapasan"></div>
                        <div class="respiratory-organ-detail mg-organ-info" id="organInfo" aria-live="polite"><span class="detail-kicker">BAGIAN DIPILIH</span><b id="organInfoName">Pilih organ</b><span id="organInfoText">Pilih nama organ untuk menyorotnya pada model 3D.</span></div>
                        <section class="mg-organ-model-panel" id="organModelDetailPanel" aria-label="Model 3D organ terpilih" hidden><div class="mg-organ-model-heading"><div><span class="mg-eyebrow">MODEL 3D ORGAN</span><h4 id="organModelName">Model organ</h4></div><span id="organModelStatus" role="status" aria-live="polite">Pilih alveolus, bronkiolus, atau diafragma.</span></div><model-viewer id="organDetailModel" loading="lazy" camera-controls interaction-prompt="auto" touch-action="pan-y" environment-image="neutral" exposure="0.6" shadow-intensity="0.35" camera-orbit="0deg 75deg auto" alt="Model 3D organ pernapasan"></model-viewer><small>Geser model untuk memutar. Gunakan cubit atau roda tetikus untuk memperbesar.</small></section>
                        <p class="mg-asset-note">Model, titik organ, dan jalur udara memakai fondasi 3D interaktif yang sama dengan halaman Materi.</p>
                    </div>
                    <div class="mg-breathing-box"><div><b>Gerak bernapas</b><span id="breathStatus">Pilih tombol untuk mencoba.</span></div><div><button type="button" id="inhaleButton">Tarik napas</button><button type="button" id="exhaleButton">Hembuskan napas</button></div></div>
                </section>

                <aside class="mg-action-panel">
                    <div class="mg-panel-heading"><div><span class="mg-eyebrow" id="experimentNumber">EKSPERIMEN 1 DARI 3</span><h2 id="experimentTitle">Udara Segar</h2></div></div>
                    <div class="mg-condition-art" id="conditionArt"></div>
                    <p class="mg-action-copy" id="actionCopy">Seret satu kelompok partikel ke hidung.</p>
                    <div class="mg-drag-area" id="dragArea"><button type="button" id="particleGroup" class="mg-particle-group" aria-label="Seret kelompok partikel udara"><span>●</span><span>●</span><span>●</span><b id="particleLabel">Udara segar</b></button><small>Seret kelompok ini ke titik target Hidung pada model 3D.</small></div>
                    <div class="mg-action-feedback" id="actionFeedback" role="status" hidden></div>
                    <div class="mg-challenge" id="challengePanel" hidden></div>
                    <div class="mg-action-bottom"><button type="button" id="repeatAnimation" class="mg-secondary" hidden>Ulangi Animasi</button><button type="button" id="continueChallenge" class="mg-primary" hidden>Lanjutkan</button></div>
                </aside>
            </section>

            <section class="mg-decision-panel" id="animationDecision" hidden aria-labelledby="decisionTitle">
                <div class="mg-decision-icon" aria-hidden="true">✦</div><span class="mg-eyebrow">PERJALANAN PARTIKEL SELESAI</span><h2 id="decisionTitle">Kamu sudah melihat jalur udara!</h2><p>Pilih untuk melihat animasi sekali lagi atau lanjut ke tantangan.</p>
                <div><button type="button" class="mg-secondary" id="backToSelectionDecision">Pilih Eksperimen Lain</button><button type="button" class="mg-secondary" id="replayDecision">Ulangi Animasi</button><button type="button" class="mg-primary" id="continueDecision">Lanjutkan</button></div>
            </section>

            <section class="mg-success-panel" id="challengeSuccess" hidden aria-labelledby="successTitle">
                <div class="mg-success-icon" aria-hidden="true">✓</div><span class="mg-eyebrow">TANTANGAN SELESAI</span><h2 id="successTitle">Hebat, Body Explorer!</h2><p id="successCopy"></p><div class="mg-earned-xp" id="earnedXp" hidden>+50 XP · hadiah sudah masuk ke akunmu</div><button type="button" class="mg-primary" id="continueAfterChallenge">Lanjutkan</button>
            </section>

        <section class="mg-completion" id="completionScreen" hidden aria-labelledby="completionTitle">
            <div class="mg-completion-mark" aria-hidden="true">🌟</div><span class="mg-eyebrow">SEMUA MISI SELESAI</span><h1 id="completionTitle">Kamu Hebat!</h1><p>Kamu telah menyelesaikan tiga eksperimen dan tantangannya.</p>
            <ul class="mg-completion-list" id="completedChallengeList"></ul><div class="mg-reward-card" id="rewardCard"></div>
            <div class="mg-completion-actions"><button class="mg-secondary" id="replayGame" type="button">Pilih eksperimen lagi</button><a class="mg-secondary jelita-back-button" href="{{ route('home') }}">Kembali</a></div>
        </section>
    </main>
    <footer class="mg-footer"><span>JELITA · Jelajahi Tubuh Kita</span><a class="jelita-back-button" href="{{ route('home') }}">Kembali</a></footer>
</body>
</html>
