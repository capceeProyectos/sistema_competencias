<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administración')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/@tabler/icons-webfont@latest/tabler-icons.min.css">

    @livewireStyles

    <style>
        body { display: flex; min-height: 100vh; margin: 0; }
        .sidebar {
            width: 240px;
            background-color: #7a0000;
            color: white;
            flex-shrink: 0;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.75rem 1.25rem;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: #fff;
        }
        .sidebar .nav-link i { margin-right: 8px; }
        .content { flex-grow: 1; padding: 2rem; background: #f8f9fa; }
    </style>
</head>
<body>

    <nav class="sidebar d-flex flex-column py-3">
        <h5 class="text-center mb-4 text-white">Mi Sistema</h5>

        <ul class="nav nav-pills flex-column">
            <li class="nav-item">
                <a href="{{ route('usuarios.index') }}"
                   class="nav-link {{ request()->routeIs('usuarios.index') ? 'active' : '' }}">
                    <i class="ti ti-users"></i> Usuarios
                </a>
            </li>
        </ul>
    </nav>

    <main class="content">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    @livewireScripts
</body>
</html>