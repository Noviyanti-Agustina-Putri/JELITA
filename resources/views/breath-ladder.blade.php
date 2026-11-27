<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
<title>Breath &amp; Ladder Adventure | JeLiTa</title><link rel="stylesheet" href="{{ asset('css/breath-ladder.css') }}">
</head>
<body>
<header class="top"><a href="{{ route('mini-game') }}" class="back">Kembali ke Mini Game</a><strong>JeLiTa <span>BREATH &amp; LADDER</span></strong><span class="student">{{ $studentName }}</span></header>
<main id="app" data-start-url="{{ route('mini-game.breath-ladder.start') }}" data-action-url="{{ route('mini-game.breath-ladder.action') }}">
<section id="setup" class="setup card">
  <div class="hero"><div><p class="eyebrow">PAPAN PETUALANGAN PERNAPASAN</p><h1>Breath &amp; Ladder Adventure</h1><p>Lempar dadu, jelajahi tiga zona, dan jawab tantangan untuk menjadi Penjaga Pernapasan.</p></div><div class="oxy-hero" aria-label="Oxy">OXY<span>Siap menjelajah!</span></div></div>
  <div class="setup-grid">
    <label>Mode permainan<select id="mode"><option value="solo">Solo</option><option value="multiplayer">2 pemain (bergantian)</option></select></label>
    <label id="partner-wrap" hidden>Nama panggilan pemain 2<input id="partner" maxlength="32" placeholder="Contoh: Bima"></label>
    <div><label>Karakter kamu</label><div class="choices"><button class="character selected" data-char="oxy"><img class="avatar-chip sprite-chip" src="{{ asset('assets/breath-ladder/pawn-oxy.svg') }}" alt=""> Oxy</button><button class="character" data-char="explorer"><img class="avatar-chip sprite-chip" src="{{ asset('assets/breath-ladder/pawn-explorer.svg') }}" alt=""> Explorer</button></div></div>
    <div id="partner-character" hidden><label>Karakter pemain 2</label><div class="choices"><button class="character selected" data-char2="explorer"><img class="avatar-chip sprite-chip" src="{{ asset('assets/breath-ladder/pawn-explorer.svg') }}" alt=""> Explorer</button><button class="character" data-char2="oxy"><img class="avatar-chip sprite-chip" src="{{ asset('assets/breath-ladder/pawn-oxy.svg') }}" alt=""> Oxy</button></div></div>
  </div>
  <div class="how"><b>Cara bermain</b><ol><li>Setiap giliran, lempar dadu dan gerakkan bidak satu petak demi satu petak.</li><li>Kerjakan soal atau aktivitas pada petak tantangan sebelum melanjutkan.</li><li>Tangga membawamu naik, ular membawamu turun. Papan berisi Zona A, B, dan C.</li><li>Capai petak 40 dan jawab benar sedikitnya 4 dari 5 soal Final Challenge.</li></ol></div>
  <button id="start" class="primary">Mulai petualangan</button><p class="note">Progress dan laporan belajar tersimpan otomatis. Game ini tidak memberi XP.</p>
</section>
<section id="game" hidden>
  <div class="game-head"><div><p class="eyebrow">PETUALANGAN 40 PETAK</p><h1>Jelajahi jalur pernapasan</h1><p id="turn-label"></p></div><div class="actions"><button id="help" class="secondary">Cara bermain</button><button id="mute" class="secondary" aria-pressed="false">Suara: aktif</button><button id="book" class="secondary">Buku Organ</button><button id="report-button" class="secondary">Laporan</button></div></div>
  <div class="zones"><span class="zone-a-tag">Zona A - Organ &amp; jalur udara</span><span class="zone-b-tag">Zona B - Kualitas udara</span><span class="zone-c-tag">Zona C - Kebiasaan sehat</span></div>
  <div class="layout"><div class="board-wrap"><div id="board" class="board" aria-label="Papan ular tangga 40 petak"><div id="track-overlay" class="track-overlay" aria-hidden="true"></div></div><div class="board-key"><span><img src="{{ asset('assets/breath-ladder/ladder.svg') }}" alt="" class="key-sprite key-ladder-sprite">Tangga naik</span><span><img src="{{ asset('assets/breath-ladder/snake-12.svg') }}" alt="" class="key-sprite key-snake-sprite">Ular turun</span><span><i class="key-activity">!</i>Petak aktivitas</span></div></div>
  <aside class="side">
    <section class="dice-card"><div class="dice-stage"><img id="dice-face" class="dice-face" src="{{ asset('assets/breath-ladder/dice-1.svg') }}" alt="Dadu menunjukkan angka 1" role="img"></div><strong id="dice-result">Siap melempar</strong><button id="roll" class="primary">Lempar dadu</button><p id="status-text" aria-live="polite">Tunggu giliranmu untuk bergerak.</p></section>
    <section class="objective"><b>Giliran &amp; tujuan</b><p id="objective-text">Capai petak 40 dan jawab Final Challenge.</p><div id="player-stats"></div></section>
    <section class="oxy-tip"><span class="oxy-badge">OXY</span><p id="oxy-tip">Ayo jelajahi petak satu per satu. Aku akan membantumu belajar.</p></section>
  </aside></div>
</section></main>
<div id="challenge" class="veil" hidden><section class="dialog card"><button class="close" data-close="challenge" aria-label="Tutup">x</button><p class="eyebrow" id="challenge-meta"></p><h2 id="challenge-title">Tantangan</h2><p id="challenge-prompt"></p><div id="challenge-input"></div><div class="hint-controls"><button id="hint-toggle" class="secondary">Butuh petunjuk?</button><button id="hint-back" class="text-button" hidden>Kembali ke pertanyaan</button></div><section id="hint-panel" class="hint-panel" hidden><b>Petunjuk Oxy</b><p id="hint-text"></p><button id="hint-next" class="text-button" hidden>Petunjuk berikutnya</button></section><div id="feedback" aria-live="polite"></div><button id="submit-answer" class="primary">Periksa jawaban</button><button id="continue" class="primary" hidden>Lanjut</button></section></div>
<div id="help-modal" class="veil" hidden><section class="dialog card"><button class="close" data-close="help-modal" aria-label="Tutup">x</button><p class="eyebrow">CARA BERMAIN</p><h2>Jelajahi papan bersama Oxy</h2><ol class="help-list"><li>Pilih mode solo atau dua pemain.</li><li>Tekan Lempar dadu. Bidak bergerak satu petak setiap langkah.</li><li>Jawab tantangan yang terbuka. Gunakan petunjuk kapan saja tanpa penalti.</li><li>Tangga dan ular aktif setelah tantangan di petaknya selesai.</li><li>Menang dengan menjawab minimal 4 dari 5 soal Final Challenge di petak 40.</li></ol><p>Zona A membahas organ dan jalur udara; Zona B membahas kualitas udara; Zona C membahas kebiasaan sehat.</p></section></div>
<div id="book-modal" class="veil" hidden><section class="dialog card"><button class="close" data-close="book-modal">x</button><p class="eyebrow">BUKU ORGAN</p><h2>Catatan petualangan</h2><div id="book-content"></div></section></div>
<div id="report-modal" class="veil" hidden><section class="dialog card"><button class="close" data-close="report-modal">x</button><p class="eyebrow">LAPORAN BELAJAR</p><h2 id="report-title">Progress pemain</h2><div id="report-content"></div></section></div>
<script>window.BREATH_LADDER={studentName:@json($studentName),state:@json($gameState),gameId:@json($gameId),questions:@json($questions),assetBase:@json(asset('assets/breath-ladder'))};</script><script src="{{ asset('js/breath-ladder.js') }}" defer></script></body></html>
