<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BelajarController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/materi', function () {
    return view('materi');
})->name('materi.index');

Route::get('/dashboard/guru', function () {
    return view('dashboard-guru');
})->name('dashboard.guru');

Route::get('/dashboard/guru/{bagian}', [SiswaController::class, 'index'])->name('dashboard.guru.bagian');
Route::get('/dashboard/guru/kelas/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/dashboard/guru/kelas/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/dashboard/guru/kelas/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/dashboard/guru/kelas/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/dashboard/guru/kelas/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::get('/dashboard/siswa', [SiswaController::class, 'dashboardSiswa'])->name('dashboard.siswa');

Route::get('/belajar/{subtopik?}/{aktivitas?}', [BelajarController::class, 'show'])
    ->where(['subtopik' => '[1-5]', 'aktivitas' => 'materi|eksplorasi|rangkuman|kuis|evaluasi'])->name('belajar');
Route::post('/belajar/xp', [BelajarController::class, 'awardXp'])->name('belajar.xp');
Route::post('/belajar/kuis', [BelajarController::class, 'submitQuiz'])->name('belajar.kuis');
