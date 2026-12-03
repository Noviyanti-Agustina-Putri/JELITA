@extends('auth.layout')
@section('title', 'Masuk Guru')
@section('content')
<a class="back-link back-button jelita-back-button" href="{{ route('auth.pilih') }}">Kembali</a>
<div class="auth-hero teacher-hero"><img src="{{ asset('img/auth/teacher.png') }}" alt="Ilustrasi guru JELITA"></div>
<p class="eyebrow">RUANG GURU</p>
<h1>Masuk sebagai Guru</h1>
<p class="intro">Selamat datang kembali di ruang guru JELITA.</p>
<form method="POST" action="{{ route('auth.guru.login') }}" class="auth-form">@csrf
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" placeholder="Masukkan email" required autofocus>
    <label for="password">Kata sandi</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required><button type="button" data-password-toggle="password" aria-pressed="false" aria-label="Tampilkan kata sandi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.3-6 9.5-6 9.5 6 9.5 6-3.3 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.6"/></svg></button></div>
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button teacher-submit" type="submit">Masuk</button>
</form>
<aside class="account-note"><strong>Belum memiliki akun Guru?</strong><br>Akun Guru dibuat oleh pengelola JELITA. Hubungi pengelola untuk memperoleh akses.</aside>
<p class="auth-switch role-switch">Apakah kamu seorang Siswa? <a href="{{ route('auth.siswa') }}">Masuk sebagai Siswa</a></p>
@endsection
