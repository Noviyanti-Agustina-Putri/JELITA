<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Support\LearningSections;
use App\Support\LearningProgress;
use App\Support\AssessmentSpreadsheet;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function dashboardGuru(Request $request): View
    {
        $kelasList = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
        $selectedKelas = $kelasList->firstWhere('kelas_id', (int) $request->query('kelas_id'))
            ?? $kelasList->first();
        $siswaList = collect();

        if ($selectedKelas) {
            $siswaList = Siswa::query()
                ->leftJoin('xp_siswa', 'xp_siswa.siswa_id', '=', 'siswa.siswa_id')
                ->leftJoin('breath_hunter_progress as breath_hunter', 'breath_hunter.siswa_id', '=', 'siswa.siswa_id')
                ->where('siswa.kelas_id', $selectedKelas->kelas_id)
                ->orderBy('siswa.nama')
                ->get(['siswa.siswa_id', 'siswa.nama', 'xp_siswa.total_xp', 'breath_hunter.current_level as breath_hunter_level', 'breath_hunter.evidence as breath_hunter_evidence', 'breath_hunter.completed_levels as breath_hunter_completed', 'breath_hunter.score as breath_hunter_score'])
                ->map(function ($siswa): object {
                    $siswa->progress = LearningProgress::overallProgress((int) $siswa->siswa_id);
                    $evidence = json_decode($siswa->breath_hunter_evidence ?: '[[],[],[]]', true) ?: [[], [], []];
                    $siswa->breathHunterEvidenceCount = array_sum(array_map('count', $evidence));
                    $siswa->breathHunterCompletedLevels = count(json_decode($siswa->breath_hunter_completed ?: '[]', true) ?: []);
                    $siswa->aktivitasTerakhir = DB::table('xp_aktivitas')
                        ->where('siswa_id', $siswa->siswa_id)
                        ->latest('updated_at')->value('updated_at');
                    $attempts = DB::table('percobaan_kuis')
                        ->where('siswa_id', $siswa->siswa_id)
                        ->orderByDesc('selesai_pada')
                        ->get(['nilai']);
                    $siswa->jumlahPercobaanKuis = $attempts->count();
                    $siswa->nilaiKuisTerakhir = $attempts->first()?->nilai;
                    $siswa->gameProgress = DB::table('student_game_progress')->where('siswa_id', $siswa->siswa_id)->get()->keyBy('game')->map(fn ($row) => json_decode($row->state, true) ?: []);
                    return $siswa;
                });
        }

        $assessmentRows = $this->assessmentRows($selectedKelas?->kelas_id);
        $completedAssessments = $assessmentRows->filter(fn ($row) => $row->attempt_number !== null);
        $assessmentSummary = [
            'completed' => $completedAssessments->count(),
            'passed' => $completedAssessments->filter(fn ($row) => (bool) $row->passed)->count(),
            'not_passed' => $completedAssessments->filter(fn ($row) => !(bool) $row->passed)->count(),
            'average' => $completedAssessments->isEmpty() ? null : round($completedAssessments->avg('final_score'), 1),
        ];

        return view('dashboard-guru', [
            'kelasList' => $kelasList,
            'selectedKelas' => $selectedKelas,
            'siswaList' => $siswaList,
            'totalSiswa' => $siswaList->count(),
            'rataRataProgres' => $siswaList->isEmpty() ? 0 : (int) round($siswaList->avg('progress')),
            'assessmentRows' => $assessmentRows,
            'assessmentSummary' => $assessmentSummary,
        ]);
    }

    public function exportAssessment(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $selectedKelas = $kelasList->firstWhere('kelas_id', (int) $request->query('kelas_id')) ?? $kelasList->first();
        $rows = $this->assessmentRows($selectedKelas?->kelas_id);
        $completed = $rows->filter(fn ($row) => $row->attempt_number !== null);
        $summary = [
            'class' => $selectedKelas?->nama_kelas ?? 'Semua kelas',
            'exported_at' => now()->format('d/m/Y H:i'),
            'total' => $rows->count(),
            'not_started' => $rows->count() - $completed->count(),
            'completed' => $completed->count(),
            'passed' => $completed->filter(fn ($row) => (bool) $row->passed)->count(),
            'not_passed' => $completed->filter(fn ($row) => !(bool) $row->passed)->count(),
            'average' => $completed->isEmpty() ? '' : round($completed->avg('final_score'), 1),
        ];
        $records = [['No.', 'NISN', 'Nama Siswa', 'Kelas', 'Percobaan Terakhir', 'Poin', 'Nilai', 'Status KKM', 'Tanggal Pengumpulan']];
        foreach ($rows as $index => $row) {
            $records[] = [
                $index + 1,
                (string) $row->nisn,
                $row->nama_siswa,
                $row->nama_kelas ?? 'Tanpa kelas',
                $row->attempt_number === null ? '—' : (int) $row->attempt_number,
                $row->total_points === null ? '—' : (int) $row->total_points,
                $row->final_score === null ? '—' : (int) $row->final_score,
                $row->attempt_number === null ? 'Belum mengerjakan' : ((bool) $row->passed ? 'Mencapai KKM' : 'Belum mencapai KKM'),
                $row->submitted_at ? \Illuminate\Support\Carbon::parse($row->submitted_at)->format('d/m/Y H:i') : '—',
            ];
        }
        $assessmentHistory = [['No.', 'NISN', 'Nama Siswa', 'Kelas', 'Percobaan', 'Jawaban Benar', 'Nilai', 'Status', 'Tanggal Pengumpulan']];
        $quizHistory = [['No.', 'NISN', 'Nama Siswa', 'Kelas', 'Kuis', 'Percobaan', 'Nilai', 'Status', 'Tanggal Pengumpulan']];
        if ($selectedKelas) {
            $assessments = DB::table('evaluasi_akhir_attempts as e')->join('siswa as s', 's.siswa_id', '=', 'e.siswa_id')->join('kelas as k', 'k.kelas_id', '=', 's.kelas_id')
                ->where('s.kelas_id', $selectedKelas->kelas_id)->orderBy('s.nama')->orderBy('e.attempt_number')->get(['s.nisn', 's.nama', 'k.nama_kelas', 'e.attempt_number', 'e.total_points', 'e.final_score', 'e.passed', 'e.submitted_at']);
            foreach ($assessments as $index => $attempt) {
                $assessmentHistory[] = [$index + 1, (string) $attempt->nisn, $attempt->nama, $attempt->nama_kelas, (int) $attempt->attempt_number, (int) $attempt->total_points, (int) $attempt->final_score, $attempt->passed ? 'Tuntas' : 'Belum tuntas', $attempt->submitted_at ? \Illuminate\Support\Carbon::parse($attempt->submitted_at)->format('d/m/Y H:i') : '—'];
            }
            $quizzes = DB::table('percobaan_kuis as p')->join('siswa as s', 's.siswa_id', '=', 'p.siswa_id')->join('kelas as k', 'k.kelas_id', '=', 's.kelas_id')->join('kuis as q', 'q.kuis_id', '=', 'p.kuis_id')
                ->where('s.kelas_id', $selectedKelas->kelas_id)->orderBy('s.nama')->orderBy('p.selesai_pada')->orderBy('p.percobaan_id')->get(['s.siswa_id', 's.nisn', 's.nama', 'k.nama_kelas', 'q.kuis_id', 'q.judul', 'q.nilai_passing', 'p.nilai', 'p.selesai_pada']);
            $attemptCounts = [];
            foreach ($quizzes as $index => $attempt) {
                $key = $attempt->siswa_id.':'.$attempt->kuis_id;
                $attemptCounts[$key] = ($attemptCounts[$key] ?? 0) + 1;
                $quizHistory[] = [$index + 1, (string) $attempt->nisn, $attempt->nama, $attempt->nama_kelas, $attempt->judul, $attemptCounts[$key], (int) $attempt->nilai, $attempt->nilai >= $attempt->nilai_passing ? 'Tuntas' : 'Belum tuntas', $attempt->selesai_pada ? \Illuminate\Support\Carbon::parse($attempt->selesai_pada)->format('d/m/Y H:i') : '—'];
            }
        }
        $bytes = AssessmentSpreadsheet::make($summary, $records, $assessmentHistory, $quizHistory);
        $classPart = $selectedKelas ? '-'.\Illuminate\Support\Str::slug($selectedKelas->nama_kelas) : '';
        return response()->streamDownload(static function () use ($bytes): void { echo $bytes; }, 'rekap-nilai-evaluasi'.$classPart.'-'.now()->format('Ymd-His').'.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function exportStudents(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $students = Siswa::with('kelas')->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('nama', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%")))->orderBy('nama')->get();
        $records = [['No.', 'NISN', 'Nama Siswa', 'Kelas', 'Kode Kelas']];
        foreach ($students as $index => $student) {
            $records[] = [$index + 1, (string) $student->nisn, $student->nama, $student->kelas?->nama_kelas ?? '—', $student->kelas?->kode_masuk ?? '—'];
        }
        $bytes = AssessmentSpreadsheet::makeStudentDirectory($records);
        return response()->streamDownload(static function () use ($bytes): void { echo $bytes; }, 'data-siswa-'.now()->format('Ymd-His').'.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    private function assessmentRows(?int $kelasId): \Illuminate\Support\Collection
    {
        if ($kelasId === null) return collect();
        $latestAttempt = DB::table('evaluasi_akhir_attempts as ea')
            ->whereRaw('ea.attempt_number = (select max(ea2.attempt_number) from evaluasi_akhir_attempts ea2 where ea2.siswa_id = ea.siswa_id and ea2.chapter = ea.chapter)')
            ->select('ea.siswa_id', 'ea.attempt_number', 'ea.total_points', 'ea.final_score', 'ea.passed', 'ea.submitted_at');

        return DB::table('siswa as s')
            ->leftJoin('kelas as k', 'k.kelas_id', '=', 's.kelas_id')
            ->leftJoinSub($latestAttempt, 'latest_assessment', fn ($join) => $join->on('latest_assessment.siswa_id', '=', 's.siswa_id'))
            ->where('s.kelas_id', $kelasId)
            ->orderBy('s.nama')
            ->get(['s.siswa_id', 's.nisn', 's.nama as nama_siswa', 'k.nama_kelas', 'latest_assessment.attempt_number', 'latest_assessment.total_points', 'latest_assessment.final_score', 'latest_assessment.passed', 'latest_assessment.submitted_at']);
    }

    public function dashboardSiswa(): View
    {
        $siswa = Siswa::with('kelas')->findOrFail(session('auth_siswa_id'));
        session(['active_siswa_id' => $siswa->siswa_id]);
        $selectedKelas = $siswa->kelas;
        $learningSections = LearningSections::all();
        $assessmentLatest = DB::table('evaluasi_akhir_attempts')->where('siswa_id', $siswa->siswa_id)->orderByDesc('attempt_number')->first();
        $assessmentReady = true;
        foreach (array_keys($learningSections) as $sectionKey) {
            if (count(array_intersect(['materi', 'eksplorasi', 'rangkuman', 'kuis'], LearningProgress::completedActivities($siswa->siswa_id, $sectionKey))) < 4) $assessmentReady = false;
        }
        return view('dashboard-siswa', [
            'siswa' => $siswa,
            'totalXp' => (int) (DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp') ?? 0),
            'selectedKelas' => $selectedKelas,
            'leaderboard' => $selectedKelas ? $this->leaderboardFor($selectedKelas->kelas_id) : collect(),
            'learningSections' => $learningSections,
            'assessmentLatest' => $assessmentLatest,
            'assessmentReady' => $assessmentReady,
        ]);
    }

    public function index(Request $request): View
    {
        $sections = [
            'kelas' => ['title' => 'Kelas Saya', 'description' => 'Kelola kelas dan data siswa.'],
            'siswa' => ['title' => 'Data Siswa', 'description' => 'Kelola data siswa dan kelasnya.'],
            'kuis' => ['title' => 'Kuis & Evaluasi', 'description' => 'Pantau kuis dan evaluasi belajar siswa.'],
            'aktivitas' => ['title' => 'Aktivitas Siswa', 'description' => 'Aktivitas dan hasil belajar terbaru.'],
            'perhatian' => ['title' => 'Perlu Perhatian', 'description' => 'Hal yang dapat ditindaklanjuti oleh guru.'],
            'pengaturan' => ['title' => 'Pengaturan', 'description' => 'Preferensi ruang guru JELITA.'],
        ];
        $bagian = $request->route('bagian');
        abort_unless(isset($sections[$bagian]), 404);

        $data = ['bagian' => $bagian, 'section' => $sections[$bagian]];
        if ($bagian === 'aktivitas') {
            $data['recentActivities'] = DB::table('percobaan_kuis as p')
                ->join('siswa as s', 's.siswa_id', '=', 'p.siswa_id')
                ->leftJoin('kelas as k', 'k.kelas_id', '=', 's.kelas_id')
                ->join('kuis as q', 'q.kuis_id', '=', 'p.kuis_id')
                ->select('s.nama', 'k.nama_kelas', 'q.judul', 'p.nilai', 'p.selesai_pada')
                ->orderByDesc('p.selesai_pada')->limit(20)->get();
        }
        if ($bagian === 'perhatian') {
            $data['studentCount'] = Siswa::count();
            $data['withoutAssessment'] = Siswa::whereNotExists(function ($query) {
                $query->selectRaw('1')->from('evaluasi_akhir_attempts')
                    ->whereColumn('evaluasi_akhir_attempts.siswa_id', 'siswa.siswa_id');
            })->count();
        }
        if ($bagian === 'pengaturan') {
            $data['kelasList'] = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
        }
        if ($bagian === 'kuis') {
            $data['quizAttempts'] = DB::table('percobaan_kuis')
                ->join('siswa', 'siswa.siswa_id', '=', 'percobaan_kuis.siswa_id')
                ->leftJoin('kelas', 'kelas.kelas_id', '=', 'siswa.kelas_id')
                ->join('kuis', 'kuis.kuis_id', '=', 'percobaan_kuis.kuis_id')
                ->orderByDesc('percobaan_kuis.selesai_pada')
                ->limit(10)
                ->get([
                    'siswa.nama as nama_siswa', 'kelas.nama_kelas', 'kuis.judul',
                    'percobaan_kuis.nilai', 'percobaan_kuis.selesai_pada',
                ]);
            $data['assessmentAttempts'] = DB::table('evaluasi_akhir_attempts')
                ->join('siswa', 'siswa.siswa_id', '=', 'evaluasi_akhir_attempts.siswa_id')
                ->leftJoin('kelas', 'kelas.kelas_id', '=', 'siswa.kelas_id')
                ->orderByDesc('evaluasi_akhir_attempts.submitted_at')
                ->get(['siswa.nama as nama_siswa', 'siswa.nisn', 'kelas.nama_kelas', 'evaluasi_akhir_attempts.attempt_number', 'evaluasi_akhir_attempts.total_points', 'evaluasi_akhir_attempts.final_score', 'evaluasi_akhir_attempts.passed', 'evaluasi_akhir_attempts.submitted_at']);
            $latestAttempt = DB::table('evaluasi_akhir_attempts as e')
                ->whereRaw('e.attempt_number = (select max(e2.attempt_number) from evaluasi_akhir_attempts e2 where e2.siswa_id = e.siswa_id and e2.chapter = e.chapter)')
                ->select('e.siswa_id', 'e.attempt_number', 'e.total_points', 'e.final_score', 'e.passed', 'e.submitted_at');
            $data['assessmentStudents'] = DB::table('siswa as s')
                ->leftJoin('kelas as k', 'k.kelas_id', '=', 's.kelas_id')
                ->leftJoinSub($latestAttempt, 'latest_assessment', fn ($join) => $join->on('latest_assessment.siswa_id', '=', 's.siswa_id'))
                ->orderBy('k.nama_kelas')->orderBy('s.nama')
                ->get(['s.siswa_id', 's.nama as nama_siswa', 's.nisn', 'k.nama_kelas', 'latest_assessment.attempt_number', 'latest_assessment.total_points', 'latest_assessment.final_score', 'latest_assessment.passed', 'latest_assessment.submitted_at']);
            $data['assessmentSummaries'] = $data['assessmentStudents']->groupBy(fn ($row) => $row->nama_kelas ?? 'Tanpa kelas')->map(fn ($rows, $class) => (object) [
                'kelas' => $class, 'siswa' => $rows->count(), 'lulus' => $rows->where('passed', 1)->count(),
                'belum_tuntas' => $rows->filter(fn ($row) => $row->passed !== null && !(bool) $row->passed)->count(),
                'belum_mulai' => $rows->whereNull('attempt_number')->count(),
                'rata_rata' => (int) round($rows->filter(fn ($row) => $row->final_score !== null)->avg('final_score') ?? 0),
            ]);
        }
        if (in_array($bagian, ['kelas', 'siswa'], true)) {
            $search = trim((string) $request->query('q', ''));
            $kelasList = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
            $requestedKelasId = $request->query('leaderboard_kelas');
            $selectedKelas = $kelasList->firstWhere('kelas_id', (int) $requestedKelasId)
                ?? $kelasList->first();
            $data += [
                'kelasList' => $kelasList,
                'siswaList' => Siswa::with('kelas')
                    ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                        ->where('nama', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%")))
                    ->orderBy('nama')->paginate(10)->withQueryString(),
                'search' => $search,
                'kelasOptions' => Kelas::orderBy('nama_kelas')->get(),
                'formSiswa' => $request->query('form') === 'tambah' ? new Siswa() : null,
                'selectedKelas' => $selectedKelas,
                'leaderboard' => $selectedKelas ? $this->leaderboardFor($selectedKelas->kelas_id) : collect(),
            ];
        }

        return view('dashboard-guru-bagian', $data);
    }

    public function create(): View
    {
        $kelasList = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
        $selectedKelas = $kelasList->first();
        return view('dashboard-guru-bagian', [
            'bagian' => 'siswa', 'section' => ['title' => 'Data Siswa', 'description' => 'Kelola data siswa dan kelasnya.'],
            'kelasList' => $kelasList,
            'siswaList' => Siswa::with('kelas')->orderBy('nama')->paginate(10),
            'search' => '', 'kelasOptions' => Kelas::orderBy('nama_kelas')->get(), 'formSiswa' => new Siswa(),
            'selectedKelas' => $selectedKelas,
            'leaderboard' => $selectedKelas ? $this->leaderboardFor($selectedKelas->kelas_id) : collect(),
        ]);
    }

    public function edit(Siswa $siswa): View
    {
        $kelasList = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
        $selectedKelas = $kelasList->first();
        return view('dashboard-guru-bagian', [
            'bagian' => 'siswa', 'section' => ['title' => 'Data Siswa', 'description' => 'Kelola data siswa dan kelasnya.'],
            'kelasList' => $kelasList,
            'siswaList' => Siswa::with('kelas')->orderBy('nama')->paginate(10),
            'search' => '', 'kelasOptions' => Kelas::orderBy('nama_kelas')->get(), 'formSiswa' => $siswa,
            'selectedKelas' => $selectedKelas,
            'leaderboard' => $selectedKelas ? $this->leaderboardFor($selectedKelas->kelas_id) : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['kode_masuk'] = Kelas::findOrFail($data['kelas_id'])->kode_masuk;
        $data['password'] = \Illuminate\Support\Str::random(48);
        Siswa::create($data);
        return redirect()->route('dashboard.guru.bagian', 'siswa')->with('success', 'Data siswa berhasil ditambahkan. Siswa dapat masuk menggunakan NISN dan kode kelas.');
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $data = $this->validatedData($request, $siswa);
        $data['kode_masuk'] = Kelas::findOrFail($data['kelas_id'])->kode_masuk;
        $siswa->update($data);
        return redirect()->route('dashboard.guru.bagian', 'siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();
        return redirect()->route('dashboard.guru.bagian', 'siswa')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'nisn' => ['required', 'string', 'digits:10', Rule::unique('siswa', 'nisn')->ignore($siswa?->siswa_id, 'siswa_id')],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,kelas_id'],
        ], [
            'nisn.required' => 'NISN wajib diisi.', 'nisn.digits' => 'NISN harus terdiri dari 10 angka.', 'nisn.unique' => 'NISN tersebut sudah terdaftar.',
            'nama.required' => 'Nama siswa wajib diisi.', 'nama.max' => 'Nama siswa maksimal 100 karakter.',
            'kelas_id.required' => 'Silakan pilih kelas.', 'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
        ]);
    }

    private function leaderboardFor(int $kelasId)
    {
        return Siswa::query()
            ->leftJoin('xp_siswa', 'xp_siswa.siswa_id', '=', 'siswa.siswa_id')
            ->where('siswa.kelas_id', $kelasId)
            ->orderByDesc('xp_siswa.total_xp')
            ->orderBy('siswa.nama')
            ->get([
                'siswa.siswa_id', 'siswa.nama', 'siswa.nisn',
                'xp_siswa.total_xp', 'xp_siswa.level',
            ]);
    }
}
