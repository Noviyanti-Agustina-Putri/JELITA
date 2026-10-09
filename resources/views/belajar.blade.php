<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Belajar Sistem Pernapasan — JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <script src="{{ asset('js/belajar.js') }}" defer></script>
</head>
<body data-base-url="{{ route('belajar') }}" data-xp-url="{{ route('belajar.xp') }}" data-quiz-url="{{ route('belajar.kuis') }}" data-model-url="{{ asset('models/lungs_3d_model.glb') }}" data-initial-activity="{{ $aktivitas }}" data-initial-subtopic="{{ $subtopik }}">
    <div class="learning-app">
        <div class="drawer-scrim" id="drawerScrim"></div>
        <aside class="sidebar" id="learningSidebar" aria-label="Navigasi pembelajaran">
            <a class="brand" href="{{ url('/') }}" aria-label="JELITA — Jelajahi Tubuh Kita"><img class="brand-logo" src="{{ asset('img/jelita-logo.png') }}" alt="JELITA — Jelajahi Tubuh Kita"></a>

            <section class="progress-box" aria-label="Progres belajar">
                <div class="progress-heading"><span>Progres Belajar</span><strong id="progressPercent">20%</strong></div>
                <div class="progress-track" role="progressbar" aria-label="Progres belajar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="20" id="progressBar"><span></span></div>
                <small id="progressCaption">Topik A · Sistem Pernapasan</small>
            </section>

            <nav class="course-nav" aria-label="Daftar subtopik">
                <p class="nav-label">MATERI PEMBELAJARAN</p>
                <div class="topic-heading"><span class="topic-icon" aria-hidden="true">A</span><span><small>TOPIK A</small><strong>Sistem Pernapasan</strong></span></div>
                <div class="subtopic-list">
                    @foreach ([1 => 'Mengenal Organ Pernapasan', 2 => 'Bagaimana Proses Kita Bernapas?'] as $nomorSubtopik => $judulSubtopik)
                    <div class="subtopic-group {{ $subtopik === $nomorSubtopik ? 'active' : '' }}" data-subtopic="{{ $nomorSubtopik }}">
                        <a class="subtopic-button" href="{{ route('belajar', ['subtopik' => $nomorSubtopik, 'aktivitas' => 'materi']) }}" @if ($subtopik === $nomorSubtopik) aria-current="page" @endif><span class="subtopic-number">{{ $nomorSubtopik }}</span><span class="subtopic-name"><small>SUBTOPIK {{ $nomorSubtopik }}</small><strong>{{ $judulSubtopik }}</strong></span>@if ($subtopik === $nomorSubtopik)<span class="current-marker" aria-label="Sedang dipelajari">â—</span>@endif</a>
                        @if ($subtopik === $nomorSubtopik)
                        <div class="activity-list" aria-label="Aktivitas Subtopik {{ $nomorSubtopik }}">
                            <button class="activity-link {{ $aktivitas === 'materi' ? 'active' : '' }}" type="button" data-activity="materi"><span class="activity-icon" aria-hidden="true">â–¤</span>Materi</button>
                            <button class="activity-link {{ $aktivitas === 'eksplorasi' ? 'active' : '' }}" type="button" data-activity="eksplorasi"><span class="activity-icon" aria-hidden="true">âŒ•</span>Eksplorasi</button>
                            <button class="activity-link {{ $aktivitas === 'rangkuman' ? 'active' : '' }}" type="button" data-activity="rangkuman"><span class="activity-icon" aria-hidden="true">â–¤</span>Rangkuman</button>
                            <button class="activity-link {{ $aktivitas === 'kuis' ? 'active' : '' }}" type="button" data-activity="kuis"><span class="activity-icon" aria-hidden="true">âœ“</span>Kuis</button>
                        </div>
                        @endif
                    </div>
                    @endforeach
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">3</span><span class="subtopic-name"><small>SUBTOPIK 3</small><strong>Bagaimana Paru-paru Bekerja?</strong></span><span class="lock-icon" aria-label="Terkunci">ðŸ”’</span></button>
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">4</span><span class="subtopic-name"><small>SUBTOPIK 4</small><strong>Gangguan Sistem Pernapasan</strong></span><span class="lock-icon" aria-label="Terkunci">ðŸ”’</span></button>
                    <button class="locked-subtopic" type="button" disabled><span class="subtopic-number">5</span><span class="subtopic-name"><small>SUBTOPIK 5</small><strong>Menjaga Kesehatan Organ Pernapasan</strong></span><span class="lock-icon" aria-label="Terkunci">ðŸ”’</span></button>
                </div>
            </nav>

            <div class="sidebar-bottom">
                <div class="xp-card"><span class="xp-icon" aria-hidden="true">⚡</span><span><small>Total XP</small><strong id="totalXp">{{ number_format($totalXp, 0, ',', '.') }} XP</strong></span><span class="xp-spark" aria-hidden="true">✦</span></div>
                <a class="exit-link" href="{{ url('/') }}" aria-label="Keluar dari pembelajaran dan kembali ke beranda"><span aria-hidden="true">↩</span> Keluar</a>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <button class="mobile-menu" id="menuToggle" type="button" aria-label="Buka navigasi pembelajaran" aria-controls="learningSidebar" aria-expanded="false"><span></span><span></span><span></span></button>
                <nav class="breadcrumb" aria-label="Lokasi saat ini"><button type="button" class="breadcrumb-shortcut" data-breadcrumb-home>TOPIK A</button><i>/</i><button type="button" class="breadcrumb-shortcut" data-breadcrumb-home>SUBTOPIK {{ $subtopik }}</button><i>/</i><strong id="breadcrumbActivity" aria-current="location">{{ strtoupper($aktivitas) }}</strong></nav>
                <div class="learner-chip"><span class="learner-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siswa->nama, 0, 1)) }}</span><span><small>Body Explorer</small><strong>{{ $siswa->nama }}</strong></span></div>
            </header>

            <div class="page-content">
                <section class="lesson-heading">
                    <div class="heading-text"><span class="topic-pill"><span></span> SUBTOPIK {{ $subtopik }}</span><h1>{{ $subtopik === 2 ? 'Bagaimana Proses Kita Bernapas?' : 'Mengenal Organ Pernapasan' }}</h1><p>{{ $subtopik === 2 ? 'Ikuti perubahan yang terjadi saat udara masuk dan keluar dari paru-paru.' : 'Kenali organ-organ yang membantu tubuh kita bernapas.' }}</p></div>
                    <div class="heading-art"><span class="art-cloud cloud-one" aria-hidden="true"></span><span class="art-cloud cloud-two" aria-hidden="true"></span><img src="{{ asset('img/pernapasan.jpg') }}" alt="Sistem Pernapasan Manusia"></div>
                </section>

                <section class="activity-progress" aria-label="Progres aktivitas subtopik">
                    <button class="activity-step active" type="button" data-step="materi" aria-current="step"><span>1</span><strong>Materi</strong></button><div class="step-connector"></div><button class="activity-step" type="button" data-step="eksplorasi"><span>2</span><strong>Eksplorasi</strong></button><div class="step-connector"></div><button class="activity-step" type="button" data-step="rangkuman"><span>3</span><strong>Rangkuman</strong></button><div class="step-connector"></div><button class="activity-step" type="button" data-step="kuis"><span>4</span><strong>Kuis</strong></button></section>

                <section class="lesson-card" aria-live="polite">
                    <div class="lesson-card-top"><div><span class="section-eyebrow" id="contentEyebrow">MATERI PEMBELAJARAN</span><h2 id="contentTitle">Organ Pernapasan Manusia</h2></div><span class="page-count" id="pageCount">1 dari 6</span></div>
                    <div class="lesson-content" id="lessonContent"></div>
                    <div class="lesson-navigation"><button class="button button-previous" id="previousButton" type="button" disabled>Sebelumnya</button><span class="navigation-hint" id="navigationHint">Lanjutkan membaca untuk membuka aktivitas berikutnya.</span><button class="button button-next" id="nextButton" type="button">Selanjutnya</button></div>
                </section>
                <footer class="lesson-footer"><span>JELITA <i>·</i> Media Belajar IPAS Kelas V</span><span>TOPIK A <i>·</i> SISTEM PERNAPASAN</span></footer>
            </div>
        </main>
    </div>
</body>
</html>
