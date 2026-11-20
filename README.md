<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Autentikasi JeLiTa

- **Setiap kali mengambil perubahan dari Git**, jalankan `php artisan migrate` sebelum membuka aplikasi. Migrasi evaluasi akhir (`evaluasi_akhir_attempts`) ada di folder `database/migrations` dan akan membuat tabel yang dibutuhkan dashboard siswa, dashboard guru, dan halaman evaluasi. Untuk deployment gunakan `php artisan migrate --force`.
- Perintah pembaruan lokal: `git pull`, `composer install`, `php artisan migrate`, lalu `php artisan optimize:clear`. Jika aset frontend diubah, jalankan juga `npm install` dan `npm run build` (atau `npm run dev` saat mengembangkan).
- Setiap laptop memakai database sendiri. Migrasi menyamakan struktur tabel, tetapi tidak menyalin isi database atau akun siswa; atur `.env` ke database yang benar dan jalankan seeder hanya bila memang ingin membuat data demo.
- Untuk membuat atau memulihkan akun uji di database lokal setelah pull, jalankan `php artisan db:seed` (atau `php artisan migrate --seed` pada instalasi baru). Seeder akan menetapkan ulang sandi akun demo ke sandi di bawah. Akun uji hanya dibuat pada `APP_ENV=local` atau `testing`; jangan gunakan kredensial demo untuk produksi.
- Akun Guru demo lokal: `guru@gmail.com` / `guru123`.
- Akun Siswa demo lokal: NISN `0000000000` / `SiswaCoba123!`.
- Akun Siswa diaktifkan dari data roster yang lebih dulu dibuat Guru. Siswa mengisi nama, NISN, kelas, dan kode aktivasi per siswa yang diberikan Guru, lalu menetapkan kata sandi. NISN unik di seluruh instalasi JeLiTa.
- Buat akun Guru dari terminal server: `php artisan jelita:create-guru --name="Nama Guru" guru@example.sch.id`. Perintah meminta kata sandi secara tersembunyi. Jangan masukkan kata sandi ke perintah terminal atau commit file rahasia.
- Akun Guru tidak dapat didaftarkan dari halaman publik. Sediakan akses melalui pengelola JeLiTa.
- Dashboard Guru dan Siswa dilindungi berdasarkan role. Materi dan mini game tetap bisa dibuka tanpa masuk.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
