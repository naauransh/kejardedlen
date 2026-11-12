<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - KejarDedlen</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>

<body class="dash-page">

    {{-- KUMPULAN SVG ICON --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true">
        <symbol id="i-home" viewBox="0 0 24 24">
            <path d="M3 11l9-8 9 8" />
            <path d="M5 10v10h14V10" />
            <path d="M10 20v-6h4v6" />
        </symbol>

        <symbol id="i-task" viewBox="0 0 24 24">
            <rect x="4" y="4" width="16" height="16" rx="3" />
            <path d="M8.5 12l2.5 2.5 4.5-5" />
        </symbol>

        <symbol id="i-plus" viewBox="0 0 24 24">
            <path d="M12 5v14M5 12h14" />
        </symbol>

        <symbol id="i-users" viewBox="0 0 24 24">
            <circle cx="9" cy="8" r="3.5" />
            <path d="M2.5 20c0-3.6 3-6 6.5-6s6.5 2.4 6.5 6" />
            <path d="M16 4.6a3.5 3.5 0 010 6.8M18 14.4c2.2.7 3.5 2.6 3.5 5.6" />
        </symbol>

        <symbol id="i-user" viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4" />
            <path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5" />
        </symbol>

        <symbol id="i-logout" viewBox="0 0 24 24">
            <path d="M14 4h5a1 1 0 011 1v14a1 1 0 01-1 1h-5" />
            <path d="M4 12h11M11 8l4 4-4 4" />
        </symbol>

        <symbol id="i-clock" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
        </symbol>

        <symbol id="i-chart" viewBox="0 0 24 24">
            <path d="M4 20h16" />
            <path d="M7 20v-7M12 20V6M17 20v-10" />
        </symbol>

        <symbol id="i-check" viewBox="0 0 24 24">
            <path d="M5 13l4 4 10-10" />
        </symbol>
    </svg>

    {{-- SIDEBAR --}}
    <aside class="dash-sidebar">

        <a href="{{ route('user.dashboard') }}" class="brand">
            <span class="brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="#3b4f86" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="5 13 10 18 19 7" />
                </svg>
                <i class="brand-dot"></i>
            </span>

            <span class="brand-name">KejarDedlen</span>
        </a>

        <nav class="dash-nav">

            <a href="{{ route('user.dashboard') }}"
                class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <svg class="ic"><use href="#i-home" /></svg>
                <span class="nav-text">Dashboard</span>
            </a>

            <a href="{{ route('user.mytasks.index') }}"
                class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                <svg class="ic"><use href="#i-task" /></svg>
                <span class="nav-text">Tugas Saya</span>
            </a>

            <a href="tasks.html"
                class="{{ request()->routeIs('team.*') ? 'active' : '' }}">
                <svg class="ic"><use href="#i-users" /></svg>
                <span class="nav-text">Kelompok</span>
            </a>

            <a href="{{ route('user.profil') }}"
                class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <svg class="ic"><use href="#i-user" /></svg>
                <span class="nav-text">Profil</span>
            </a>

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="dash-logout">
            @csrf
            <button type="submit" class="btn btn-link">
                <svg class="ic"><use href="#i-logout" /></svg>
                <span class="nav-text">Keluar</span>
            </button>
        </form>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="dash-main">

        {{-- HEADER --}}
        <header class="dash-topbar">

            <h1>@yield('header-title')</h1>

            <a href="#" class="user-pill">
                <span class="user-avatar">NM</span>
                Naura Mantep
            </a>

        </header>

        {{-- ISI SETIAP HALAMAN --}}
        @yield('content')

    </div>

    {{-- JAVASCRIPT --}}
    @stack('scripts')

</body>
</html>