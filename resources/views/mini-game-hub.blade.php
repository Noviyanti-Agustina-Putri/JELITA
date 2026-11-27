<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#F5FAFF">
<meta name="description" content="Pilih mini game pembelajaran JeLiTa."><link rel="icon" href="{{ asset('img/jelita-logo.png') }}">
<link rel="stylesheet" href="{{ asset('css/mini-game-hub.css') }}"><title>Kumpulan Mini Game | JeLiTa</title>
</head>
<body>
<header class="hub-header"><a href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo.png') }}" alt="JeLiTa"></a><nav><a href="{{ route('home') }}">Beranda</a><a class="active" href="{{ route('mini-game') }}">Mini Game</a><a href="{{ route('materi.index') }}">Materi</a></nav></header>
<main class="hub-main"><section class="hub-intro"><span class="eyebrow">MINI GAME</span><h1>Pilih permainan</h1><p>Belajar tentang udara dan sistem pernapasan. Pilih permainan untuk mulai.</p></section>
<section class="game-grid" aria-label="Daftar mini game">
<a class="game-card" href="{{ route('mini-game.kelotok') }}"><div class="card-copy"><div class="card-heading"><span class="card-number">01</span><span class="game-type">Petualangan</span></div><h2>Petualangan Kelotok: Misi Udara Bersih</h2><p>Jelajahi sungai, hindari asap, dan pelajari hubungan hutan dengan udara bersih.</p><span class="play-button">Mulai petualangan <b aria-hidden="true">→</b></span></div></a>
<a class="game-card" href="{{ route('mini-game.paru-paruku') }}"><div class="card-copy"><div class="card-heading"><span class="card-number">02</span><span class="game-type">Eksperimen</span></div><h2>Apa yang Terjadi pada Paru-Paruku?</h2><p>Bandingkan udara segar dan asap, lalu amati jalur pernapasan pada model 3D.</p><span class="play-button">Mulai eksperimen <b aria-hidden="true">→</b></span></div></a>
<a class="game-card" href="{{ route('mini-game.respiratory-quest') }}"><div class="card-copy"><div class="card-heading"><span class="card-number">03</span><span class="game-type">RPG pixel art · prototipe</span></div><h2>Respiratory Quest: Petualangan Menjelajahi Tubuh</h2><p>Kendalikan penjelajah mini, saring debu, temukan organ, dan bantu Oxy membuka gerbang hidung.</p><span class="play-button">Mulai petualangan <b aria-hidden="true">→</b></span></div></a>
<a class="game-card" href="{{ route('mini-game.breath-hunter') }}"><div class="card-copy"><div class="card-heading"><span class="card-number">04</span><span class="game-type">Petualangan · 3 misi</span></div><h2>Breath Hunter: Misteri Udara Bersih</h2><p>Jelajahi rumah, jalan raya, dan sekolah untuk menemukan petunjuk udara sehat.</p><span class="play-button">Mulai menyelidiki <b aria-hidden="true">→</b></span></div></a>
</section></main>
<footer class="hub-footer"><span>JeLiTa · Jelajahi Tubuh Kita</span><a href="{{ route('home') }}">Kembali ke Beranda</a></footer>
</body></html>
