@extends('auth.layout')
@section('title', 'Masuk Siswa')
@section('content')
<a class="back-link" href="{{ route('auth.pilih') }}">← Pilih jenis akun</a>
<p class="eyebrow">RUANG BELAJAR SISWA</p>
<h1>Masuk sebagai Siswa</h1>
<p class="intro">Masuk untuk melanjutkan perjalanan belajarmu.</p>
<form method="POST" action="{{ route('auth.siswa.login') }}" class="auth-form">@csrf
    <label for="nisn">NISN</label><input id="nisn" name="nisn" value="{{ old('nisn') }}" autocomplete="username" maxlength="20" required autofocus>
    <label for="password">Kata sandi</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle="password" aria-pressed="false">Tampilkan</button></div>
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button student-submit" type="submit">Masuk sebagai Siswa</button>
</form>
<p class="auth-switch">Belum punya akun? <a href="{{ route('auth.siswa.daftar') }}">Aktifkan akun siswa</a></p>
<p class="auth-switch">Guru? <a href="{{ route('auth.guru') }}">Masuk di halaman Guru</a></p>
@endsection
