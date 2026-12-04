# Mini game

Menu aktif ada enam kartu di resources/views/mini-game-hub.blade.php; dua kartu terakhir bernomor 05 pada sumber.

| Permainan | Cara dan penyimpanan | Bukti |
|---|---|---|
| Kelotok | Lima misi; gerak perahu, checkpoint, soal dan eksplorasi; state versi 2 disinkronkan melalui student_game_progress, cache browser; nilai state dikirim klien | public/js/kelotok.js; StudentGameProgressController |
| BUKAH / Respiratory Run | Lari 3D, rintangan, benda dan soal dalam tiga bab; state disinkronkan seperti Kelotok | public/js/respiratory-run/main.js |
| Breath Hunter | Tiga misi rumah/jalan/sekolah, lima bukti per misi; server memvalidasi jawaban dan pemberian XP | BreathHunterController; public/js/breath-hunter.js |
| Breath & Ladder | 40 petak; dadu acak server, tantangan, tangga/ular, bot, final 4/5; state server | BreathLadderController; BreathLadderBank; public/js/breath-ladder.js |
| Memory Flip Card | Cocokkan 6/8/10 pasang; skor/langkah/waktu di JS; penyimpanan akun tidak ditemukan | public/js/memory-flip-card.js |
| Tebak Organ | Sembilan nama diacak, posisi petunjuk diacak, isi huruf, hint dan validasi server; satu state siswa | TebakOrganController; TebakOrganBank |

Puzzle Paru-Paru sebagai pengganti Breath Hunter **belum ditemukan** pada route/menu aktif. Adanya kata puzzle pada fitur lain bukan bukti game ini selesai. File respiratory-quest dan mini-game-v2 ada tetapi route aktif tersendiri tidak ditemukan di routes/web.php. Skor dan XP game tidak identik: hanya XP yang benar-benar dicatat pada server boleh disebut XP akun.
