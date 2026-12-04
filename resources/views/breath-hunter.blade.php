<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#e9f5e9"><meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="Jelajahi rumah, jalan, dan sekolah untuk menemukan petunjuk udara bersih.">
<link rel="stylesheet" href="{{ asset('css/breath-hunter.css') }}"><link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}"><title>Breath Hunter | JELITA</title>
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body data-tile-root="{{ asset('assets/games/breath-hunter/kenney-rpg-urban/Tiles') }}/" data-asset-root="{{ asset('assets/games/breath-hunter-3d') }}" data-progress-url="{{ route('mini-game.breath-hunter.progress') }}" data-total-xp="{{ $totalXp }}">
<header class="topbar"><a class="brand" href="{{ route('mini-game') }}"><span class="brand-mark">BH</span><span>BREATH HUNTER<small>MISTERI UDARA BERSIH</small></span></a><a class="back-link back-button jelita-back-button" href="{{ route('mini-game') }}">Kembali</a></header>
<audio id="background-music" loop preload="auto"><source src="{{ asset('assets/audio/breath-hunter-background.mpeg') }}" type="audio/mpeg"></audio>
<main class="shell">
  <section id="intro" class="intro"><div class="intro-copy"><span class="eyebrow">PETUALANGAN DETEKTIF LINGKUNGAN</span><h1>Breath Hunter:<br><em>Misteri Udara Bersih</em></h1><p>Jadilah detektif udara! Jelajahi tiga tempat, kumpulkan petunjuk, dan bantu warga memilih kebiasaan yang lebih sehat.</p><div class="intro-chips"><span>⌖ Jelajahi peta</span><span>◉ Temukan petunjuk</span><span>✦ Buka jurnal</span></div><button class="primary" id="start">Menyiapkan dunia 3D...</button><small id="asset-status" role="status">Memuat model 3D Breath Hunter...</small></div><div class="intro-scene" aria-hidden="true"><canvas id="preview-world" width="640" height="430"></canvas><div class="scene-label">UDARA SEGAR DIMULAI DARI KITA</div></div></section>
  <section id="game" class="game" hidden>
   <div class="game-head"><div><span class="eyebrow" id="mission-kicker">MISI 1 DARI 3</span><h1 id="mission-title"></h1></div><div class="head-actions"><div class="score-pill">✦ <b id="score">0</b> poin</div><div class="xp-pill">★ <b id="xp-total">{{ $totalXp }}</b> XP</div><button class="soft-button" id="journal">▤ Jurnal <b id="evidence-count">0/5</b></button><button class="soft-button" id="music-toggle" type="button" aria-pressed="true" aria-label="Matikan musik latar">♫ Musik: aktif</button><button class="soft-button" id="pause">Ⅱ Jeda</button></div></div>
   <div class="game-layout"><section class="world-card"><div class="world-toolbar"><span><i class="live-dot"></i> <b id="place-name"></b></span><span id="prompt">Jelajahi area untuk menemukan petunjuk</span></div><div class="canvas-frame"><canvas id="world" width="960" height="600" aria-label="Peta petualangan interaktif"></canvas><div class="mobile-pad" aria-label="Kontrol gerak"><button data-dir="up">▲</button><button data-dir="left">◀</button><button data-dir="down">▼</button><button data-dir="right">▶</button><button data-action="interact" class="interact-touch">Periksa</button></div></div><div class="world-legend"><span>WASD / panah bergerak</span><span><kbd>E</kbd> periksa</span><span><kbd>J</kbd> jurnal</span><span><kbd>Esc</kbd> jeda</span></div></section>
   <aside class="side"><div class="guide"><div class="guide-avatar">🕵️</div><div><b>Detektif JELITA</b><p id="guide-line">Ayo temukan semua petunjuk di sekitar kita!</p></div></div><section class="mission-card"><span class="eyebrow">TUJUAN MISI</span><h2 id="objective-title"></h2><ul id="objectives"></ul><div class="progress"><i id="progress-bar"></i></div><small id="progress-label"></small></section><section class="tip-card"><span>💡 PETUNJUK</span><p id="hint">Dekati benda yang berkilau, lalu tekan E untuk menyelidiki.</p></section><button class="journal-wide" id="journal-wide">▤ Buka Jurnal Bukti</button></aside></div>
  </section>
</main>
<dialog id="panel" class="panel"><button class="close" data-close aria-label="Tutup">×</button><div id="panel-content"></div></dialog>
<script>window.breathHunterInitial = {{ \Illuminate\Support\Js::from($progress) }};</script>
<script type="module">
  import('{{ asset('js/breath-hunter.js') }}?v={{ filemtime(public_path('js/breath-hunter.js')) }}').catch(error => {
    const status = document.getElementById('asset-status');
    const start = document.getElementById('start');
    if (status) status.textContent = `Game gagal dimuat: ${error.message || 'modul 3D tidak tersedia'} ${error.stack ? error.stack.split('\n')[1] || '' : ''}`;
    if (start) { start.disabled = true; start.textContent = 'Muat ulang halaman'; start.onclick = () => location.reload(); }
    console.error('Breath Hunter gagal diinisialisasi:', error);
  });
</script>
</body></html>
