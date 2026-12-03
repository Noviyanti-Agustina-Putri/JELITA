@extends('auth.layout')
@section('title', 'Pengaturan Akun')
@section('content')
<a class="back-link back-button jelita-back-button" href="{{ $role === 'guru' ? route('dashboard.guru') : route('dashboard.siswa') }}">Kembali</a>
<p class="eyebrow">PENGATURAN AKUN {{ strtoupper($role) }}</p>
<h1>Perbarui akun</h1>
<p class="intro">Verifikasi dengan kata sandi saat ini sebelum menyimpan perubahan.</p>

@if (session('success'))<p class="form-success" role="status">{{ session('success') }}</p>@endif

@if ($role === 'guru')
<form method="POST" action="{{ route('account.guru.update') }}" class="auth-form">
    @csrf @method('PUT')
    <label for="email">Email Guru</label><input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" maxlength="255" required>
    <label for="current_password">Kata sandi saat ini</label><div class="password-wrap"><input id="current_password" name="current_password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle="current_password" aria-pressed="false">Tampilkan</button></div>
    <label for="password">Kata sandi baru <span class="optional-label">(kosongkan jika tidak diganti)</span></label><div class="password-wrap"><input id="password" name="password" type="password" minlength="8" autocomplete="new-password"><button type="button" data-password-toggle="password" aria-pressed="false">Tampilkan</button></div>
    <label for="password_confirmation">Konfirmasi kata sandi baru</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password">
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button teacher-submit" type="submit">Simpan perubahan</button>
</form>
@else
<div class="account-note"><strong>Akun Siswa masuk menggunakan NISN.</strong><br>NISN dan email tidak dapat diubah dari halaman ini. Hubungi Guru jika data NISN perlu diperbaiki.</div>
<form method="POST" action="{{ route('account.siswa.update') }}" class="auth-form">
    @csrf @method('PUT')
    <label for="nisn">NISN</label><input id="nisn" value="{{ $user->nisn }}" readonly aria-readonly="true">
    <label for="current_password">Kata sandi saat ini</label><div class="password-wrap"><input id="current_password" name="current_password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle="current_password" aria-pressed="false">Tampilkan</button></div>
    <label for="password">Kata sandi baru</label><div class="password-wrap"><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><button type="button" data-password-toggle="password" aria-pressed="false">Tampilkan</button></div>
    <label for="password_confirmation">Konfirmasi kata sandi baru</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button student-submit" type="submit">Simpan kata sandi</button>
</form>
@endif
@endsection
