<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#F2F7F2">
    <title>Evaluasi Akhir — Bab 2: Tarik dan Embuskan | JELITA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/evaluasi-akhir.css') }}?v={{ filemtime(public_path('css/evaluasi-akhir.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body>
<header class="top"><a href="{{ route('dashboard.siswa') }}" class="brand"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA"><span>Ruang Belajar JELITA</span></a><a class="student jelita-back-button" href="{{ route('home') }}">Keluar</a></header>
<main class="wrap">
    @if ($hasil)
        @php($answers = json_decode($hasil->answers, true) ?? [])
        <section class="result-card">
            <span class="eyebrow">HASIL EVALUASI · BAB 2</span>
            <h1>{{ $hasil->passed ? 'Tuntas — kerja bagus!' : 'Terus berlatih, ya!' }}</h1>
            <p>Nilai evaluasimu langsung terlihat di bawah ini.</p>
            <div class="score-grid"><div><small>Jawaban benar</small><strong>{{ $hasil->total_points }} <i>/ 15</i></strong></div><div><small>Nilai</small><strong>{{ $hasil->final_score }} <i>/ 100</i></strong></div><div><small>Status</small><strong class="{{ $hasil->passed ? 'passed' : 'retry' }}">{{ $hasil->passed ? 'Tuntas' : 'Ayo coba lagi' }}</strong></div></div>
            @unless ($hasil->passed)<p>Pelajari kembali materinya, lalu coba kerjakan lagi, ya.</p>@endunless
            <p class="meta">Percobaan ke-{{ $hasil->attempt_number }} · {{ \Illuminate\Support\Carbon::parse($hasil->submitted_at)->translatedFormat('d F Y, H:i') }}</p>
        </section>
        <section class="card"><h2>Pembahasan jawaban</h2><div class="review-grid">
            @foreach ($questions as $index => $question)
                @php($questionId = 'q'.($index + 1))
                @php($selected = $answers[$questionId] ?? null)
                @php($selectedIndex = is_string($selected) ? array_search($selected, ['a','b','c'], true) : false)
                <article><h3>{{ $index + 1 }}. {{ $question['topic'] }}</h3><p>{{ $question['text'] }}</p><p>Jawabanmu: <strong>{{ $selectedIndex === false ? 'Belum terisi' : $question['options'][$selectedIndex] }}</strong></p><p class="correct-answer">Jawaban benar: {{ $question['options'][array_search($question['correct'], ['a','b','c'], true)] }}</p><small>{{ $question['explanation'] }}</small></article>
            @endforeach
        </div>
        <nav class="result-actions" aria-label="Pilihan setelah evaluasi">
            <a class="button result-finish" href="{{ route('materi.index') }}">Selesai</a>
            <a class="button result-retry" href="{{ route('evaluasi-akhir', ['ulang' => 1]) }}">Kerjakan lagi</a>
        </nav></section>
    @else
        <section class="intro"><span class="eyebrow">IPAS KELAS VI · EVALUASI SUMATIF</span><h1>Uji pemahamanmu</h1><p>Jawab 15 soal pilihan ganda tentang organ pernapasan, rumah sehat, dan cara menjaga kesehatan pernapasan.</p><div class="intro-facts"><span>15 soal</span><span>Pilihan ganda</span></div></section>
        @if ($errors->any())<div class="error" role="alert">{{ $errors->first('answers') ?? $errors->first() }}</div>@endif
        <form id="assessment-form" method="post" action="{{ route('evaluasi-akhir.submit') }}">@csrf
            <div class="assessment-header"><span class="eyebrow">KUIS EVALUASI · 15 SOAL</span><h2>Kerjakan satu soal setiap langkah</h2></div>
            <div class="progress-head"><strong id="progress-label">Soal 1 dari 15</strong><span id="answered-count">0 dari 15 terjawab</span></div><div class="progress-track"><i id="progress-bar"></i></div>
            <nav class="question-nav" aria-label="Pilih soal">@for ($i=1;$i<=15;$i++)<button type="button" data-jump="{{ $i - 1 }}" aria-label="Buka soal {{ $i }}">{{ $i }}<span class="nav-check" aria-hidden="true">✓</span></button>@endfor</nav>
            @foreach ($questions as $index => $question)
                @php($questionId = 'q'.($index + 1))
                <section class="question {{ $index === 0 ? 'active' : '' }}" data-question="{{ $index + 1 }}" aria-labelledby="question-title-{{ $index + 1 }}">
                    <span class="eyebrow">SOAL {{ $index + 1 }} · {{ $question['topic'] }}</span><h2 id="question-title-{{ $index + 1 }}" tabindex="-1">{{ $question['text'] }}</h2>
                    <fieldset class="choices"><legend>Pilih satu jawaban.</legend>
                        @foreach (collect(array_keys($question['options']))->shuffle() as $displayIndex => $optionIndex)<label class="choice"><input type="radio" name="answers[{{ $questionId }}]" value="{{ ['a','b','c'][$optionIndex] }}" data-answer><span><strong>{{ ['A','B','C'][$displayIndex] }}.</strong> {{ $question['options'][$optionIndex] }}</span></label>@endforeach
                    </fieldset>
                </section>
            @endforeach
            <p class="form-error" id="form-error" role="alert" hidden></p>
            <div class="controls"><button class="button secondary" id="previous" type="button" disabled>Sebelumnya</button><span id="question-status">Pilih satu jawaban untuk melanjutkan.</span><button class="button primary" id="next" type="button">Berikutnya</button><button class="button submit-button" id="submit" type="submit">Kumpulkan kuis</button></div>
        </form>
    @endif
</main>
<script src="{{ asset('js/evaluasi-akhir.js') }}?v={{ filemtime(public_path('js/evaluasi-akhir.js')) }}" defer></script>
</body></html>
