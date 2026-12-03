# Pengujian manual Petualangan Kelotok

Gunakan akun uji yang boleh diulang progres Kelotoknya. Buka `/mini-game/petualangan-kelotok`; jangan hapus data browser untuk menguji akun lain. Catat browser, ukuran layar, tanggal, dan lampirkan screenshot yang diminta. Isi hasil aktual, status Lulus/Gagal, dan catatan pada setiap kasus.

| ID | Kondisi awal dan langkah | Hasil yang diharapkan | Screenshot | Hasil aktual | Lulus/Gagal | Catatan |
|---|---|---|---|---|---|---|
| K01 | Akun tanpa progres: buka halaman, baca panduan, tekan Mulai. | Tujuan dan kontrol jelas; Misi 1 mulai. | Pembuka | | | |
| K02 | Saat berjalan, tahan lalu lepas W dan panah; ulangi A/D dan panah kiri/kanan. | Kapal bergerak dan berhenti; halaman tidak bergulir. | Kapal | | | |
| K03 | Tekan-tahan setiap tombol virtual, lepaskan di luar tombol; coba pointer cancel dan pindah jendela. | Kapal berhenti, tidak ada input tertahan. | D-pad | | | |
| K04 | Bergerak ke kedua tepi sungai lalu kembali ke tengah. | Tidak melewati daratan dan tidak terjebak. | Tepi | | | |
| K05 | Misi 1: ikuti petunjuk ke kiri sampai penanda; tekan Amati, jawab salah lalu benar, lanjutkan. | Materi dan umpan balik muncul; panel Misi 1 berhasil tampil. | Misi 1 dan keberhasilan | | | |
| K06 | Pada panel keberhasilan Misi 1, refresh, pilih Lanjutkan; lalu tekan Lanjutkan Perjalanan. | Panel pulih; posisi, arah dan lingkungan tidak melompat saat Misi 2 dimulai. | Sebelum/sesudah | | | |
| K07 | Misi 2: ikuti tiga penanda bergantian kiri, kanan, tengah; buka Body Explorer. | Penanda dihitung berurutan; kapal berhenti; simulasi terbuka. | Ketiga penanda | | | |
| K08 | Putar pengenalan organ; jeda, lanjut, kemudian pilih tahap berikutnya. | Nama dan jalur sesuai; posisi animasi bertahan saat jeda. | Animasi | | | |
| K09 | Susun Hidung dan Faring; refresh, pilih Lanjutkan. | Tahap susun dan dua pilihan pulih. | Slot sebelum/sesudah | | | |
| K10 | Selesaikan tujuh slot, jalankan partikel hingga pertukaran gas, refresh dan lanjutkan. | Tahap terakhir pulih dan tombol Lanjutkan Perjalanan tersedia. | Pertukaran gas | | | |
| K11 | Tekan Lanjutkan pada Body Explorer dan panel keberhasilan Misi 2. | Misi 3 aktif tanpa memindahkan kapal atau kamera ke awal. | Sebelum/sesudah | | | |
| K12 | Misi 3: ikuti petunjuk ke hutan hijau, amati, jawab salah lalu benar; lanjutkan. | Penjelasan muncul; Misi 3 selesai dan kapal tetap di lokasi. | Misi 3 | | | |
| K13 | Misi 4: dekati ketiga simbol pada lajur yang ditunjukkan, amati dan jawab. | Simbol hanya terambil ketika didekati; Misi 4 selesai. | Misi 4 | | | |
| K14 | Misi 5: lewati tiga simbol dan penanda akhir, buka tantangan; jawab salah lalu semua benar. | Jawaban salah dapat diperbaiki; ringkasan lima misi muncul tanpa XP. | Misi 5 dan ringkasan | | | |
| K15 | Di tengah perjalanan, catat lokasi dan arah; refresh lalu pilih Lanjutkan. | Lokasi, orientasi dan penanda yang sudah dilewati pulih; kapal diam sampai input. | Sebelum/sesudah | | | |
| K16 | Di soal Misi 1, 3, atau 4 pilih jawaban salah; refresh dan lanjutkan. Ulangi setelah jawaban benar sebelum lanjut. | Soal dan umpan balik terakhir pulih tanpa menyelesaikan misi dua kali. | Soal sebelum/sesudah | | | |
| K17 | Saat perjalanan tekan Jeda; coba semua kontrol, lalu Lanjut. | Kapal diam saat jeda dan kembali dapat dikendalikan setelah lanjut. | Jeda | | | |
| K18 | Pada modal progres pilih Mulai dari Awal lalu Batal; buka lagi dan konfirmasi reset. | Batal mempertahankan progres; konfirmasi memulai Misi 1. | Kedua dialog | | | |
| K19 | Catat progres akun A; keluar dan masuk akun B, buka permainan; kembali ke A. | B tidak memuat progres A; progres A tetap tersedia. | Dialog masing-masing | | | |
| K20 | Selesaikan permainan, tekan Main Lagi; kemudian pilih Menu Mini Game. | Permainan baru dimulai dari Misi 1; menu terbuka. | Ringkasan | | | |
| K21 | Ulangi kasus K01-K20 pada desktop 1920x1080, laptop 1366x768, tablet 768x1024, mobile 390x844 dan 412x915. | Tidak ada tumpang tindih atau scroll horizontal; kontrol dapat dijangkau. | Setiap ukuran | | | |
| K22 | Buka developer tools Console sebelum permainan; jalankan K01-K20 dan periksa Network. | Tidak ada error baru atau aset gagal dimuat. | Console dan Network | | | |

Catat setiap penyimpangan dan tahapan tepat saat terjadi. Progress lokal hanya berlaku di browser dan akun yang sama; jangan menganggap hasil manual sebagai pengujian sinkronisasi antarperangkat.

## Spesifikasi aset animasi yang masih diperlukan

Referensi visual: `public/assets/pixel-art/respiratory-explorer-v2.png` (1536 x 1024). Buat setiap layer sebagai PNG transparan 1536 x 1024 dengan registrasi pada canvas yang sama, tanpa mengubah perspektif kepala samping dan dada depan pada referensi. Lapisan yang diperlukan: `body-base.png` (kepala, batang tubuh, tanpa organ bergerak); `lung-right.png` dan `lung-left.png` (paru-paru anatomis, pivot masing-masing di hilus dekat percabangan trakea); `diaphragm.png` (otot diafragma, pivot di kedua ujung bawah rongga dada, dengan bentuk relaksasi dan kontraksi yang cocok); `airway.png` (rongga hidung hingga cabang bronkiolus, posisi tetap); `alveoli-capillary.png` (gugusan alveolus dan kapiler, posisi tetap); `red-cell.png` (sel darah merah transparan untuk bergerak mengikuti kapiler). Semua lapisan perlu gaya, pencahayaan, warna, dan proporsi yang cocok dengan ilustrasi referensi. Pembesaran alveolus memerlukan jalur kapiler dan batas dinding yang ditandai terpisah untuk menyelaraskan animasi gas. Jangan menganggap spesifikasi ini sebagai aset yang sudah dibuat atau divalidasi secara anatomi.
