# Teknologi dan tools

Versi berikut adalah hasil pemeriksaan 4 Desember 2026 pada komputer ini; tidak otomatis berlaku di komputer lain. Tanda ^ berarti rentang yang diminta, bukan versi terpasang.

| Teknologi | Versi | Kegunaan dan bukti |
|---|---|---|
| PHP | CLI 8.2.12; syarat ^8.2 | Controller dan validasi; composer.json |
| Laravel | 12.69.2 | Route, session, MVC; composer.json, routes/web.php |
| MariaDB | client 10.4.32 | Penyimpanan lokal; config/database.php |
| Blade, HTML, CSS, JavaScript | Blade ikut Laravel; bahasa tanpa versi tetap | View di resources/views, public/css dan public/js |
| Model Viewer | 4.0.0 | Model 3D via CDN; resources/views/belajar.blade.php |
| Three.js | r180 | WebGL BUKAH; public/js/respiratory-run/vendor/three.core.js |
| Google Fonts Nunito | versi tidak ditentukan | Font via CDN; resources/views/auth/layout.blade.php |
| ZipArchive | ekstensi PHP | Membuat XLSX tanpa pustaka Excel; app/Support/AssessmentSpreadsheet.php |
| Composer | 2.9.7 | Dependensi PHP; composer.lock |
| Node.js | 26.13.0 | Tool aset; package.json |
| Vite / Tailwind / Axios | ^7.0.7 / ^4.0.0 / ^1.11.0 | Dependensi yang dideklarasikan; package.json; versi instalasi tidak dipastikan karena package-lock.json tidak ada |
| PHPUnit | ^11.5.50 | Pengujian; phpunit.xml |
| Git | versi belum diperiksa | Riwayat dan status; .gitignore |

Model Viewer dan font memerlukan jaringan CDN; Three.js lokal. Ikon SVG inline/aset ditemukan; library ikon khusus, chart, payment gateway, API peta, Figma sebagai alat aktual dan layanan email belum terverifikasi. VS Code terlihat dari konteks IDE, bukan bukti seluruh tim memakainya.
