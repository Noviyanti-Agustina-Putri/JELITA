# Fitur siswa

| Fitur | Interaksi dan keluaran | Bukti |
|---|---|---|
| Beranda | Navigasi ke materi, permainan dan dasbor | resources/views/welcome.blade.php |
| Dasbor | Profil aktual, kelas, XP, leaderboard, evaluasi | SiswaController::dashboardSiswa; resources/views/dashboard-siswa.blade.php |
| Materi | Pilih A/B/C; teks dan demonstrasi | BelajarController::show; public/js/belajar.js |
| Eksplorasi | Model Viewer, tombol/titik organ dan informasi | resources/views/belajar.blade.php; public/js/belajar.js |
| Rangkuman | Tahap lanjutan, navigasi berdasarkan aktivitas selesai | public/js/belajar.js; LearningProgress |
| Kuis | Pilih lima jawaban, kirim JSON, dapat hasil dan kesempatan ulang | BelajarController::submitSectionQuiz |
| Evaluasi | 15 pilihan, nilai dan pembahasan | FinalAssessmentController; FinalAssessment |
| Progres | Aktivitas selesai di xp_aktivitas; total di xp_siswa | LearningProgress |

Tampilan bergantung koneksi dan dukungan WebGL; belum semua fitur diuji nyata pada semua perangkat.
