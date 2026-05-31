<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center"
     style="min-height: 100vh;">

    <div class="card shadow" style="width: 500px;">

        <div class="card-header bg-dark text-white text-center">
            <h4>Registrar Usuario</h4>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('register') }}">

                @csrf

                <div class="mb-3">
                    <label>Nombre</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Correo</label>

                    <input type="email"
                           name="email"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Rol</label>

                    <select name="role"
                            class="form-control">

                        <option value="vendedor">
                            Vendedor
                        </option>

                        <option value="admin">
                            Administrador
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Contraseña</label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Confirmar Contraseña</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-success w-100">

                    Registrar Usuario

                </button>

            </form>

            <div class="text-center mt-3">

                <a href="/dashboard"
                   class="btn btn-secondary">

                    Volver

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>