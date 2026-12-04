# Menjalankan aplikasi

Periksa PHP ≥8.2, Composer, ekstensi PDO untuk database, ZIP untuk XLSX, Node/npm, database dan browser dengan WebGL. Jalankan pada salinan yang dikonfigurasi. Jangan membagikan .env. npm.cmd dipakai jika PowerShell memblokir npm.ps1.

~~~powershell
composer install
npm.cmd install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
    php artisan key:generate
}
php artisan migrate:status
php artisan migrate
php artisan db:seed
php artisan jelita:create-guru
npm.cmd run dev
~~~

Di terminal lain: php artisan serve, buka alamat yang ditampilkan. **Sebelum Copy-Item/key:generate**, pastikan instalasi baru dan jangan menimpa .env atau mengubah APP_KEY aplikasi yang sudah memiliki data. migrate dan db:seed mengubah database; periksa koneksi dan backup sebelum menjalankan. Seeder membuat kelas/soal dan dapat memperbarui opsi soal. Jangan gunakan migrate:fresh pada database berisi data. .env.example berbeda dari konfigurasi aktual, dan 127.0.0.1 pada komputer berbeda biasanya berarti database berbeda. composer setup mencakup migrate --force: jangan jalankan sembarangan.
**Bukti:** composer.json; .env.example; database/seeders; app/Console/Commands/CreateGuru.php.
