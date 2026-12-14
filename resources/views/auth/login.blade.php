<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Taller MAU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/auth/login.css'])

</head>

<body>

    <div class="card login-card shadow p-4">
        <div class="card-body">

            <div class="text-center mb-4">
                <div class="login-logo">TALLER MAU</div>
                <p class="login-subtitle">
                    Sistema de gestión de taller mecánico
                </p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Correo electrónico
                    </label>

                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                        placeholder="correo@ejemplo.com" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Contraseña
                    </label>

                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Ingresa tu contraseña" required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">

                    <label class="form-check-label" for="remember">
                        Recordarme
                    </label>
                </div>

                <button type="submit" class="btn btn-login w-100 py-2">
                    Iniciar sesión
                </button>
            </form>

            <div class="text-center mt-4">
                <small class="text-muted">
                    © {{ date('Y') }} Taller MAU
                </small>
            </div>

        </div>
    </div>

</body>

</html>
