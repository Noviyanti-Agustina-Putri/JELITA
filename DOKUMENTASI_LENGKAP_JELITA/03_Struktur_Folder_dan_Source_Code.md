# Struktur folder dan source code

| Lokasi | Fungsi khusus JELITA |
|---|---|
| app/Http/Controllers | AuthController, BelajarController, SiswaController, controller permainan dan evaluasi |
| app/Support | Bank soal, perhitungan progres, badge dan Excel |
| app/Models | Siswa, Kelas dan User |
| bootstrap/app.php | Alias middleware role dan auth.or.student |
| config | Konfigurasi database, auth, session dan layanan Laravel |
| database/migrations, seeders | Struktur tabel serta data awal kelas/kuis |
| public/js, public/css | Logika dan desain materi, permainan, dasbor |
| public/models, public/assets, public/img | Model organ, gambar, audio dan aset permainan |
| resources/views | Blade halaman siswa, guru, autentikasi dan permainan |
| resources/js, resources/css | Titik masuk Vite |
| routes/web.php | Route HTTP dan batasan role |
| storage | Cache, log dan file runtime; bukan bukti deployment |
| tests | PHPUnit fitur dan unit |
| vendor | Dependensi Composer terpasang |
| node_modules | Tidak ditemukan saat audit; dapat dipasang npm |

Inventaris file dapat dilihat pada 24_Daftar_File_dan_Lokasi_Penting.md.
