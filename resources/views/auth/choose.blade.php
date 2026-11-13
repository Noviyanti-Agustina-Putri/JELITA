@extends('auth.layout')
@section('title', 'Pilih jenis akun')
@section('content')
<a class="back-link" href="{{ route('home') }}">← Kembali ke beranda</a>
<p class="eyebrow">SELAMAT DATANG DI JELITA</p>
<h1>Masuk untuk melanjutkan</h1>
<p class="intro">Pilih halaman masuk sesuai akun Anda.</p>
<div class="choice-list">
    <a class="choice choice-student" href="{{ route('auth.siswa') }}"><span class="choice-icon">S</span><span><strong>Masuk sebagai Siswa</strong><small>Gunakan NISN dan kata sandi.</small></span><b aria-hidden="true">→</b></a>
    <a class="choice choice-teacher" href="{{ route('auth.guru') }}"><span class="choice-icon">G</span><span><strong>Masuk sebagai Guru</strong><small>Gunakan email dan kata sandi.</small></span><b aria-hidden="true">→</b></a>
</div>
@endsection
