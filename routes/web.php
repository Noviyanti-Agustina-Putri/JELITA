<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/belajar/{subtopik?}/{aktivitas?}', function ($subtopik = '1', $aktivitas = 'materi') {
    $allowedActivities = ['materi', 'eksplorasi', 'mini-game', 'evaluasi'];

    return view('belajar', [
        'subtopik' => 1,
        'aktivitas' => in_array($aktivitas, $allowedActivities, true) ? $aktivitas : 'materi',
    ]);
})->where(['subtopik' => '[1-5]', 'aktivitas' => 'materi|eksplorasi|mini-game|evaluasi'])->name('belajar');
