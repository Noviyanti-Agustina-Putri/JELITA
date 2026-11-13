<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F5FAFF">
    <link rel="icon" type="image/png" href="{{ asset('img/jelita-logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <title>@yield('title') - JELITA</title>
</head>
<body>
<main class="auth-shell">
    <a class="auth-brand" href="{{ route('home') }}"><img src="{{ asset('img/jelita-logo.png') }}" alt="JELITA - Jelajahi Tubuh Kita"></a>
    <section class="auth-card">
        @yield('content')
    </section>
    <footer>JELITA · Media Pembelajaran IPAS Kelas VI SD</footer>
</main>
<script>
document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const showing = input.type === 'password';
        input.type = showing ? 'text' : 'password';
        button.textContent = showing ? 'Sembunyikan' : 'Tampilkan';
        button.setAttribute('aria-pressed', String(showing));
    });
});
</script>
</body>
</html>
