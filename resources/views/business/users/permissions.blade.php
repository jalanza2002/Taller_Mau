
@extends('layouts.dashboard')

@section('title', 'Administrar permisos')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Administrar permisos</h1>
        <p>Configura los permisos del usuario seleccionado.</p>
    </div>

    <div class="card">
        <div class="card-body">
            <h3>Información del usuario</h3>

            <p><strong>Nombre:</strong> {{ $user->name }}</p>
            <p><strong>Correo electrónico:</strong> {{ $user->email }}</p>
            <p><strong>Rol:</strong> {{ $user->role->value }}</p>
        </div>
    </div>

    <form action="{{ route('users.permissions.update', $user->user_id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="card mt-4">
            <div class="card-body">
                <h3>Permisos disponibles</h3>

                @php
                    $assignedPermissionIds = $userPermissions
                        ->pluck('permission_id')
                        ->toArray();
                @endphp

                @foreach ($permissions as $permission)
                    <div class="form-check mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="permission_ids[]"
                            value="{{ $permission->permission_id }}"
                            id="permission_{{ $permission->permission_id }}"
                            {{ in_array($permission->permission_id, $assignedPermissionIds) ? 'checked' : '' }}
                        >

                        <label class="form-check-label"
                               for="permission_{{ $permission->permission_id }}">
                            <strong>{{ $permission->description }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $permission->name }}
                            </small>
                        </label>
                    </div>
                @endforeach

                @error('permission_ids')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                @enderror

                @error('permission_ids.*')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                Guardar permisos
            </button>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection
