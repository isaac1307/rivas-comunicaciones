<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Panel Administrativo | Rivas Comunicaciones</title>
    <link rel="icon" type="image/svg+xml" href="/img/logo.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #090D12;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            border: 1px solid #DCE3EB; border-radius: 10px;
            box-shadow: 0 16px 40px -12px rgba(0, 0, 0, 0.45);
            overflow: hidden; max-width: 440px; width: 100%;
        }
        .btn-primary {
            background-color: #1769FF; border-color: #1769FF; border-radius: 8px; min-height: 48px;
        }
        .btn-primary:hover { background-color: #0F56DB; border-color: #0F56DB; }
        .form-control { min-height: 46px; border-color: #DCE3EB; }
        .form-control:focus { border-color: #1769FF; box-shadow: 0 0 0 3px rgba(23, 105, 255, 0.16); }
    </style>
</head>
<body class="p-3">

    <div class="login-card bg-white p-4 p-md-5">
        <div class="text-center mb-4">
            <img src="/img/logo.svg" alt="Rivas Comunicaciones" height="48" class="mb-3">
            <h3 class="fw-bold text-dark mb-1">Rivas Comunicaciones</h3>
            <p class="text-muted small mb-0">Panel de Gestión Administrativa y Operativa</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success small mb-3">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger small mb-3">
                <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nombre_usuario" class="form-label small fw-bold">Usuario *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person-fill"></i></span>
                    <input type="text" class="form-control @error('nombre_usuario') is-invalid @enderror" id="nombre_usuario" name="nombre_usuario" value="{{ old('nombre_usuario') }}" placeholder="admin / operador" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-bold">Contraseña *</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-key-fill"></i></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                    <label class="form-check-label small text-muted" for="remember">
                        Recordar mi sesión
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Iniciar Sesión
            </button>
        </form>

        <div class="text-center mt-3 pt-3 border-top">
            <a href="{{ route('home') }}" class="text-muted text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i> Volver al sitio público
            </a>
        </div>
    </div>

</body>
</html>
