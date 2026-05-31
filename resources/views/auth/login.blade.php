<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Tienda Zapatos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="card shadow" style="width: 400px;">
        <div class="card-header bg-dark text-white text-center">
            <h4>Tienda de Zapatos</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    Usuario o contraseña incorrectos
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label>Correo</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           required
                           autofocus>
                </div>

                <div class="mb-3">
                    <label>Contraseña</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn btn-dark w-100">
                    Iniciar Sesión
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>