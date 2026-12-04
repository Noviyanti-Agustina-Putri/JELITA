# Keamanan dan keterbatasan

- Login siswa hanya NISN dan kode kelas bersama: risiko penyamaran. Pembatasan throttle membantu tetapi bukan identitas pribadi. Guru melihat seluruh kelas. Bukti AuthController, routes/web.php.
- Guru memakai hash; session diregenerasi saat login dan diinvalidasi saat logout; CSRF tersedia di form/permintaan. Tidak berarti aplikasi aman sepenuhnya.
- Kelotok/BUKAH mengirim state dari browser; server memeriksa bentuk dan ukuran tetapi tidak memverifikasi seluruh pencapaian, sehingga data dapat dimanipulasi oleh klien. Bukti StudentGameProgressController.
- Konten bank kuis harus cocok dengan data database; kegagalan penyimpanan harus dipantau. Leaderboard bukan penilaian menyeluruh semua aktivitas.
- CDN model/font memerlukan koneksi; WebGL bergantung perangkat. APP_DEBUG pada contoh untuk lokal, perlu konfigurasi produksi yang aman. Tidak ditemukan bukti deployment publik atau validasi pengguna lengkap.
- Pemeriksaan sumber aset/lisensi belum lengkap; lihat inventaris. Tidak ada bukti rotasi kredensial dan keamanan server produksi.
