# Database dan relasi

Buka [erd.mmd](erd.mmd) dan [erd.png](erd.png); inventaris kolom/tipe/primary key/foreign key hasil pemeriksaan skema aktual ada di [skema_kolom.tsv](skema_kolom.tsv). Diagram memuat relasi eksplisit; tabel tanpa garis tidak otomatis memiliki foreign key.

| Kelompok | Fungsi |
|---|---|
| kelas → siswa | Satu kelas memiliki banyak siswa |
| siswa → xp_siswa, tebak_organ_games, breath_hunter_progress | Satu siswa satu baris per tabel sesuai unique migration |
| siswa → xp_aktivitas, evaluasi_akhir_attempts, breath_ladder_games, student_game_progress | Banyak catatan/aktivitas; student_game_progress unik per siswa dan game |
| topik → materi, kuis → pertanyaan_kuis → opsi_kuis | Materi dan bank soal |
| siswa + kuis → percobaan_kuis → jawaban_kuis | Percobaan dan pilihan jawaban |
| materi → latihan; siswa/materi → progres_siswa | Struktur ada; alur utama aktifnya belum ditemukan |
| users, sessions, cache, jobs, migrations dan tabel pendukung | Akun guru dan infrastruktur Laravel; periksa skema aktual |

Model Eloquent eksplisit: Siswa::kelas; query lain banyak memakai DB::table. Status migration diperiksa lokal, bukan bukti semua tabel digunakan.
**Bukti:** database/migrations; app/Models/Siswa.php; app/Support/LearningProgress.php.

## Inventaris tabel pada database lokal

Kolom lengkap dan tipe tersedia dalam [skema_kolom.tsv](skema_kolom.tsv). Daftar ini menunjukkan struktur, bukan bukti bahwa setiap tabel terisi atau dipakai.

| Tabel | Kunci utama | Kolom yang merujuk tabel lain |
|---|---|---|
| breath_hunter_progress | id | siswa_id ? siswa |
| breath_ladder_games | game_id | siswa_id ? siswa |
| cache | key | ? |
| cache_locks | key | ? |
| evaluasi_akhir_attempts | id | siswa_id ? siswa |
| failed_jobs | id | ? |
| jawaban_kuis | jawaban_id | percobaan_id ? percobaan_kuis; pertanyaan_id ? pertanyaan_kuis; opsi_id ? opsi_kuis |
| jawaban_latihan | jawaban_latihan_id | latihan_id ? latihan; siswa_id ? siswa |
| jobs | id | ? |
| job_batches | id | ? |
| kelas | kelas_id | ? |
| kuis | kuis_id | topik_id ? topik |
| latihan | latihan_id | materi_id ? materi |
| materi | materi_id | topik_id ? topik |
| migrations | id | ? |
| opsi_kuis | opsi_id | pertanyaan_id ? pertanyaan_kuis |
| password_reset_tokens | email | ? |
| percobaan_kuis | percobaan_id | kuis_id ? kuis; siswa_id ? siswa |
| pertanyaan_kuis | pertanyaan_id | kuis_id ? kuis |
| progres_siswa | progres_id | siswa_id ? siswa; materi_id ? materi |
| sessions | id | ? |
| siswa | siswa_id | kelas_id ? kelas |
| student_game_progress | id | siswa_id ? siswa |
| tebak_organ_games | id | siswa_id ? siswa |
| topik | topik_id | ? |
| users | id | ? |
| xp_aktivitas | xp_aktivitas_id | siswa_id ? siswa |
| xp_siswa | xp_id | siswa_id ? siswa |
