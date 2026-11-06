<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Support\LearningSections;
use App\Support\LearningProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
                ->where('siswa.kelas_id', $selectedKelas->kelas_id)
                ->orderBy('siswa.nama')
                ->get(['siswa.siswa_id', 'siswa.nama', 'xp_siswa.total_xp'])
                ->map(function ($siswa): object {
                    $siswa->progress = LearningProgress::overallProgress((int) $siswa->siswa_id);
                    $siswa->aktivitasTerakhir = DB::table('xp_aktivitas')
                        ->where('siswa_id', $siswa->siswa_id)
                        ->latest('updated_at')->value('updated_at');
                    $attempts = DB::table('percobaan_kuis')
                        ->where('siswa_id', $siswa->siswa_id)
                        ->orderByDesc('selesai_pada')
                        ->get(['nilai']);
                    $siswa->jumlahPercobaanKuis = $attempts->count();
                    $siswa->nilaiKuisTerakhir = $attempts->first()?->nilai;
                    return $siswa;
                });
        }

        return view('dashboard-guru', [
            'kelasList' => $kelasList,
            'selectedKelas' => $selectedKelas,
            'siswaList' => $siswaList,
            'totalSiswa' => $siswaList->count(),
            'rataRataProgres' => $siswaList->isEmpty() ? 0 : (int) round($siswaList->avg('progress')),
        ]);
    }

    public function dashboardSiswa(): View
    {
        $siswa = Siswa::with('kelas')->where('nama', 'Dika')->first()
            ?? Siswa::with('kelas')->orderBy('siswa_id')->first();
        $siswa ??= new Siswa(['nama' => 'Siswa']);
        if ($siswa->exists) {
            session(['active_siswa_id' => $siswa->siswa_id]);
        }
        $selectedKelas = $siswa->kelas;
        $learningSections = LearningSections::all();
        return view('dashboard-siswa', [
            'siswa' => $siswa,
            'totalXp' => $siswa->exists
                ? (int) (DB::table('xp_siswa')->where('siswa_id', $siswa->siswa_id)->value('total_xp') ?? 0)
                : 0,
            'selectedKelas' => $selectedKelas,
            'leaderboard' => $selectedKelas ? $this->leaderboardFor($selectedKelas->kelas_id) : collect(),
            'learningSections' => $learningSections,
        ]);
    }

    public function index(Request $request): View
    {
        $sections = [
            'kelas' => ['title' => 'Kelas Saya', 'description' => 'Kelola kelas dan data siswa.'],
            'siswa' => ['title' => 'Data Siswa', 'description' => 'Kelola data siswa dan kelasnya.'],
            'materi' => ['title' => 'Materi', 'description' => 'Pilih media pembelajaran untuk digunakan di kelas.'],
            'kuis' => ['title' => 'Kuis & Evaluasi', 'description' => 'Pantau kuis dan evaluasi belajar siswa.'],
            'aktivitas' => ['title' => 'Aktivitas Siswa', 'description' => 'Aktivitas dan hasil belajar terbaru.'],
            'perhatian' => ['title' => 'Perlu Perhatian', 'description' => 'Hal yang dapat ditindaklanjuti oleh guru.'],
            'pengaturan' => ['title' => 'Pengaturan', 'description' => 'Preferensi ruang guru JELITA.'],
        ];
        $bagian = $request->route('bagian');
        abort_unless(isset($sections[$bagian]), 404);

        $data = ['bagian' => $bagian, 'section' => $sections[$bagian]];
        if ($bagian === 'materi') {
            $data['learningSections'] = LearningSections::all();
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
        Siswa::create($this->validatedData($request));
        return redirect()->route('dashboard.guru.bagian', 'siswa')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa): RedirectResponse
    {
        $siswa->update($this->validatedData($request));
        return redirect()->route('dashboard.guru.bagian', 'siswa')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa): RedirectResponse
    {
        $siswa->delete();
        return redirect()->route('dashboard.guru.bagian', 'siswa')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nisn' => ['required', 'string', 'max:20'],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,kelas_id'],
            'kode_masuk' => ['required', 'string', 'max:20'],
        ], [
            'nisn.required' => 'NISN wajib diisi.', 'nisn.max' => 'NISN maksimal 20 karakter.',
            'nama.required' => 'Nama siswa wajib diisi.', 'nama.max' => 'Nama siswa maksimal 100 karakter.',
            'kelas_id.required' => 'Silakan pilih kelas.', 'kelas_id.exists' => 'Kelas yang dipilih tidak ditemukan.',
            'kode_masuk.required' => 'Kode masuk wajib diisi.', 'kode_masuk.max' => 'Kode masuk maksimal 20 karakter.',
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
