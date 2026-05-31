@php
use Illuminate\Support\Facades\Auth;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Zapatos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/dashboard">
            Tienda Zapatos
        </a>

        <div class="d-flex gap-2">

            <a href="/dashboard" class="btn btn-outline-light btn-sm">
                Dashboard
            </a>

            <a href="/productos" class="btn btn-outline-light btn-sm">
                Productos
            </a>

            <a href="/clientes" class="btn btn-outline-light btn-sm">
                Clientes
            </a>

            <a href="/ventas" class="btn btn-outline-light btn-sm">
                Ventas
            </a>

            <span class="badge bg-light text-dark d-flex align-items-center">
                {{ Auth::user()->name }} - {{ Auth::user()->role }}
            </span>
            
            @if(Auth::user()->role == 'admin')
            <a href="/register" class="btn btn-outline-light btn-sm">
                Registrar Usuario
            </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-danger btn-sm">
                    Salir
                </button>
            </form>

        </div>

    </div>
</nav>

<div class="container mt-4">
    @yield('contenido')
</div>

</body>
</html>