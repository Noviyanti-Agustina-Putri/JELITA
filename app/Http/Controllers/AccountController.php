<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(): View|RedirectResponse
    {
        if (Auth::user()?->role === 'guru') {
            return view('account.settings', ['role' => 'guru', 'user' => Auth::user()]);
        }

        $siswa = Siswa::find(session('auth_siswa_id'));
        abort_unless($siswa, 404);

        return view('account.settings', ['role' => 'siswa', 'user' => $siswa]);
    }

    public function updateGuru(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email tersebut sudah digunakan.',
            'current_password.required' => 'Masukkan kata sandi saat ini untuk memverifikasi perubahan.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru belum cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        if ($validated['email'] === $user->email && empty($validated['password'])) {
            return back()->withErrors(['password' => 'Masukkan email baru atau kata sandi baru.']);
        }

        $user->email = $validated['email'];
        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        $request->session()->regenerate();

        return back()->with('success', 'Pengaturan akun Guru berhasil diperbarui.');
    }

    public function updateSiswa(Request $request): RedirectResponse
    {
        $siswa = Siswa::findOrFail(session('auth_siswa_id'));
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Masukkan kata sandi saat ini.',
            'password.required' => 'Masukkan kata sandi baru.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru belum cocok.',
        ]);

        if (! Hash::check($validated['current_password'], $siswa->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $siswa->password = $validated['password'];
        $siswa->save();
        $request->session()->regenerate();

        return back()->with('success', 'Kata sandi akun Siswa berhasil diperbarui.');
    }
}
