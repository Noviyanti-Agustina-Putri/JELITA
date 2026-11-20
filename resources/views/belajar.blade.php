<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo.png') }}">
    <meta name="theme-color" content="#F5FAFF">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Belajar Sistem Pernapasan - JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/4.0.0/model-viewer.min.js"></script>
    <script src="{{ asset('js/belajar.js') }}" defer></script>
</head>
<body data-base-url="{{ route('belajar') }}" data-xp-url="{{ route('belajar.xp') }}" data-quiz-url="{{ route('belajar.kuis') }}" data-model-url="{{ asset('models/lungs_3d_model.glb') }}" data-materi-model-url="{{ asset('models/lung-anatomy-3d-model.glb') }}" data-exploration-model-url="{{ asset('models/bronkiolus.glb') }}" data-alveolus-model-url="{{ asset('models/alveolus.glb') }}" data-diaphragm-model-url="{{ asset('models/diafragma.glb') }}" data-hidung-model-url="{{ asset('models/hidung.glb') }}" data-faring-model-url="{{ asset('models/faring.glb') }}" data-laring-model-url="{{ asset('models/laring.glb') }}" data-trakea-model-url="{{ asset('models/trakea.glb') }}" data-paru-kanan-model-url="{{ asset('models/paru_paru_kanan.glb') }}" data-paru-kiri-model-url="{{ asset('models/paru_paru_kiri.glb') }}" data-initial-activity="{{ $aktivitas }}" data-initial-section="{{ $bagian }}" data-unlocked-through="{{ $unlockedThrough }}" data-section-title="{{ $sections[$bagian]['title'] }}">
    <div class="learning-app">
        <div class="drawer-scrim" id="drawerScrim"></div>
        <aside class="sidebar" id="learningSidebar" aria-label="Navigasi pembelajaran">
            <a class="brand" href="{{ url('/') }}" aria-label="JELITA - Jelajahi Tubuh Kita"><img class="brand-logo" src="{{ asset('img/jelita-logo.png') }}" alt="JELITA - Jelajahi Tubuh Kita"></a>
            <nav class="course-nav" aria-label="Daftar bagian pembelajaran">
                <p class="nav-label">MATERI PEMBELAJARAN</p>
                <div class="subtopic-list">
                    @foreach ($sections as $key => $section)
                    <div class="subtopic-group {{ $bagian === $key ? 'active' : '' }}" data-section="{{ $key }}">
                        <a class="subtopic-button" href="{{ route('belajar', ['bagian' => $key, 'aktivitas' => 'materi']) }}" @if ($bagian === $key) aria-current="page" @endif>
                            <span class="subtopic-number">{{ strtoupper($key) }}</span>
                            <span class="subtopic-name"><small>BAGIAN {{ strtoupper($key) }}</small><strong>{{ $section['title'] }}</strong></span>
                            @if ($bagian === $key)<span class="current-marker" aria-label="Sedang dipelajari">Aktif</span>@endif
                        </a>
                        @if ($bagian === $key)
                        <div class="activity-list" aria-label="Aktivitas Bagian {{ strtoupper($key) }}">
                            @foreach (['materi' => 'Materi', 'eksplorasi' => 'Eksplorasi', 'rangkuman' => 'Rangkuman', 'kuis' => 'Kuis'] as $activityKey => $activityLabel)
                            <button class="activity-link {{ $aktivitas === $activityKey ? 'active' : '' }}" type="button" data-activity="{{ $activityKey }}"><span class="activity-icon" aria-hidden="true">{{ strtoupper(substr($activityLabel, 0, 1)) }}</span>{{ $activityLabel }}</button>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @if (session('auth_role') === 'siswa')
                    <a class="final-assessment-link" href="{{ route('evaluasi-akhir') }}"><span class="activity-icon" aria-hidden="true">E</span><span><strong>Evaluasi Akhir</strong><small>Uji pemahaman seluruh bab</small></span><span class="assessment-arrow" aria-hidden="true">→</span></a>
                @elseif (auth()->user()?->role === 'guru')
                    <div class="final-assessment-notice"><strong>Evaluasi untuk akun Siswa</strong><span>Keluar dari akun Guru, lalu masuk sebagai Siswa untuk mengerjakan soal.</span></div>
                @else
                    <a class="final-assessment-link" href="{{ route('auth.siswa') }}"><span class="activity-icon" aria-hidden="true">E</span><span><strong>Evaluasi Akhir</strong><small>Masuk sebagai Siswa untuk mengerjakan</small></span><span class="assessment-arrow" aria-hidden="true">→</span></a>
                @endif
            </nav>
            <div class="sidebar-bottom">
                <div class="xp-card"><span class="xp-icon" aria-hidden="true">XP</span><span><small>Total XP</small><strong id="totalXp">{{ number_format($totalXp, 0, ',', '.') }} XP</strong></span></div>
                <a class="exit-link" href="{{ url('/') }}" aria-label="Keluar dari pembelajaran dan kembali ke beranda">Kembali ke beranda</a>
            </div>
        </aside>
        <main class="main-area">
            <header class="topbar">
                <button class="mobile-menu" id="menuToggle" type="button" aria-label="Buka navigasi pembelajaran" aria-controls="learningSidebar" aria-expanded="false"><span></span><span></span><span></span></button>
                <nav class="breadcrumb" aria-label="Lokasi saat ini"><button type="button" class="breadcrumb-shortcut" data-breadcrumb-home>BAGIAN {{ strtoupper($bagian) }}</button><i>/</i><strong id="breadcrumbActivity" aria-current="location">{{ strtoupper($aktivitas) }}</strong></nav>
                <div class="learner-chip"><span class="learner-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siswa->nama, 0, 1)) }}</span><span><small>Body Explorer</small><strong>{{ $siswa->nama }}</strong></span></div>
            </header>
            <div class="page-content">
                <section class="lesson-heading">
                    <div class="heading-text"><span class="topic-pill"><span></span> BAGIAN {{ strtoupper($bagian) }}</span><h1>{{ $sections[$bagian]['title'] }}</h1><p>{{ $sections[$bagian]['description'] }}</p></div>
                    <div class="heading-art"><span class="art-cloud cloud-one" aria-hidden="true"></span><span class="art-cloud cloud-two" aria-hidden="true"></span><img src="{{ asset('img/pernapasan.jpg') }}" alt="Sistem Pernapasan Manusia"></div>
                </section>
                <section class="activity-progress" aria-label="Progres aktivitas bagian">
                    @foreach (['materi' => 'Materi', 'eksplorasi' => 'Eksplorasi', 'rangkuman' => 'Rangkuman', 'kuis' => 'Kuis'] as $stepKey => $stepLabel)
                    <button class="activity-step {{ $aktivitas === $stepKey ? 'active' : '' }}" type="button" data-step="{{ $stepKey }}" @if ($aktivitas === $stepKey) aria-current="step" @endif><span>{{ strtoupper(substr($stepLabel, 0, 1)) }}</span><strong>{{ $stepLabel }}</strong></button>
                    @if (!$loop->last)<div class="step-connector"></div>@endif
                    @endforeach
                </section>
                <section class="lesson-card" aria-live="polite">
                    <div class="lesson-card-top"><div><span class="section-eyebrow" id="contentEyebrow">MATERI PEMBELAJARAN</span><h2 id="contentTitle">{{ $sections[$bagian]['title'] }}</h2></div><span class="page-count" id="pageCount">1 dari 4</span></div>
                    <div class="lesson-content" id="lessonContent"></div>
                    <div class="lesson-navigation"><button class="button button-previous" id="previousButton" type="button" disabled>Sebelumnya</button><span class="navigation-hint" id="navigationHint">Lanjutkan membaca untuk membuka aktivitas berikutnya.</span><button class="button button-next" id="nextButton" type="button">Selanjutnya</button></div>
                </section>
                <footer class="lesson-footer"><span>JELITA | Media Belajar IPAS Kelas VI SD</span><span>BAGIAN {{ strtoupper($bagian) }} | SISTEM PERNAPASAN</span></footer>
            </div>
        </main>
    </div>
</body>
</html>
