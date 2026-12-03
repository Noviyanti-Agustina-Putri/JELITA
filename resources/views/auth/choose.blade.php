@extends('auth.layout')
@section('title', 'Pilih peran')
@section('content')
<p class="eyebrow">SELAMAT DATANG DI JELITA</p>
<h1>Pilih Peran Anda</h1>
<p class="intro">Mulai petualangan belajar dengan memilih peranmu.</p>
<div class="choice-list">
    <a class="choice choice-student" href="{{ route('auth.siswa') }}">
        <span class="choice-art choice-art-pair">
            <img src="{{ asset('img/auth/student-pair.png') }}?v={{ filemtime(public_path('img/auth/student-pair.png')) }}" alt="Ilustrasi anak laki-laki dan perempuan" loading="eager">
        </span>
        <strong>Siswa</strong><small>Jelajahi dunia belajar bersama JELITA.</small>
</a>
    <a class="choice choice-teacher" href="{{ route('auth.guru') }}">
        <span class="choice-art"><img src="{{ asset('img/auth/teacher.png') }}" alt="Ilustrasi guru" loading="eager"></span>
        <strong>Guru</strong><small>Pantau perjalanan belajar siswa.</small>
</a>
</div>
@endsection
