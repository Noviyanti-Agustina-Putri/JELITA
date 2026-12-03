@extends('auth.layout')
@section('title', 'Aktifkan akun Siswa')
@section('content')
<a class="back-link back-button jelita-back-button" href="{{ route('auth.siswa') }}">Kembali</a>
<p class="eyebrow">AKTIVASI AKUN SISWA</p>
<h1>Aktifkan akunmu</h1>
<p class="intro">Minta Guru mendaftarkan data dan memberikan kode aktivasi terlebih dahulu.</p>
<form method="POST" action="{{ route('auth.siswa.register') }}" class="auth-form">@csrf
    <label for="nama">Nama lengkap</label><input id="nama" name="nama" value="{{ old('nama') }}" maxlength="100" autocomplete="name" required>
    <label for="nisn">NISN</label><input id="nisn" name="nisn" value="{{ old('nisn') }}" maxlength="20" inputmode="numeric" autocomplete="username" required>
    <label for="kelas_id">Kelas</label><select id="kelas_id" name="kelas_id" required><option value="">Pilih kelas</option>@foreach ($kelasList as $kelas)<option value="{{ $kelas->kelas_id }}" @selected(old('kelas_id') == $kelas->kelas_id)>{{ $kelas->nama_kelas }}</option>@endforeach</select>
    <label for="kode_masuk">Kode aktivasi dari Guru</label><input id="kode_masuk" name="kode_masuk" maxlength="20" autocomplete="off" required>
    <label for="password">Buat kata sandi</label><div class="password-wrap"><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><button type="button" data-password-toggle="password" aria-pressed="false">Tampilkan</button></div>
    <label for="password_confirmation">Konfirmasi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
    @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
    <button class="submit-button student-submit" type="submit">Aktifkan akun</button>
</form>
@endsection
