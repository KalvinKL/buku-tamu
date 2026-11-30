<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6f1">
    <title>@yield('title', 'Admin Buku Tamu')</title>
    <link rel="stylesheet" href="{{ asset('css/guestbook.css') }}">
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 32 32" fill="none">
                    <path d="M5 7.5c4.2-1.6 7.4-1.1 11 1v17c-3.6-2.1-6.8-2.5-11-1V7.5Zm22 0c-4.2-1.6-7.4-1.1-11 1v17c3.6-2.1 6.8-2.5 11-1V7.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    <path d="M16 9v16" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </span>
            <span class="brand-copy"><strong>Buku Tamu</strong><small>ADMIN</small></span>
        </a>
        <span class="nav-caption">MENU</span>
        <nav class="admin-nav" aria-label="Menu admin">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 20 20" aria-hidden="true"><rect x="3" y="3" width="5" height="5" rx="1"/><rect x="12" y="3" width="5" height="5" rx="1"/><rect x="3" y="12" width="5" height="5" rx="1"/><rect x="12" y="12" width="5" height="5" rx="1"/></svg> Dashboard</a>
            <a class="{{ request()->routeIs('admin.visits.*') ? 'active' : '' }}" href="{{ route('admin.visits.index') }}"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M5 3.5h8l2.5 2.5v11H5z"/><path d="M13 3.5V6h2.5M8 9h5M8 12h5M8 15h3"/></svg> Data pengunjung</a>
            <a class="{{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 16V9M8 16V5M12 16v-4M16 16V3"/></svg> Laporan</a>
        </nav>
        <div class="sidebar-bottom">
            <a class="sidebar-public-link" href="{{ route('guestbook.index') }}">← Lihat halaman pengunjung</a>
            <form method="post" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-button" type="submit">Keluar dari admin</button>
            </form>
        </div>
    </aside>
    <div class="admin-main">
        <header class="admin-topbar">
            <span>Panel admin <span class="separator">/</span> @yield('section', 'Dashboard')</span>
            <span class="admin-user"><span class="avatar avatar-small">A</span>{{ auth()->user()->name }}</span>
        </header>
        <main class="admin-content">
            @if (session('success'))
                <div class="notice notice-success" role="status">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
