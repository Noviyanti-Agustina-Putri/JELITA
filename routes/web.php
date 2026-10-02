<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/materi', function () {
    return view('materi');
})->name('materi.index');

Route::get('/materi', function () {
    return view('materi');
})->name('materi.index');

Route::get('/dashboard/guru', function () {
    return view('dashboard-guru');
})->name('dashboard.guru');

Route::get('/dashboard/guru/{bagian}', function (string $bagian) {
    $sections = [
        'kelas' => ['title' => 'Kelas Saya', 'description' => 'Ringkasan kelas dan perkembangan belajar siswa.'],
        'materi' => ['title' => 'Materi', 'description' => 'Pilih media pembelajaran untuk digunakan di kelas.'],
        'kuis' => ['title' => 'Kuis & Evaluasi', 'description' => 'Pantau kuis dan evaluasi belajar siswa.'],
        'aktivitas' => ['title' => 'Aktivitas Siswa', 'description' => 'Aktivitas dan hasil belajar terbaru.'],
        'perhatian' => ['title' => 'Perlu Perhatian', 'description' => 'Hal yang dapat ditindaklanjuti oleh guru.'],
        'pengaturan' => ['title' => 'Pengaturan', 'description' => 'Preferensi ruang guru JELITA.'],
    ];

    abort_unless(isset($sections[$bagian]), 404);

    return view('dashboard-guru-bagian', ['bagian' => $bagian, 'section' => $sections[$bagian]]);
})->name('dashboard.guru.bagian');

Route::get('/dashboard/siswa', function () {
    return view('dashboard-siswa');
})->name('dashboard.siswa');

Route::get('/belajar/{subtopik?}/{aktivitas?}', function ($subtopik = '1', $aktivitas = 'materi') {
    $allowedActivities = ['materi', 'eksplorasi', 'rangkuman', 'kuis', 'evaluasi'];

    return view('belajar', [
        'subtopik' => 1,
        'aktivitas' => !in_array($aktivitas, $allowedActivities, true) ? 'materi' : ($aktivitas === 'evaluasi' ? 'kuis' : $aktivitas),
    ]);
})->where(['subtopik' => '[1-5]', 'aktivitas' => 'materi|eksplorasi|rangkuman|kuis|evaluasi'])->name('belajar');
