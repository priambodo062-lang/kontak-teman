<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Kontakly - Kelola Kontak dengan Mudah</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="auth-page">
        <div class="auth-shell">
            <section class="auth-showcase">
                <a href="{{ route('login') }}" class="auth-brand">📞 <span>Kontak<span class="brand-accent">ly</span></span></a>
                <div class="showcase-copy">
                    <span class="eyebrow">CONTACT MANAGEMENT, SIMPLIFIED</span>
                    <h1>Semua koneksi penting, <em>dalam satu tempat.</em></h1>
                    <p>Kelola kontak teman, keluarga, dan kolega dengan pengalaman yang lebih rapi, cepat, dan menyenangkan.</p>
                </div>
                <div class="showcase-footer"><span class="showcase-dot"></span> Aman & mudah digunakan</div>
            </section>
            <main class="auth-card">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
