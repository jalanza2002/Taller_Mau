
@extends('layouts.dashboard')

@section('title', 'Información del usuario')

@section('content')
<div class="container">

    <div class="mb-4">
        <h1>Información del usuario</h1>
        <p>Consulta los datos de la cuenta seleccionada.</p>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <strong>Nombre completo:</strong>
                <p>{{ $user->name }}</p>
            </div>

            <div class="mb-3">
                <strong>Correo electrónico:</strong>
                <p>{{ $user->email }}</p>
            </div>

            <div class="mb-3">
                <strong>Rol:</strong>
                <p>{{ ucfirst(str_replace('_', ' ', $user->role->value)) }}</p>
            </div>

            <div class="mb-3">
                <strong>Estado:</strong>

                @if ($user->status === \App\Enums\UserStatus::ACTIVE)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-danger">Inactivo</span>
                @endif
            </div>

            <div class="mb-3">
                <strong>Fecha de registro:</strong>
                <p>{{ $user->created_at?->format('d/m/Y H:i') }}</p>
            </div>

            <div class="mb-3">
                <strong>Última actualización:</strong>
                <p>{{ $user->updated_at?->format('d/m/Y H:i') }}</p>
            </div>

            <hr>

            <div class="d-flex gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    Volver
                </a>

                @if (auth()->user()->role === \App\Enums\UserRole::SUPER_ADMIN
                    && $user->role !== \App\Enums\UserRole::SUPER_ADMIN)

                    <a href="{{ route('users.permissions.edit', $user->user_id) }}"
                       class="btn btn-warning">
                        Administrar permisos
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
