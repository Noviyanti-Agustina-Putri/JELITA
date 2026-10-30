<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BelajarController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('/mini-game', 'mini-game-hub')->name('mini-game');
Route::view('/mini-game/paru-paruku', 'mini-game-v2')->name('mini-game.paru-paruku');
Route::view('/mini-game/petualangan-kelotok', 'petualangan-kelotok')->name('mini-game.kelotok');

Route::get('/materi', function () {
    return view('materi');
})->name('materi.index');

Route::get('/dashboard/guru', [SiswaController::class, 'dashboardGuru'])->name('dashboard.guru');

Route::get('/dashboard/guru/{bagian}', [SiswaController::class, 'index'])->name('dashboard.guru.bagian');
Route::get('/dashboard/guru/kelas/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/dashboard/guru/kelas/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/dashboard/guru/kelas/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/dashboard/guru/kelas/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/dashboard/guru/kelas/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::get('/dashboard/siswa', [SiswaController::class, 'dashboardSiswa'])->name('dashboard.siswa');

Route::get('/belajar/{bagian?}/{aktivitas?}', [BelajarController::class, 'show'])
    ->where(['bagian' => 'a|b|c', 'aktivitas' => 'materi|eksplorasi|rangkuman|kuis|evaluasi'])->name('belajar');
Route::get('/belajar/{legacySubtopik}', [BelajarController::class, 'show'])
    ->where('legacySubtopik', '[1-5]')->name('belajar.legacy');
Route::get('/belajar/{legacySubtopik}/{aktivitas}', [BelajarController::class, 'show'])
    ->where(['legacySubtopik' => '[1-5]', 'aktivitas' => 'materi|eksplorasi|rangkuman|kuis|evaluasi'])->name('belajar.legacy.activity');
Route::post('/belajar/xp', [BelajarController::class, 'awardXp'])->name('belajar.xp');
Route::post('/belajar/kuis', [BelajarController::class, 'submitQuiz'])->name('belajar.kuis.legacy');
Route::post('/belajar/kuis/submit', [BelajarController::class, 'submitSectionQuiz'])->name('belajar.kuis');
