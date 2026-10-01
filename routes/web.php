<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard/guru', function () {
    return view('dashboard-guru');
})->name('dashboard.guru');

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
