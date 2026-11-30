<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6f1">
    <title>@yield('title', 'Buku Tamu Sekolah')</title>
    <link rel="stylesheet" href="{{ asset('css/guestbook.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('guestbook.index') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M5 7.5c4.2-1.6 7.4-1.1 11 1v17c-3.6-2.1-6.8-2.5-11-1V7.5Zm22 0c-4.2-1.6-7.4-1.1-11 1v17c3.6-2.1 6.8-2.5 11-1V7.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M16 9v16" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </span>
            <span class="brand-copy"><strong>Buku Tamu</strong><small>SEKOLAH</small></span>
        </a>
        <nav class="public-nav" aria-label="Navigasi utama">
            <a href="{{ route('guestbook.index') }}#formulir">Beranda</a>
            <a href="{{ route('guestbook.index') }}#kunjungan">Daftar kunjungan</a>
            @auth
                <a class="button button-outline button-small" href="{{ route('admin.dashboard') }}">Kembali ke dashboard</a>
            @else
                <a class="button button-outline button-small" href="{{ route('admin.login') }}">Masuk admin</a>
            @endauth
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="public-footer">
        <span>Buku Tamu Sekolah</span>
        <span>Mudah · Aman · Tercatat</span>
    </footer>
</body>
</html>
