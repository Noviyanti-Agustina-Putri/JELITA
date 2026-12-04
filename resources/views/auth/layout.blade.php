<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo-display.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/jelita-back-button.css') }}?v={{ filemtime(public_path('css/jelita-back-button.css')) }}">
    <title>@yield('title') - JELITA</title>
<link rel="stylesheet" href="{{ asset('css/jelita-responsive.css') }}?v={{ filemtime(public_path('css/jelita-responsive.css')) }}">
</head>
<body>
<div class="auth-decor auth-decor-blue" aria-hidden="true"></div>
<div class="auth-decor auth-decor-pink" aria-hidden="true"></div>
<div class="auth-decor auth-decor-blush" aria-hidden="true"></div>
<div class="auth-decor auth-decor-teal" aria-hidden="true"></div>
<div class="auth-decor auth-decor-yellow" aria-hidden="true"></div>
<main class="auth-shell">
    <a class="auth-brand" href="{{ route('landing.login') }}"><img src="{{ asset('img/jelita-logo-display.png') }}" alt="JELITA - Jelajahi Tubuh Kita"></a>
    <section class="auth-card">
        @yield('content')
    </section>
    <footer>JELITA &middot; Media Pembelajaran IPAS Kelas VI SD</footer>
</main>
<script>
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.setAttribute('aria-label', showing ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        button.setAttribute('aria-pressed', String(showing));
    });
});
</script>
</body>
</html>
