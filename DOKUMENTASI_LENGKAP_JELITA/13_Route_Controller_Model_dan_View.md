# Pemetaan route dan alur permintaan

| Fitur | Route | Controller / view | Tabel |
|---|---|---|---|
| Login siswa | POST /masuk/siswa | AuthController::loginSiswa | siswa, kelas |
| Login guru | POST /masuk/guru | AuthController::loginGuru | users |
| Materi | GET /belajar/{bagian?}/{aktivitas?} | BelajarController::show → belajar.blade.php | siswa, xp_aktivitas |
| XP | POST /belajar/xp | BelajarController::awardXp | xp_aktivitas, xp_siswa |
| Kuis | POST /belajar/kuis/submit | BelajarController::submitSectionQuiz | kuis, pertanyaan_kuis, opsi_kuis, percobaan_kuis, jawaban_kuis |
| Evaluasi | GET/POST /evaluasi-akhir | FinalAssessmentController → evaluasi-akhir.blade.php | evaluasi_akhir_attempts |
| Guru | GET /dashboard/guru | SiswaController::dashboardGuru | siswa, kelas, XP dan hasil |
| Data siswa | GET /dashboard/guru/siswa; POST /dashboard/guru/kelas/siswa | SiswaController | siswa, kelas |
| Excel | GET /dashboard/guru/evaluasi/export dan /dashboard/guru/siswa/export | SiswaController + AssessmentSpreadsheet | kelas, siswa, hasil |
| Game | /mini-game/... | Controller masing-masing; lihat 08 | tabel game masing-masing |

Browser mengirim request; Laravel menerapkan middleware, controller memvalidasi dan mengakses DB, kemudian membalas HTML/JSON. JavaScript memperbarui tampilan dari jawaban server. Sumber lengkap routes/web.php.

## Daftar rute aktual

Hasil `php artisan route:list --json` pada lingkungan lokal; middleware ditampilkan sesuai output Laravel.

| Metode | URI | Nama | Aksi | Middleware |
|---|---|---|---|---|
| GET\|HEAD | / | landing.login | App\Http\Controllers\AuthController@choose | web |
| GET\|HEAD | akun/pengaturan | account.settings | App\Http\Controllers\AccountController@edit | web, auth.or.student |
| PUT | akun/pengaturan/guru | account.guru.update | App\Http\Controllers\AccountController@updateGuru | web, auth.or.student, role:guru |
| PUT | akun/pengaturan/siswa | account.siswa.update | App\Http\Controllers\AccountController@updateSiswa | web, auth.or.student, role:siswa |
| GET\|HEAD | akun/tujuan | auth.redirect | App\Http\Controllers\AuthController@redirect | web |
| POST | belajar/kuis | belajar.kuis.legacy | App\Http\Controllers\BelajarController@submitQuiz | web, auth.or.student, role:siswa |
| POST | belajar/kuis/submit | belajar.kuis | App\Http\Controllers\BelajarController@submitSectionQuiz | web, auth.or.student, role:siswa |
| POST | belajar/mulai-ulang | belajar.restart | App\Http\Controllers\BelajarController@restartLearning | web, auth.or.student, role:siswa, throttle:5,1 |
| POST | belajar/xp | belajar.xp | App\Http\Controllers\BelajarController@awardXp | web, auth.or.student, role:siswa |
| GET\|HEAD | belajar/{bagian?}/{aktivitas?} | belajar | App\Http\Controllers\BelajarController@show | web, auth.or.student, role:siswa |
| GET\|HEAD | belajar/{legacySubtopik} | belajar.legacy | App\Http\Controllers\BelajarController@show | web, auth.or.student, role:siswa |
| GET\|HEAD | belajar/{legacySubtopik}/{aktivitas} | belajar.legacy.activity | App\Http\Controllers\BelajarController@show | web, auth.or.student, role:siswa |
| GET\|HEAD | beranda | home | Closure | web, auth.or.student |
| GET\|HEAD | daftar/siswa | auth.siswa.daftar | App\Http\Controllers\AuthController@showSiswaRegister | web |
| POST | daftar/siswa | auth.siswa.register | App\Http\Controllers\AuthController@registerSiswa | web, throttle:5,1 |
| GET\|HEAD | dashboard/guru | dashboard.guru | App\Http\Controllers\SiswaController@dashboardGuru | web, auth.or.student, role:guru |
| GET\|HEAD | dashboard/guru/evaluasi/export | dashboard.guru.evaluasi.export | App\Http\Controllers\SiswaController@exportAssessment | web, auth.or.student, role:guru |
| POST | dashboard/guru/kelas/siswa | siswa.store | App\Http\Controllers\SiswaController@store | web, auth.or.student, role:guru |
| GET\|HEAD | dashboard/guru/kelas/siswa/tambah | siswa.create | App\Http\Controllers\SiswaController@create | web, auth.or.student, role:guru |
| PUT | dashboard/guru/kelas/siswa/{siswa} | siswa.update | App\Http\Controllers\SiswaController@update | web, auth.or.student, role:guru |
| DELETE | dashboard/guru/kelas/siswa/{siswa} | siswa.destroy | App\Http\Controllers\SiswaController@destroy | web, auth.or.student, role:guru |
| GET\|HEAD | dashboard/guru/kelas/siswa/{siswa}/edit | siswa.edit | App\Http\Controllers\SiswaController@edit | web, auth.or.student, role:guru |
| GET\|HEAD | dashboard/guru/siswa/export | dashboard.guru.siswa.export | App\Http\Controllers\SiswaController@exportStudents | web, auth.or.student, role:guru |
| GET\|HEAD | dashboard/guru/{bagian} | dashboard.guru.bagian | App\Http\Controllers\SiswaController@index | web, auth.or.student, role:guru |
| GET\|HEAD | dashboard/siswa | dashboard.siswa | App\Http\Controllers\SiswaController@dashboardSiswa | web, auth.or.student, role:siswa |
| GET\|HEAD | evaluasi-akhir | evaluasi-akhir | App\Http\Controllers\FinalAssessmentController@show | web, auth.or.student, role:siswa |
| POST | evaluasi-akhir | evaluasi-akhir.submit | App\Http\Controllers\FinalAssessmentController@submit | web, auth.or.student, role:siswa, throttle:10,1 |
| POST | keluar | auth.logout | App\Http\Controllers\AuthController@logout | web, auth.or.student |
| GET\|HEAD | masuk | auth.pilih | App\Http\Controllers\AuthController@choose | web |
| GET\|HEAD | masuk/guru | auth.guru | App\Http\Controllers\AuthController@showGuruLogin | web |
| POST | masuk/guru | auth.guru.login | App\Http\Controllers\AuthController@loginGuru | web, throttle:5,1 |
| GET\|HEAD | masuk/siswa | auth.siswa | App\Http\Controllers\AuthController@showSiswaLogin | web |
| POST | masuk/siswa | auth.siswa.login | App\Http\Controllers\AuthController@loginSiswa | web, throttle:5,1 |
| GET\|HEAD | materi | materi.index | Closure | web, auth.or.student, role:siswa |
| GET\|HEAD | mini-game | mini-game | Illuminate\Routing\ViewController | web, auth.or.student, role:siswa |
| GET\|HEAD | mini-game/breath-hunter | mini-game.breath-hunter | App\Http\Controllers\BreathHunterController@show | web, auth.or.student, role:siswa |
| POST | mini-game/breath-hunter/progress | mini-game.breath-hunter.progress | App\Http\Controllers\BreathHunterController@submitEvidence | web, auth.or.student, role:siswa, throttle:60,1 |
| GET\|HEAD | mini-game/breath-ladder | mini-game.breath-ladder.show | App\Http\Controllers\BreathLadderController@show | web, auth.or.student, role:siswa |
| POST | mini-game/breath-ladder/action | mini-game.breath-ladder.action | App\Http\Controllers\BreathLadderController@action | web, auth.or.student, role:siswa, throttle:120,1 |
| GET\|HEAD | mini-game/breath-ladder/history | mini-game.breath-ladder.history | App\Http\Controllers\BreathLadderController@history | web, auth.or.student, role:siswa |
| POST | mini-game/breath-ladder/start | mini-game.breath-ladder.start | App\Http\Controllers\BreathLadderController@start | web, auth.or.student, role:siswa, throttle:10,1 |
| GET\|HEAD | mini-game/breath-ladder/state/{gameId} | mini-game.breath-ladder.state | App\Http\Controllers\BreathLadderController@state | web, auth.or.student, role:siswa |
| GET\|HEAD | mini-game/memory-flip-card | mini-game.memory-flip-card | Illuminate\Routing\ViewController | web, auth.or.student, role:siswa |
| GET\|HEAD | mini-game/petualangan-kelotok | mini-game.kelotok | Closure | web, auth.or.student, role:siswa |
| POST | mini-game/progres/{game} | mini-game.progress.save | App\Http\Controllers\StudentGameProgressController@save | web, auth.or.student, role:siswa, throttle:120,1 |
| GET\|HEAD | mini-game/respiratory-run | mini-game.respiratory-run | Closure | web, auth.or.student, role:siswa |
| GET\|HEAD | mini-game/tebak-organ | mini-game.tebak-organ.show | App\Http\Controllers\TebakOrganController@show | web, auth.or.student, role:siswa |
| POST | mini-game/tebak-organ/action | mini-game.tebak-organ.action | App\Http\Controllers\TebakOrganController@action | web, auth.or.student, role:siswa |
| POST | mini-game/tebak-organ/start | mini-game.tebak-organ.start | App\Http\Controllers\TebakOrganController@start | web, auth.or.student, role:siswa |
| GET\|HEAD | mini-game/tebak-organ/state | mini-game.tebak-organ.state | App\Http\Controllers\TebakOrganController@state | web, auth.or.student, role:siswa |
| GET\|HEAD | storage/{path} | storage.local | Closure |  |
| PUT | storage/{path} | storage.local.upload | Closure |  |
| GET\|HEAD | up | - | Closure |  |
