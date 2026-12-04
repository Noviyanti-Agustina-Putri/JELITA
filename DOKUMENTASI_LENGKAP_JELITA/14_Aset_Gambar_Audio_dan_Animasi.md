# Inventaris aset

Inventaris 750 file terdeteksi: [inventaris_aset.tsv](inventaris_aset.tsv). TSV dapat dibuka sebagai teks atau spreadsheet. Kolom memuat path, format, ukuran, resolusi PNG jika terbaca, serta maksimal empat rujukan statis. Pencarian nama file tidak membuktikan aset digunakan/tidak digunakan karena path dinamis; sumber dan lisensi ditandai belum diverifikasi. Resolusi format lain belum diperiksa.

| Kelompok | Contoh | Pemakaian |
|---|---|---|
| Logo | public/img/jelita-logo-display.png | Header view |
| Organ | public/models/*.glb | Model Viewer; JS/view |
| Ular tangga | public/assets/breath-ladder | papan, dadu, karakter |
| Kelotok | public/assets/pixel-art | sprite/lingkungan 2D; kelotok.js |
| BUKAH | public/assets/respiratory-run | model dan lingkungan; main.js |
| Hunter | public/assets/games/breath-hunter* | sprite dan aset 3D |
| Audio | public/assets/audio/*.mpeg | music tags di view game |

GLB/model 3D dan audio memerlukan browser yang mendukung; optimasi dan hak pakai perlu diperiksa, tidak dapat disimpulkan sekadar dari format.
