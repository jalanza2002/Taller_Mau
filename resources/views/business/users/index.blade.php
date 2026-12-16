@extends('layouts.dashboard')

@section('title', 'Gestión de usuarios')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Gestión de usuarios</h1>
                <p>Administra las cuentas del personal de Taller MAU.</p>
            </div>

            @if (auth()->user()->role === \App\Enums\UserRole::SUPER_ADMIN)
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    Registrar usuario
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                @php
                                    $currentUser = auth()->user();

                                    $isSuperAdmin = $currentUser->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $isEditingOtherUser = $currentUser->user_id !== $user->user_id;

                                    $isTargetSuperAdmin = $user->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $canEdit =
                                        $isEditingOtherUser &&
                                        !$isTargetSuperAdmin &&
                                        ($isSuperAdmin || $currentUser->hasPermission('users.edit_name'));

                                    $canManagePermissions = $isSuperAdmin && !$isTargetSuperAdmin;
                                @endphp

                                <tr>
                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $user->role->value)) }}
                                    </td>

                                    <td>
                                        @if ($user->status === \App\Enums\UserStatus::ACTIVE)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            <a href="{{ route('users.show', $user->user_id) }}" class="btn btn-sm btn-info">
                                                Ver
                                            </a>

                                            @if ($canEdit)
                                                <a href="{{ route('users.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Editar
                                                </a>
                                            @endif

                                            @if ($canManagePermissions)
                                                <a href="{{ route('users.permissions.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Administrar permisos
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Gestión de usuarios')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Gestión de usuarios</h1>
                <p>Administra las cuentas del personal de Taller MAU.</p>
            </div>

            @if (auth()->user()->role === \App\Enums\UserRole::SUPER_ADMIN)
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    Registrar usuario
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                @php
                                    $currentUser = auth()->user();

                                    $isSuperAdmin = $currentUser->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $isEditingOtherUser = $currentUser->user_id !== $user->user_id;

                                    $isTargetSuperAdmin = $user->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $canEdit =
                                        $isEditingOtherUser &&
                                        !$isTargetSuperAdmin &&
                                        ($isSuperAdmin || $currentUser->hasPermission('users.edit_name'));

                                    $canManagePermissions = $isSuperAdmin && !$isTargetSuperAdmin;
                                @endphp

                                <tr>
                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $user->role->value)) }}
                                    </td>

                                    <td>
                                        @if ($user->status === \App\Enums\UserStatus::ACTIVE)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            <a href="{{ route('users.show', $user->user_id) }}"
                                                class="btn btn-sm btn-info">
                                                Ver
                                            </a>

                                            @if ($canEdit)
                                                <a href="{{ route('users.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Editar
                                                </a>
                                            @endif

                                            @if ($canManagePermissions)
                                                <a href="{{ route('users.permissions.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Administrar permisos
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Gestión de usuarios')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Gestión de usuarios</h1>
                <p>Administra las cuentas del personal de Taller MAU.</p>
            </div>

            @if (auth()->user()->role === \App\Enums\UserRole::SUPER_ADMIN)
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    Registrar usuario
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                @php
                                    $currentUser = auth()->user();

                                    $isSuperAdmin = $currentUser->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $isEditingOtherUser = $currentUser->user_id !== $user->user_id;

                                    $isTargetSuperAdmin = $user->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $canEdit =
                                        $isEditingOtherUser &&
                                        !$isTargetSuperAdmin &&
                                        ($isSuperAdmin || $currentUser->hasPermission('users.edit_name'));

                                    $canManagePermissions = $isSuperAdmin && !$isTargetSuperAdmin;
                                @endphp

                                <tr>
                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $user->role->value)) }}
                                    </td>

                                    <td>
                                        @if ($user->status === \App\Enums\UserStatus::ACTIVE)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            <a href="{{ route('users.show', $user->user_id) }}"
                                                class="btn btn-sm btn-info">
                                                Ver
                                            </a>

                                            @if ($canEdit)
                                                <a href="{{ route('users.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Editar
                                                </a>
                                            @endif

                                            @if ($canManagePermissions)
                                                <a href="{{ route('users.permissions.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Administrar permisos
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@extends('layouts.dashboard')

@section('title', 'Gestión de usuarios')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Gestión de usuarios</h1>
                <p>Administra las cuentas del personal de Taller MAU.</p>
            </div>

            @if (auth()->user()->role === \App\Enums\UserRole::SUPER_ADMIN)
                <a href="{{ route('users.create') }}" class="btn btn-primary">
                    Registrar usuario
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo electrónico</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($users as $user)
                                @php
                                    $currentUser = auth()->user();

                                    $isSuperAdmin = $currentUser->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $isEditingOtherUser = $currentUser->user_id !== $user->user_id;

                                    $isTargetSuperAdmin = $user->role === \App\Enums\UserRole::SUPER_ADMIN;

                                    $canEdit =
                                        $isEditingOtherUser &&
                                        !$isTargetSuperAdmin &&
                                        ($isSuperAdmin || $currentUser->hasPermission('users.edit_name'));

                                    $canManagePermissions = $isSuperAdmin && !$isTargetSuperAdmin;
                                @endphp

                                <tr>
                                    <td>{{ $user->name }}</td>

                                    <td>{{ $user->email }}</td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $user->role->value)) }}
                                    </td>

                                    <td>
                                        @if ($user->status === \App\Enums\UserStatus::ACTIVE)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex flex-wrap gap-2">

                                            <a href="{{ route('users.show', $user->user_id) }}"
                                                class="btn btn-sm btn-info">
                                                Ver
                                            </a>

                                            @if ($canEdit)
                                                <a href="{{ route('users.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Editar
                                                </a>
                                            @endif

                                            @if ($canManagePermissions)
                                                <a href="{{ route('users.permissions.edit', $user->user_id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Administrar permisos
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection
