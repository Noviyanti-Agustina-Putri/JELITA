# Pertanyaan dosen dan jawaban

## 1. Apa itu JELITA?

**Singkat:** Media web pendamping IPAS VI tentang pernapasan.

**Teknis:** Materi dan route dijelaskan di LearningSections.php dan routes/web.php.

## 2. Apa tujuan aplikasi?

**Singkat:** Mendukung belajar dengan materi interaktif.

**Teknis:** Pengaruhnya pada hasil belajar belum dibuktikan uji lapangan.

## 3. Siapa penggunanya?

**Singkat:** Siswa dan guru.

**Teknis:** Middleware role membedakan route.

## 4. Apakah menggantikan guru?

**Singkat:** Tidak, sebagai pendamping.

**Teknis:** Guru tetap membimbing dan membaca hasil.

## 5. Mengapa materi perlu visual?

**Singkat:** Organ dan gerak napas sulit diamati langsung.

**Teknis:** Model dan diagram ada di belajar.js.

## 6. Apa topik utama?

**Singkat:** Sistem pernapasan manusia.

**Teknis:** Tiga bagian ada di LearningSections.

## 7. Apa fungsi hidung?

**Singkat:** Membantu menyaring dan menyiapkan udara.

**Teknis:** TebakOrganBank menyebut penyaringan, penghangatan dan pelembapan.

## 8. Apa fungsi trakea?

**Singkat:** Menyalurkan udara ke bronkus.

**Teknis:** Lihat TebakOrganBank.

## 9. Apa itu alveolus?

**Singkat:** Kantung kecil tempat pertukaran gas.

**Teknis:** Materi dan bank soal menjelaskannya.

## 10. Apa peran diafragma?

**Singkat:** Membantu perubahan rongga dada saat bernapas.

**Teknis:** Materi menunjukkan gerak turun dan naik.

## 11. Mengapa Laravel?

**Singkat:** Dipakai untuk route, data dan session.

**Teknis:** Implementasi tercatat dalam composer.json dan routes/web.php; alasan historis tidak diverifikasi.

## 12. Apa itu route?

**Singkat:** Alamat yang mengarahkan permintaan.

**Teknis:** Contoh POST /masuk/siswa.

## 13. Apa tugas controller?

**Singkat:** Memvalidasi dan mengolah permintaan.

**Teknis:** AuthController dan BelajarController.

## 14. Apa itu Blade?

**Singkat:** Template halaman Laravel.

**Teknis:** resources/views berisi file Blade.

## 15. Apa itu middleware?

**Singkat:** Pemeriksa sebelum route dijalankan.

**Teknis:** EnsureRole memeriksa peran.

## 16. Apa fungsi JavaScript?

**Singkat:** Menjalankan interaksi di browser.

**Teknis:** public/js/belajar.js dan game.

## 17. Apa itu Model Viewer?

**Singkat:** Komponen untuk menampilkan model 3D.

**Teknis:** CDN versi 4.0.0 ada di view belajar.

## 18. Apa itu Three.js?

**Singkat:** Pustaka grafis 3D.

**Teknis:** Respiratory Run memakai modul lokal r180.

## 19. Apakah seluruh halaman diuji di ponsel?

**Singkat:** Belum terbukti semua perangkat.

**Teknis:** Ada CSS responsif; uji fisik masih diperlukan.

## 20. Database apa?

**Singkat:** MariaDB lokal yang dikonfigurasi melalui koneksi MySQL.

**Teknis:** config/database.php dan environment lokal.

## 21. Apa itu migration?

**Singkat:** Definisi perubahan struktur tabel.

**Teknis:** File database/migrations.

## 22. Apa itu seeder?

**Singkat:** Pengisi data awal.

**Teknis:** DatabaseSeeder dan LearningQuizSeeder.

## 23. Apa itu primary key?

**Singkat:** Identitas unik suatu baris.

**Teknis:** Contoh siswa.siswa_id.

## 24. Apa itu foreign key?

**Singkat:** Rujukan ke baris tabel lain.

**Teknis:** siswa.kelas_id merujuk kelas.

## 25. Apa itu one-to-many?

**Singkat:** Satu data terkait banyak data lain.

**Teknis:** Satu kelas memiliki banyak siswa.

## 26. Apakah semua tabel dipakai?

**Singkat:** Tidak semua.

**Teknis:** Materi utama di kode; progres utama dari xp_aktivitas.

## 27. Bagaimana siswa login?

**Singkat:** Dengan NISN dan kode kelas.

**Teknis:** AuthController::loginSiswa.

## 28. Bagaimana guru login?

**Singkat:** Dengan email dan kata sandi.

**Teknis:** Auth::attempt memeriksa role guru.

## 29. Apakah kode kelas aman sebagai password pribadi?

**Singkat:** Tidak sepenuhnya.

**Teknis:** Siapa pun yang mengetahui NISN dan kode dapat mencoba masuk.

## 30. Bagaimana membatasi akses?

**Singkat:** Middleware memeriksa role dan session.

**Teknis:** EnsureRole dan auth.or.student.

## 31. Bagaimana logout?

**Singkat:** Session dihapus dan token diperbarui.

**Teknis:** AuthController::logout.

## 32. Berapa soal kuis bagian?

**Singkat:** Lima soal.

**Teknis:** SectionQuiz dan SubtopicTwoQuiz.

## 33. Bagaimana nilai kuis dihitung?

**Singkat:** Benar dibagi lima lalu dikali 100.

**Teknis:** BelajarController menyimpan percobaan dan jawaban.

## 34. Berapa soal evaluasi?

**Singkat:** Lima belas soal.

**Teknis:** FinalAssessment::TOTAL.

## 35. Apakah nilai pengulangan tersimpan?

**Singkat:** Ya, jika pengiriman tersimpan.

**Teknis:** percobaan_kuis dan evaluasi_akhir_attempts.

## 36. Berapa KKM?

**Singkat:** Ada ambang internal; siswa diminta mengulang jika belum tuntas.

**Teknis:** Konstanta server memuat ambang; tidak ditampilkan pada siswa.

## 37. Apa itu XP?

**Singkat:** Poin pengalaman untuk aktivitas tertentu.

**Teknis:** xp_siswa dan xp_aktivitas.

## 38. Bagaimana mencegah XP berulang?

**Singkat:** Tahap unik per siswa dan putaran.

**Teknis:** insertOrIgnore dan unique index.

## 39. Apa lencana?

**Singkat:** Label berdasarkan total XP.

**Teknis:** StudentBadge::forXp.

## 40. Apa semua game memberi XP akun?

**Singkat:** Tidak.

**Teknis:** Hunter menambah XP akun; game lain perlu diperiksa satu per satu.

## 41. Apa game yang tersedia?

**Singkat:** Enam kartu aktif.

**Teknis:** mini-game-hub.blade.php.

## 42. Apakah Puzzle Paru-Paru sudah aktif?

**Singkat:** Belum ditemukan pada menu atau route aktif.

**Teknis:** Breath Hunter masih terhubung.

## 43. Apa aturan ular tangga?

**Singkat:** Dadu, tantangan dan final lima soal.

**Teknis:** Server membutuhkan empat jawaban benar untuk final.

## 44. Di mana progres Tebak Organ?

**Singkat:** Di database per siswa.

**Teknis:** tebak_organ_games.

## 45. Bagaimana Kelotok disimpan?

**Singkat:** State disinkronkan ke database dan dicadangkan di browser.

**Teknis:** student_game_progress dan student-game-sync.js.

## 46. Apakah state game dari browser dapat dimanipulasi?

**Singkat:** Ada risiko.

**Teknis:** Server belum memvalidasi seluruh pencapaian.

## 47. Dari mana semua aset berasal?

**Singkat:** Belum seluruh sumber diketahui.

**Teknis:** Lihat inventaris dan lisensi yang tersedia.

## 48. Apa itu GLB?

**Singkat:** Format model 3D.

**Teknis:** public/models dan model-viewer.

## 49. Bagaimana data diekspor?

**Singkat:** Guru mengunduh XLSX.

**Teknis:** AssessmentSpreadsheet memakai ZipArchive.

## 50. Apa hasil pengujian?

**Singkat:** 76 tes lulus saat audit lokal.

**Teknis:** PHPUnit dengan SQLite in-memory; bukan semua perangkat.

## 51. Apakah ada uji pengguna?

**Singkat:** Belum ada hasil yang dapat diverifikasi di audit.

**Teknis:** Wawancara dalam laporan bukan pengujian usability.

## 52. Apa keterbatasan utama?

**Singkat:** Keamanan kode bersama, validasi pengguna dan sinkronisasi.

**Teknis:** Lihat 19_Keamanan_dan_Keterbatasan.md.

## 53. Bagaimana menjalankan?

**Singkat:** Konfigurasi dependensi, database dan server.

**Teknis:** Lihat 17_Panduan_Menjalankan_Aplikasi.md.

## 54. Apakah sudah deployment publik?

**Singkat:** Belum dapat diverifikasi.

**Teknis:** Tidak ada bukti URL publik dalam audit.
