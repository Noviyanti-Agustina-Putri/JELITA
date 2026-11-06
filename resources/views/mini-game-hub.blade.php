<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#F5FAFF">
<meta name="description" content="Pilih mini game pembelajaran JeLiTa."><link rel="icon" href="{{ asset('img/jelita-logo.png') }}">
<link rel="stylesheet" href="{{ asset('css/mini-game-hub.css') }}"><title>Kumpulan Mini Game | JeLiTa</title>
</head>
<body>
<header class="hub-header"><a href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo.png') }}" alt="JeLiTa"></a><nav><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('mini-game') }}">Mini Game</a><a href="{{ route('materi.index') }}">Materi</a></nav></header>
<main class="hub-main"><section class="hub-intro"><span class="eyebrow">AREA MINI GAME</span><h1>Pilih <em>Mini Game</em></h1><p>Belajar tentang udara dan sistem pernapasan melalui dua permainan interaktif.</p></section>
<section class="game-grid" aria-label="Daftar mini game">
<a class="game-card kelotok-card" href="{{ route('mini-game.kelotok') }}"><div class="card-art river-art" aria-hidden="true"><span class="sun"></span><span class="hill hill-one"></span><span class="hill hill-two"></span><span class="river"></span><span class="boat"></span><span class="tree tree-one"></span><span class="tree tree-two"></span><span class="art-label">MISI UDARA BERSIH</span></div><div class="card-copy"><span class="card-number">MINI GAME 01 · PETUALANGAN 3D</span><h2>Petualangan Kelotok:<br>Misi Udara Bersih</h2><p>Jelajahi sungai Kalimantan, hindari asap, temukan hutan hijau, dan ikuti perjalanan udara sampai ke alveolus.</p><span class="play-button">Mulai Petualangan <b>→</b></span></div></a>
<a class="game-card lungs-card" href="{{ route('mini-game.paru-paruku') }}"><div class="card-art lungs-art" aria-hidden="true"><span class="orbit orbit-a"></span><span class="orbit orbit-b"></span><svg class="lungs" viewBox="0 0 120 120" focusable="false"><path d="M54 16v30M66 16v30M54 36 42 49m24-13 12 13" fill="none" stroke="#d8947e" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/><path d="M50 43c-9-8-17-5-23 5-7 12-12 31-8 45 3 10 13 13 23 6 8-6 12-17 12-30V49M70 43c9-8 17-5 23 5 7 12 12 31 8 45-3 10-13 13-23 6-8-6-12-17-12-30V49" fill="#f4a6b8" stroke="#cf7f98" stroke-width="4" stroke-linejoin="round"/><path d="M60 47v40M60 62 48 72m12-10 12 10" fill="none" stroke="#d8947e" stroke-width="4" stroke-linecap="round"/></svg><span class="spark spark-a"></span><span class="spark spark-b"></span><span class="art-label">EKSPERIMEN PERNAPASAN</span></div><div class="card-copy"><span class="card-number">MINI GAME 02 · EKSPERIMEN</span><h2>Apa yang Terjadi pada<br>Paru-Paruku?</h2><p>Bandingkan udara segar dan asap, amati jalur pernapasan pada model 3D, lalu selesaikan tantangannya.</p><span class="play-button">Pilih Eksperimen <b>→</b></span></div></a>
</section></main>
<footer class="hub-footer"><span>JeLiTa · Jelajahi Tubuh Kita</span><a href="{{ route('home') }}">Kembali ke Beranda</a></footer>
</body></html>
