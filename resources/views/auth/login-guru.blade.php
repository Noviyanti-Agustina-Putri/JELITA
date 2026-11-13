@extends('auth.layout')
@section('title', 'Masuk Guru')
@section('content')
<a class="back-link" href="{{ route('auth.pilih') }}">← Pilih jenis akun</a>
<p class="eyebrow">RUANG GURU</p>
<h1>Masuk sebagai Guru</h1>
<p class="intro">Gunakan email akun Guru yang diberikan pengelola JeLiTa.</p>
<form method="POST" action="{{ route('auth.guru.login') }}" class="auth-form">@csrf
    <label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" required autofocus>
    <label for="password">Kata sandi</label><div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" required><button type="button" data-password-toggle="password" aria-pressed="false">Tampilkan</button></div>
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button teacher-submit" type="submit">Masuk sebagai Guru</button>
</form>
<aside class="account-note"><strong>Belum memiliki akun Guru?</strong><br>Akun Guru dibuat oleh pengelola JeLiTa. Hubungi pengelola untuk memperoleh akses.</aside>
<p class="auth-switch">Siswa? <a href="{{ route('auth.siswa') }}">Masuk di halaman Siswa</a></p>
@endsection
