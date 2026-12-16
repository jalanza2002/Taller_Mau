@extends('layouts.dashboard')

@section('title', 'Editar usuario')

@section('content')
    <div class="container">

        <div class="mb-4">
            <h1>Editar usuario</h1>
            <p>Actualiza la información permitida de esta cuenta.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Revisa los siguientes errores:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $currentUser = auth()->user();

            $isSuperAdmin = $currentUser->role === \App\Enums\UserRole::SUPER_ADMIN;

            $isEditingOtherUser = $currentUser->user_id !== $user->user_id;

            $canEditName = $isSuperAdmin || ($isEditingOtherUser && $currentUser->hasPermission('users.edit_name'));

            $canEditRole = $isSuperAdmin && $isEditingOtherUser && $user->role !== \App\Enums\UserRole::SUPER_ADMIN;

            $canEditStatus = $canEditRole;
        @endphp

        <div class="card">
            <div class="card-body">

                <form action="{{ route('users.update', $user->user_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Nombre completo
                        </label>

                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $user->name) }}" {{ $canEditName ? '' : 'readonly' }}>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Correo electrónico
                        </label>

                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $user->email) }}" {{ $isSuperAdmin ? '' : 'readonly' }}>
                    </div>

                    {{-- Role --}}
                    <div class="mb-3">
                        <label for="role" class="form-label">
                            Rol
                        </label>

                        @if ($canEditRole)
                            <select name="role" id="role" class="form-select" required>
                                <option value="admin" {{ old('role', $user->role->value) === 'admin' ? 'selected' : '' }}>
                                    Administrador
                                </option>

                                <option value="mechanic"
                                    {{ old('role', $user->role->value) === 'mechanic' ? 'selected' : '' }}>
                                    Mecánico
                                </option>
                            </select>
                        @else
                            <input type="text" class="form-control"
                                value="{{ ucfirst(str_replace('_', ' ', $user->role->value)) }}" readonly>
                        @endif
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label for="status" class="form-label">
                            Estado
                        </label>

                        @if ($canEditStatus)
                            <select name="status" id="status" class="form-select">
                                <option value="active"
                                    {{ old('status', $user->status->value) === 'active' ? 'selected' : '' }}>
                                    Activo
                                </option>

                                <option value="inactive"
                                    {{ old('status', $user->status->value) === 'inactive' ? 'selected' : '' }}>
                                    Inactivo
                                </option>
                            </select>
                        @else
                            <input type="text" class="form-control"
                                value="{{ $user->status->value === 'active' ? 'Activo' : 'Inactivo' }}" readonly>
                        @endif
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Guardar cambios
                        </button>

                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
