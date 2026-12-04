# XP, level dan badge

XP tahap materi/eksplorasi/rangkuman/kuis: 10 per tahap pertama, empat tahap × tiga bagian = 120 maksimum satu putaran. Kuis harus lolos agar mendapat XP. Unik siswa/bagian/aktivitas dan pemeriksaan data lama mencegah hadiah duplikat. Breath Hunter memberi 5 XP per bukti baru dan bonus 15 per misi lengkap, maksimal 120; bukti duplikat tidak diberi hadiah lagi. Level = floor(total XP / 100) + 1. Badge dihitung saat tampilan, bukan tabel badge: 0 Mulai Belajar; 1–59 Penjelajah Pemula; 60–119 Penjelajah Aktif; 120–199 Penjelajah Hebat; ≥200 Bintang Pernapasan.

Reset materi hanya jika tiga bagian selesai dan evaluasi terbaru tuntas; mengurangi XP materi dan menghapus catatan tahap, mempertahankan nilai dan XP permainan. XP game lain belum otomatis diseragamkan.
**Bukti:** BelajarController::awardXp/restartLearning; BreathHunterController::submitEvidence; app/Support/StudentBadge.php; LearningProgress.php.
