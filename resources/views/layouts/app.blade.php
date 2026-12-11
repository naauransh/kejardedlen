<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - KejarDedlen</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style type="text/tailwindcss">
        @layer theme, base, components, utilities;

        @import "tailwindcss/theme.css" layer(theme);
        @import "tailwindcss/utilities.css" layer(utilities);

        @theme {
            --font-sans: 'DM Sans', sans-serif;
            --font-display: 'Plus Jakarta Sans', sans-serif;
        }

        @layer base {

            button,
            a,
            input,
            textarea,
            select {
                @apply focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-blue-600;
            }

            button:not(:disabled),
            select {
                @apply cursor-pointer;
            }

            button:disabled {
                @apply cursor-wait opacity-60;
            }
        }
    </style>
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

        <symbol id="i-search" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7" />
            <path d="M20 20l-3.5-3.5" />
        </symbol>

        <symbol id="i-edit" viewBox="0 0 24 24">
            <path d="M4 20h4L19 9l-4-4L4 16v4z" />
            <path d="M13.5 6.5l4 4" />
        </symbol>

        <symbol id="i-trash" viewBox="0 0 24 24">
            <path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3" />
        </symbol>

        <symbol id="i-back" viewBox="0 0 24 24">
            <path d="M19 12H5M11 6l-6 6 6 6" />
        </symbol>

        <symbol id="i-chevron" viewBox="0 0 24 24">
            <path d="M9 5l7 7-7 7" />
        </symbol>

        <symbol id="i-alert" viewBox="0 0 24 24">
            <path d="M12 3.5l9.5 16.5h-19L12 3.5z" />
            <path d="M12 10v4.5M12 17.5v.01" />
        </symbol>
    </svg>
    </svg>

    {{-- SIDEBAR --}}
    <aside class="dash-sidebar">

        <a href="{{ route('user.dashboard') }}" class="brand">
            <span class="brand-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3b4f86"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="5 13 10 18 19 7" />
                </svg>
                <i class="brand-dot"></i>
            </span>

            <span class="brand-name">KejarDedlen</span>
        </a>

        <nav class="dash-nav">

            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <svg class="ic">
                    <use href="#i-home" />
                </svg>
                <span class="nav-text">Dashboard</span>
            </a>

            <a href="{{ route('user.mytasks.index') }}" class="{{ request()->routeIs('user.mytasks.index') ? 'active' : '' }}">
                <svg class="ic">
                    <use href="#i-task" />
                </svg>
                <span class="nav-text">Tugas Saya</span>
            </a>

            <a href="{{ route('user.teamtasks.index') }}" class="{{ request()->routeIs('user.teamtasks.index') ? 'active' : '' }}">
                <svg class="ic">
                    <use href="#i-users" />
                </svg>
                <span class="nav-text">Kelompok</span>
            </a>

            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">
                <svg class="ic">
                    <use href="#i-user" />
                </svg>
                <span class="nav-text">Profil</span>
            </a>

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="dash-logout">
            @csrf
            <button type="submit" class="btn btn-link">
                <svg class="ic">
                    <use href="#i-logout" />
                </svg>
                <span class="nav-text">Keluar</span>
            </button>
        </form>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="dash-main">

        {{-- HEADER --}}
        <header class="dash-topbar">

            <h1>@yield('header-title')</h1>

            <a href="{{ route('profile') }}" class="user-pill">
                <span class="user-avatar">
                    {{ mb_substr(auth()->user()->name, 0, 1) }}
                </span>

                {{ auth()->user()->name }}
            </a>

        </header>

        {{-- ISI SETIAP HALAMAN --}}
        @yield('content')

    </div>

    {{-- JAVASCRIPT --}}
    @stack('scripts')

</body>

</html>
