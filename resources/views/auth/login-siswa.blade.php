@extends('auth.layout')
@section('title', 'Masuk Siswa')
@section('content')
<a class="back-link back-button jelita-back-button" href="{{ route('auth.pilih') }}">Kembali</a>
<div class="auth-hero student-hero"><img src="{{ asset('img/auth/student.png') }}" alt="Ilustrasi siswa JELITA"></div>
<p class="eyebrow">RUANG BELAJAR SISWA</p>
<h1>Masuk sebagai Siswa</h1>
<p class="intro">Yuk, lanjutkan petualangan belajarmu!</p>
<form method="POST" action="{{ route('auth.siswa.login') }}" class="auth-form">@csrf
    <label for="nisn">NISN</label><input id="nisn" name="nisn" value="{{ old('nisn') }}" autocomplete="username" maxlength="20" inputmode="numeric" placeholder="Masukkan NISN" required autofocus>
    <label for="password">Kata sandi</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required><button type="button" data-password-toggle="password" aria-pressed="false" aria-label="Tampilkan kata sandi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.6"/></svg></button></div>
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button student-submit" type="submit">Masuk</button>
</form>
<p class="auth-switch">Belum punya akun? <a href="{{ route('auth.siswa.daftar') }}">Aktifkan akun siswa</a></p>
<p class="auth-switch role-switch">Apakah kamu seorang Guru? <a href="{{ route('auth.guru') }}">Masuk sebagai Guru</a></p>
@endsection
