<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function choose(): View|RedirectResponse
    {
        if (Auth::check() || session()->has('auth_siswa_id')) {
            return redirect()->route('home');
        }

        return view('auth.choose');
    }

    public function redirect(): RedirectResponse
    {
        if (Auth::user()?->role === 'guru') {
            return redirect()->route('dashboard.guru');
        }
        if (session('auth_role') === 'siswa' && session()->has('auth_siswa_id')) {
            return redirect()->route('dashboard.siswa');
        }
        if (Auth::check()) {
            Auth::logout();
        }

        return redirect()->route('auth.pilih');
    }

    public function showGuruLogin(): View|RedirectResponse
    {
        return Auth::check() || session()->has('auth_siswa_id')
            ? redirect()->route('home')
            : view('auth.login-guru');
    }

    public function showSiswaLogin(): View|RedirectResponse
    {
        return Auth::check() || session()->has('auth_siswa_id')
            ? redirect()->route('home')
            : view('auth.login-siswa');
    }

    public function showSiswaRegister(): View|RedirectResponse
    {
        if (Auth::check() || session()->has('auth_siswa_id')) {
            return redirect()->route('home');
        }

        return view('auth.register-siswa', ['kelasList' => Kelas::orderBy('nama_kelas')->get()]);
    }

    public function loginGuru(Request $request): RedirectResponse
    {
        if (Auth::check() || session()->has('auth_siswa_id')) {
            return redirect()->route('home');
        }
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Masukkan email Guru.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.required' => 'Masukkan kata sandi.',
        ]);

        if (! Auth::attempt(['email' => $validated['email'], 'password' => $validated['password'], 'role' => 'guru'])) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->forget(['auth_role', 'auth_siswa_id', 'active_siswa_id']);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function loginSiswa(Request $request): RedirectResponse
    {
        if (Auth::check() || session()->has('auth_siswa_id')) {
            return redirect()->route('auth.redirect');
        }
        $validated = $request->validate([
            'nisn' => ['required', 'string', 'digits:10'],
            'password' => ['required', 'string'],
        ], [
            'nisn.required' => 'Masukkan NISN.',
            'nisn.digits' => 'NISN harus terdiri dari 10 angka.',
            'password.required' => 'Masukkan kata sandi.',
        ]);

        $siswa = Siswa::where('nisn', $validated['nisn'])->first();
        if (! $siswa || ! $siswa->password || ! Hash::check($validated['password'], $siswa->password)) {
            return back()->withErrors(['nisn' => 'NISN atau kata sandi tidak sesuai.'])->onlyInput('nisn');
        }

        Auth::logout();
        $request->session()->regenerate();
        $request->session()->put([
            'auth_role' => 'siswa',
            'auth_siswa_id' => $siswa->siswa_id,
            'active_siswa_id' => $siswa->siswa_id,
        ]);

        return redirect()->route('home');
    }

    public function registerSiswa(Request $request): RedirectResponse
    {
        if (Auth::check() || session()->has('auth_siswa_id')) {
            return redirect()->route('auth.redirect');
        }
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nisn' => ['required', 'string', 'digits:10'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,kelas_id'],
            'kode_masuk' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.digits' => 'NISN harus terdiri dari 10 angka.',
            'kelas_id.required' => 'Silakan pilih kelas.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak tersedia.',
            'kode_masuk.required' => 'Kode aktivasi yang diberikan Guru wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi belum cocok.',
        ]);

        $siswa = Siswa::where('nisn', $validated['nisn'])
            ->where('kelas_id', $validated['kelas_id'])
            ->where('nama', $validated['nama'])
            ->where('kode_masuk', $validated['kode_masuk'])
            ->whereNull('password')
            ->first();

        if (! $siswa) {
            return back()->withErrors(['nisn' => 'Data siswa tidak cocok atau akunnya sudah diaktifkan. Periksa data dengan Guru.'])->withInput($request->except(['password', 'password_confirmation', 'kode_masuk']));
        }

        $siswa->password = $validated['password'];
        $siswa->save();

        Auth::logout();
        $request->session()->regenerate();
        $request->session()->put([
            'auth_role' => 'siswa',
            'auth_siswa_id' => $siswa->siswa_id,
            'active_siswa_id' => $siswa->siswa_id,
        ]);

        return redirect()->route('home')->with('success', 'Akun berhasil diaktifkan. Selamat belajar!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.pilih')->with('success', 'Anda berhasil keluar.');
    }
}
