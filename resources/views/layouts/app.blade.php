<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inicio') | TeamFlow</title>

    <link rel="stylesheet"
          href="{{ asset('css/estilos.css') }}?v={{ file_exists(public_path('css/estilos.css')) ? filemtime(public_path('css/estilos.css')) : 1 }}">

</head>

<body class="app-body">

    @php
        $usuarioActual = Auth::user();

        $iniciales = mb_strtoupper(
            mb_substr($usuarioActual->name, 0, 1) .
            mb_substr($usuarioActual->apellido ?? '', 0, 1)
        );
    @endphp

    <div class="app-layout">

        <!-- MENÚ LATERAL -->

        <aside class="sidebar" id="sidebar">

            <a href="{{ route('dashboard') }}" class="brand">

                <div class="brand-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path d="m12 3 10 5-10 5L2 8Z"/>
                        <path d="m2 12 10 5 10-5"/>
                        <path d="m2 16 10 5 10-5"/>

                    </svg>

                </div>

                <div class="brand-text">

                    <strong>TeamFlow</strong>

                    <small>PROJECT MANAGER</small>

                </div>

            </a>

            <div class="workspace-label">
                ESPACIO DE TRABAJO
            </div>

            <nav class="sidebar-nav">

                <span class="nav-label">GENERAL</span>

                <a href="{{ route('dashboard') }}"
                   class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>

                    </svg>

                    Inicio

                </a>

                <a href="{{ route('proyectos.index') }}"
                   class="nav-link {{ request()->routeIs('proyectos.*', 'tareas.*') ? 'active' : '' }}">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path d="M3 7h7l2 2h9v11H3Z"/>

                    </svg>

                    Proyectos

                </a>

                <a href="{{ route('usuarios.index') }}"
                   class="nav-link {{ request()->routeIs('usuarios.index') ? 'active' : '' }}">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="9" cy="7" r="3"/>
                        <path d="M3 21v-3a6 6 0 0 1 12 0v3"/>
                        <path d="M16 4a3 3 0 0 1 0 6"/>
                        <path d="M18 14a5 5 0 0 1 3 5v2"/>

                    </svg>

                    Usuarios

                </a>

                <span class="nav-label account-label">
                    MI CUENTA
                </span>

                <a href="{{ route('usuarios.edit', Auth::id()) }}"
                   class="nav-link {{ request()->routeIs('usuarios.edit') ? 'active' : '' }}">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4 22v-3a8 8 0 0 1 16 0v3"/>

                    </svg>

                    Mi perfil

                </a>

            </nav>

            <!-- INFORMACIÓN DEL USUARIO -->

            <div class="sidebar-bottom">

                <div class="sidebar-user">

                    <div class="avatar">
                        {{ $iniciales }}
                    </div>

                    <div class="sidebar-user-info">

                        <strong>
                            {{ $usuarioActual->name }}
                            {{ $usuarioActual->apellido }}
                        </strong>

                        <small>Mi cuenta</small>

                    </div>

                </div>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="logout-form">

                    @csrf

                    <button type="submit" class="logout-button">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <path d="M10 17l5-5-5-5"/>
                            <path d="M15 12H3"/>
                            <path d="M14 3h7v18h-7"/>

                        </svg>

                        Cerrar sesión

                    </button>

                </form>

                <div class="sidebar-footer">

                    TeamFlow &copy; {{ date('Y') }}

                </div>

            </div>

        </aside>

        <!-- CONTENIDO PRINCIPAL -->

        <div class="main-wrapper">

            <header class="topbar">

                <div class="topbar-left">

                    <button type="button"
                            id="menuToggle"
                            class="menu-toggle"
                            aria-label="Abrir menú"
                            aria-expanded="false">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="M3 6h18M3 12h18M3 18h18"/>

                        </svg>

                    </button>

                    <div class="breadcrumb">

                        <span>TeamFlow</span>

                        <span class="breadcrumb-divider">/</span>

                        <strong>@yield('title', 'Inicio')</strong>

                    </div>

                </div>

                <div class="topbar-right">

                    <div class="topbar-date">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.7">

                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M7 3v4M17 3v4M3 10h18"/>

                        </svg>

                        {{ now()->format('d/m/Y') }}

                    </div>

                    <a href="{{ route('usuarios.edit', Auth::id()) }}"
                       class="topbar-user">

                        <div class="avatar">
                            {{ $iniciales }}
                        </div>

                        <div>

                            <strong>{{ $usuarioActual->name }}</strong>

                            <small>Mi perfil</small>

                        </div>

                    </a>

                </div>

            </header>

            <main class="main-content">

                @if(session('success'))

                    <div class="alert alert-success">

                        {{ session('success') }}

                    </div>

                @endif

                @if(session('error'))

                    <div class="alert alert-danger">

                        {{ session('error') }}

                    </div>

                @endif

                @yield('content')

            </main>

        </div>

    </div>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <script src="{{ asset('js/app.js') }}"></script>

    <script>

        const teamflowMenu = document.getElementById('menuToggle');
        const teamflowSidebar = document.getElementById('sidebar');
        const teamflowOverlay = document.getElementById('sidebarOverlay');

        function cerrarMenuTeamFlow() {

            teamflowSidebar.classList.remove('open');
            teamflowOverlay.classList.remove('visible');
            teamflowMenu.setAttribute('aria-expanded', 'false');

        }

        teamflowMenu.addEventListener('click', function () {

            const abierto = teamflowSidebar.classList.toggle('open');

            teamflowOverlay.classList.toggle('visible', abierto);

            teamflowMenu.setAttribute('aria-expanded', abierto);

        });

        teamflowOverlay.addEventListener('click', cerrarMenuTeamFlow);

        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                cerrarMenuTeamFlow();
            }

        });

    </script>

    @stack('scripts')

</body>

</html>