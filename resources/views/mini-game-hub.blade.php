<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#F5FAFF">
<meta name="description" content="Pilih mini game pembelajaran JeLiTa."><link rel="icon" href="{{ asset('img/jelita-logo.png') }}">
<link rel="stylesheet" href="{{ asset('css/mini-game-hub.css') }}"><title>Kumpulan Mini Game | JeLiTa</title>
</head>
<body>
<header class="hub-header"><a href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo.png') }}" alt="JeLiTa"></a><nav><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('mini-game') }}">Mini Game</a><a href="{{ route('materi.index') }}">Materi</a></nav></header>
<main class="hub-main"><section class="hub-intro"><span class="eyebrow">RUANG BERMAIN BODY EXPLORER</span><h1>Pilih <em>Mini Game</em></h1><p>Main sambil belajar tentang udara dan sistem pernapasan. Pilih petualangan yang ingin kamu mulai!</p><div class="game-count"><span>🎮</span><b>2 petualangan tersedia</b></div></section>
<section class="game-grid" aria-label="Daftar mini game">
<a class="game-card kelotok-card" href="{{ route('mini-game.kelotok') }}"><div class="card-art river-art" aria-hidden="true"><span class="sun">☀</span><span class="hill hill-one"></span><span class="hill hill-two"></span><span class="river"></span><span class="boat">🛶</span><span class="tree tree-one">🌳</span><span class="tree tree-two">🌴</span><span class="art-label">MISI UDARA BERSIH</span></div><div class="card-copy"><span class="card-number">MINI GAME 01 · PETUALANGAN 3D</span><h2>Petualangan Kelotok:<br>Misi Udara Bersih</h2><p>Jelajahi sungai Kalimantan, hindari asap, temukan hutan hijau, dan ikuti perjalanan udara sampai ke alveolus.</p><div class="card-meta"><span>🛶 Kendalikan kelotok</span><span>⏱ Jelajahi misinya</span></div><span class="play-button">Mulai Petualangan <b>→</b></span></div></a>
<a class="game-card lungs-card" href="{{ route('mini-game.paru-paruku') }}"><div class="card-art lungs-art" aria-hidden="true"><span class="orbit orbit-a"></span><span class="orbit orbit-b"></span><span class="lungs">🫁</span><span class="spark spark-a">✦</span><span class="spark spark-b">✧</span><span class="art-label">EKSPERIMEN PERNAPASAN</span></div><div class="card-copy"><span class="card-number">MINI GAME 02 · EKSPERIMEN</span><h2>Apa yang Terjadi pada<br>Paru-Paruku?</h2><p>Bandingkan udara segar dan asap, amati jalur pernapasan pada model 3D, lalu selesaikan tantangannya.</p><div class="card-meta"><span>🫁 Model 3D interaktif</span><span>🧩 Eksperimen pilihanmu</span></div><span class="play-button">Pilih Eksperimen <b>→</b></span></div></a>
</section><p class="hub-note">Progres petualangan tersimpan di browser ini.</p></main>
<footer class="hub-footer"><span>JeLiTa · Jelajahi Tubuh Kita</span><a href="{{ route('home') }}">Kembali ke Beranda</a></footer>
</body></html>
