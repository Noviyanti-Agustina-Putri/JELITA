<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BelajarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\FinalAssessmentController;
use App\Http\Controllers\PuzzleParuController;
use App\Http\Controllers\BreathLadderController;
use App\Http\Controllers\TebakOrganController;
use App\Http\Controllers\StudentGameProgressController;

Route::get('/', [AuthController::class, 'choose'])->name('landing.login');
Route::middleware('auth.or.student')->group(function () {
Route::get('/beranda', function () {
    return view('welcome');
})->name('home');
});

Route::get('/masuk', [AuthController::class, 'choose'])->name('auth.pilih');
Route::get('/masuk/guru', [AuthController::class, 'showGuruLogin'])->name('auth.guru');
Route::post('/masuk/guru', [AuthController::class, 'loginGuru'])->middleware('throttle:5,1')->name('auth.guru.login');
Route::get('/masuk/siswa', [AuthController::class, 'showSiswaLogin'])->name('auth.siswa');
Route::post('/masuk/siswa', [AuthController::class, 'loginSiswa'])->middleware('throttle:5,1')->name('auth.siswa.login');
Route::get('/daftar/siswa', [AuthController::class, 'showSiswaRegister'])->name('auth.siswa.daftar');
Route::post('/daftar/siswa', [AuthController::class, 'registerSiswa'])->middleware('throttle:5,1')->name('auth.siswa.register');
Route::get('/akun/tujuan', [AuthController::class, 'redirect'])->name('auth.redirect');
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth.or.student')->name('auth.logout');

Route::middleware('auth.or.student')->group(function () {
Route::get('/akun/pengaturan', [AccountController::class, 'edit'])->name('account.settings');
Route::put('/akun/pengaturan/guru', [AccountController::class, 'updateGuru'])->middleware('role:guru')->name('account.guru.update');
Route::put('/akun/pengaturan/siswa', [AccountController::class, 'updateSiswa'])->middleware('role:siswa')->name('account.siswa.update');

Route::get('/mini-game', fn () => view('mini-game-hub', ['gamesUnlocked' => \App\Support\LearningProgress::allComplete((int) session('auth_siswa_id'))]))->middleware('role:siswa')->name('mini-game');
Route::middleware(['role:siswa', \App\Http\Middleware\EnsureLearningComplete::class])->group(function () {
Route::get('/mini-game/petualangan-kelotok', fn (\Illuminate\Http\Request $request) => app(StudentGameProgressController::class)->show($request, 'kelotok'))->middleware('role:siswa')->name('mini-game.kelotok');
Route::get('/mini-game/respiratory-run', fn (\Illuminate\Http\Request $request) => app(StudentGameProgressController::class)->show($request, 'respiratory-run'))->middleware('role:siswa')->name('mini-game.respiratory-run');
Route::post('/mini-game/progres/{game}', [StudentGameProgressController::class, 'save'])->middleware(['role:siswa', 'throttle:120,1'])->name('mini-game.progress.save');
Route::view('/mini-game/memory-flip-card', 'memory-flip-card')->middleware('role:siswa')->name('mini-game.memory-flip-card');
Route::get('/mini-game/puzzle-paru-paru', [PuzzleParuController::class, 'show'])->middleware('role:siswa')->name('mini-game.puzzle-paru');
Route::post('/mini-game/puzzle-paru-paru/progress', [PuzzleParuController::class, 'completeLevel'])->middleware(['role:siswa', 'throttle:60,1'])->name('mini-game.puzzle-paru.progress');
Route::redirect('/mini-game/breath-hunter', '/mini-game/puzzle-paru-paru', 301)->name('mini-game.breath-hunter');
Route::middleware('role:siswa')->prefix('/mini-game/breath-ladder')->name('mini-game.breath-ladder.')->group(function () {
    Route::get('/', [BreathLadderController::class, 'show'])->name('show');
    Route::post('/start', [BreathLadderController::class, 'start'])->middleware('throttle:10,1')->name('start');
    Route::post('/action', [BreathLadderController::class, 'action'])->middleware('throttle:120,1')->name('action');
    Route::get('/state/{gameId}', [BreathLadderController::class, 'state'])->name('state');
    Route::get('/history', [BreathLadderController::class, 'history'])->name('history');
});

Route::middleware('role:siswa')->prefix('/mini-game/tebak-organ')->name('mini-game.tebak-organ.')->group(function () {
    Route::get('/', [TebakOrganController::class, 'show'])->name('show');
    Route::get('/state', [TebakOrganController::class, 'state'])->name('state');
    Route::post('/start', [TebakOrganController::class, 'start'])->name('start');
    Route::post('/action', [TebakOrganController::class, 'action'])->name('action');
});
});
Route::get('/materi', function () {
    $id = (int) session('auth_siswa_id');
    return view('materi', ['sectionUnlocked' => collect(['a', 'b', 'c'])->mapWithKeys(fn ($key) => [$key => \App\Support\LearningProgress::sectionUnlocked($id, $key)])->all(), 'evaluationUnlocked' => \App\Support\LearningProgress::allComplete($id)]);
})->middleware('role:siswa')->name('materi.index');

Route::middleware('role:guru')->group(function () {
Route::get('/dashboard/guru', [SiswaController::class, 'dashboardGuru'])->name('dashboard.guru');
Route::get('/dashboard/guru/evaluasi/export', [SiswaController::class, 'exportAssessment'])->name('dashboard.guru.evaluasi.export');
Route::get('/dashboard/guru/siswa/export', [SiswaController::class, 'exportStudents'])->name('dashboard.guru.siswa.export');

Route::get('/dashboard/guru/{bagian}', [SiswaController::class, 'index'])->name('dashboard.guru.bagian');
Route::get('/dashboard/guru/kelas/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/dashboard/guru/kelas/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/dashboard/guru/kelas/siswa/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/dashboard/guru/kelas/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/dashboard/guru/kelas/siswa/{siswa}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
});

Route::get('/dashboard/siswa', [SiswaController::class, 'dashboardSiswa'])->middleware('role:siswa')->name('dashboard.siswa');
Route::middleware('role:siswa')->group(function () {
    Route::get('/evaluasi-akhir', [FinalAssessmentController::class, 'show'])->name('evaluasi-akhir');
    Route::post('/evaluasi-akhir', [FinalAssessmentController::class, 'submit'])->middleware('throttle:10,1')->name('evaluasi-akhir.submit');
});

Route::get('/belajar/{bagian?}/{aktivitas?}', [BelajarController::class, 'show'])
    ->where(['bagian' => 'a|b|c', 'aktivitas' => 'materi|eksplorasi|rangkuman|kuis|evaluasi'])->middleware('role:siswa')->name('belajar');
Route::get('/belajar/{legacySubtopik}', [BelajarController::class, 'show'])
    ->where('legacySubtopik', '[1-5]')->middleware('role:siswa')->name('belajar.legacy');
Route::get('/belajar/{legacySubtopik}/{aktivitas}', [BelajarController::class, 'show'])
    ->where(['legacySubtopik' => '[1-5]', 'aktivitas' => 'materi|eksplorasi|rangkuman|kuis|evaluasi'])->middleware('role:siswa')->name('belajar.legacy.activity');
Route::post('/belajar/xp', [BelajarController::class, 'awardXp'])->middleware('role:siswa')->name('belajar.xp');
Route::post('/belajar/mulai-ulang', [BelajarController::class, 'restartLearning'])->middleware(['role:siswa', 'throttle:5,1'])->name('belajar.restart');
Route::post('/belajar/kuis', [BelajarController::class, 'submitQuiz'])->middleware('role:siswa')->name('belajar.kuis.legacy');
Route::post('/belajar/kuis/submit', [BelajarController::class, 'submitSectionQuiz'])->middleware('role:siswa')->name('belajar.kuis');
});
