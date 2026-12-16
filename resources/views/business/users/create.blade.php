
@extends('layouts.dashboard')

@section('title', 'Registrar usuario')

@section('content')
<div class="container">

    <div class="mb-4">
        <h1>Registrar usuario</h1>
        <p>Completa los datos para crear una nueva cuenta.</p>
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

    <div class="card">
        <div class="card-body">

            <form action="{{ route('users.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nombre completo
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Correo electrónico
                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        required
                        minlength="8"
                    >
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirmar contraseña
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">
                        Rol del usuario
                    </label>

                    <select name="role" id="role" class="form-select" required>
                        <option value="">Selecciona un rol</option>

                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Administrador
                        </option>

                        <option value="mechanic" {{ old('role') === 'mechanic' ? 'selected' : '' }}>
                            Mecánico
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Registrar usuario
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
