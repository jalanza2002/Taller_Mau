<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Taller MAU')</title>

    @vite(['resources/css/app.css', 'resources/css/layouts/dashboard.css', 'resources/js/app.js'])

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    @php
        $currentUser = Auth::user();

        $isSuperAdmin = $currentUser->role === \App\Enums\UserRole::SUPER_ADMIN;
    @endphp

    <div class="dashboard-wrapper">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="sidebar-brand">
                <h3>TALLER MAU</h3>
                <span>Sistema administrativo</span>
            </div>

            <nav class="sidebar-menu">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}" class="sidebar-link">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>

                {{-- Own profile: available to everyone --}}
                <a href="{{ route('profile') }}" class="sidebar-link">
                    <i class="bi bi-person-circle"></i>
                    <span>Mi perfil</span>
                </a>

                {{-- Clients --}}
                @if ($isSuperAdmin || $currentUser->hasPermission('clients.view'))
                    <a href="{{ route('clients.index') }}" class="sidebar-link">
                        <i class="bi bi-people"></i>
                        <span>Clientes</span>
                    </a>
                @endif

                {{-- Vehicles --}}
                @if ($isSuperAdmin || $currentUser->hasPermission('vehicles.view'))
                    <a href="{{ route('vehicles.index') }}" class="sidebar-link">
                        <i class="bi bi-car-front"></i>
                        <span>Vehículos</span>
                    </a>
                @endif

                {{-- Car records --}}
                @if ($isSuperAdmin || $currentUser->hasPermission('car_records.view'))
                    <a href="{{ route('carrecords.index') }}" class="sidebar-link">
                        <i class="bi bi-tools"></i>
                        <span>Registros del taller</span>
                    </a>
                @endif

                {{-- Invoices --}}
                @if ($isSuperAdmin || $currentUser->hasPermission('invoices.view'))
                    <a href="{{ route('invoices.index') }}" class="sidebar-link">
                        <i class="bi bi-receipt"></i>
                        <span>Facturas</span>
                    </a>
                @endif

                {{-- Users --}}
                @if ($isSuperAdmin || $currentUser->hasPermission('users.view'))
                    <a href="{{ route('users.index') }}" class="sidebar-link">
                        <i class="bi bi-person-gear"></i>
                        <span>Usuarios</span>
                    </a>
                @endif

            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="sidebar-link logout-button">
                        <i class="bi bi-box-arrow-left"></i>
                        <span>Cerrar sesión</span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- Main content -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
                    <small>Panel de administración</small>
                </div>

                <div class="user-info">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ $currentUser->name }}</span>
                </div>
            </header>

            <section class="page-content">
                @yield('content')
            </section>

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
