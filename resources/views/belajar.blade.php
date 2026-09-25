<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <title>Belajar Sistem Pernapasan — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
    <script src="{{ asset('js/belajar.js') }}" defer></script>
</head>
<body data-base-url="{{ route('belajar') }}" data-initial-activity="{{ $aktivitas }}" data-initial-subtopic="{{ $subtopik }}">
    <div class="learning-app">
        <div class="drawer-scrim" id="drawerScrim"></div>
        <aside class="sidebar" id="learningSidebar" aria-label="Navigasi pembelajaran">
            <a class="brand" href="{{ url('/') }}" aria-label="JELITA, kembali ke halaman utama">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40"><path d="M20 5.5c-2.4 0-4.3 1.9-4.3 4.3v7.8h-7a4.2 4.2 0 0 0 0 8.4h7v4.3a4.3 4.3 0 0 0 8.6 0V26h6.2a4.2 4.2 0 0 0 0-8.4h-6.2V9.8A4.3 4.3 0 0 0 20 5.5Z" fill="currentColor"/></svg></span>
                <span class="brand-copy"><strong>JELITA</strong><small>Jelajahi Tubuh Kita</small></span>
            </a>

            <section class="progress-box" aria-label="Progres belajar">
                <div class="progress-heading"><span>Progres Belajar</span><strong id="progressPercent">20%</strong></div>
                <div class="progress-track" role="progressbar" aria-label="Progres belajar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="20" id="progressBar"><span></span></div>
                <small id="progressCaption">Topik A · Sistem Pernapasan</small>
            </section>

            <nav class="course-nav" aria-label="Daftar subtopik">
                <p class="nav-label">MATERI PEMBELAJARAN</p>
                <div class="topic-heading"><span class="topic-icon" aria-hidden="true">A</span><span><small>TOPIK A</small><strong>Sistem Pernapasan</strong></span><span class="chevron" aria-hidden="true">⌄</span></div>
                <div class="subtopic-list">
                    <div class="subtopic-group active" data-subtopic="1">
                        <button class="subtopic-button" type="button" aria-current="page"><span class="subtopic-number">1</span><span class="subtopic-name"><small>SUBTOPIK 1</small><strong>Mengenal Organ Pernapasan</strong></span><span class="current-marker" aria-label="Sedang dipelajari">●</span></button>
                        <div class="activity-list" aria-label="Aktivitas Subtopik 1">
                            <button class="activity-link active" type="button" data-activity="materi"><span class="activity-icon" aria-hidden="true">▤</span>Materi</button>
                            <button class="activity-link" type="button" data-activity="eksplorasi"><span class="activity-icon" aria-hidden="true">⌕</span>Eksplorasi</button>
                            <button class="activity-link" type="button" data-activity="mini-game"><span class="activity-icon" aria-hidden="true">✳</span>Mini Game</button>
                            <button class="activity-link" type="button" data-activity="evaluasi"><span class="activity-icon" aria-hidden="true">✓</span>Evaluasi</button>
                        </div>
                    </div>
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">2</span><span class="subtopic-name"><small>SUBTOPIK 2</small><strong>Bagaimana Proses Kita Bernapas?</strong></span><span class="lock-icon" aria-label="Terkunci">🔒</span></button>
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">3</span><span class="subtopic-name"><small>SUBTOPIK 3</small><strong>Bagaimana Paru-paru Bekerja?</strong></span><span class="lock-icon" aria-label="Terkunci">🔒</span></button>
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">4</span><span class="subtopic-name"><small>SUBTOPIK 4</small><strong>Gangguan Sistem Pernapasan</strong></span><span class="lock-icon" aria-label="Terkunci">🔒</span></button>
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">5</span><span class="subtopic-name"><small>SUBTOPIK 5</small><strong>Menjaga Kesehatan Organ Pernapasan</strong></span><span class="lock-icon" aria-label="Terkunci">🔒</span></button>
                </div>
            </nav>

            <div class="sidebar-bottom">
                <div class="xp-card"><span class="xp-icon" aria-hidden="true">⚡</span><span><small>Total XP</small><strong>120 XP</strong></span><span class="xp-spark" aria-hidden="true">✦</span></div>
                <a class="exit-link" href="{{ url('/') }}" aria-label="Keluar dari pembelajaran dan kembali ke beranda"><span aria-hidden="true">↩</span> Keluar</a>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <button class="mobile-menu" id="menuToggle" type="button" aria-label="Buka navigasi pembelajaran" aria-controls="learningSidebar" aria-expanded="false"><span></span><span></span><span></span></button>
                <div class="breadcrumb" aria-label="Lokasi saat ini"><span>TOPIK A</span><i>/</i><span>SUBTOPIK 1</span><i>/</i><strong id="breadcrumbActivity">MATERI</strong></div>
                <div class="learner-chip"><span class="learner-avatar" aria-hidden="true">S</span><span><small>Body Explorer</small><strong>Siswa</strong></span></div>
            </header>

            <div class="page-content">
                <section class="lesson-heading">
                    <div class="heading-text"><span class="topic-pill"><span></span> SUBTOPIK 1</span><h1>Mengenal Organ Pernapasan</h1><p>Kenali organ-organ yang membantu tubuh kita bernapas.</p></div>
                    <div class="heading-art" aria-hidden="true"><span class="art-cloud cloud-one"></span><span class="art-cloud cloud-two"></span><svg viewBox="0 0 100 100"><path d="M50 18v25m0-13-14 14m14-14 14 14" fill="none" stroke="#6FA8DC" stroke-width="5" stroke-linecap="round"/><path d="M48 40c-11-12-26-5-26 13 0 12 7 20 16 16 8-4 11-14 13-22m2-7c11-12 26-5 26 13 0 12-7 20-16 16-8-4-11-14-13-22" fill="#EAF4FC" stroke="#6FA8DC" stroke-width="4" stroke-linejoin="round"/><circle cx="50" cy="17" r="4" fill="#F4A6B8"/></svg></div>
                </section>

                <section class="activity-progress" aria-label="Progres aktivitas subtopik">
                    <div class="activity-step active" data-step="materi"><span>1</span><strong>Materi</strong></div><div class="step-connector"></div>
                    <div class="activity-step" data-step="eksplorasi"><span>2</span><strong>Eksplorasi</strong></div><div class="step-connector"></div>
                    <div class="activity-step" data-step="mini-game"><span>3</span><strong>Mini Game</strong></div><div class="step-connector"></div>
                    <div class="activity-step" data-step="evaluasi"><span>4</span><strong>Evaluasi</strong></div>
                </section>

                <section class="lesson-card" aria-live="polite">
                    <div class="lesson-card-top"><div><span class="section-eyebrow" id="contentEyebrow">MATERI PEMBELAJARAN</span><h2 id="contentTitle">Organ Pernapasan Manusia</h2></div><span class="page-count" id="pageCount">1 dari 6</span></div>
                    <div class="lesson-content" id="lessonContent"></div>
                    <div class="lesson-navigation"><button class="button button-previous" id="previousButton" type="button" disabled><span aria-hidden="true">←</span> Sebelumnya</button><span class="navigation-hint" id="navigationHint">Lanjutkan membaca untuk membuka aktivitas berikutnya.</span><button class="button button-next" id="nextButton" type="button">Selanjutnya <span aria-hidden="true">→</span></button></div>
                </section>
                <footer class="lesson-footer"><span>JELITA <i>·</i> Media Belajar IPAS Kelas V</span><span>TOPIK A <i>·</i> SISTEM PERNAPASAN</span></footer>
            </div>
        </main>
    </div>
</body>
</html>
