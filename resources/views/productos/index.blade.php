@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold">Productos</h1>

    @if(Auth::user()->role == 'admin')
    <a href="/productos/create" class="btn btn-primary">
        + Nuevo Producto
    </a>
    @endif
</div>

<form method="GET" action="/productos" class="mb-4">
    <div class="row">
        <div class="col-md-5">
            <input type="text"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar por nombre o marca..."
                   value="{{ $buscar ?? '' }}">
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-dark w-100">
                Buscar
            </button>
        </div>

        <div class="col-md-2">
            <a href="/productos" class="btn btn-secondary w-100">
                Limpiar
            </a>
        </div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Imagen</th>
                    <th>Producto</th>
                    <th>Marca</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Categoría</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($productos as $producto)
                <tr>
                    <td>
                        @if($producto->Imagen)
                            <img src="{{ asset('storage/'.$producto->Imagen) }}"
                                 width="70"
                                 height="70"
                                 style="object-fit: cover; border-radius: 8px;">
                        @else
                            <span class="badge bg-secondary">Sin imagen</span>
                        @endif
                    </td>

                    <td class="fw-semibold">
                        {{ $producto->Nombre }}
                    </td>

                    <td>{{ $producto->Marca }}</td>

                    <td>
                        Bs. {{ $producto->Precio }}
                    </td>

                    <td>
                        @if($producto->Stock <= 5)
                            <span class="badge bg-danger">
                                {{ $producto->Stock }}
                            </span>
                        @else
                            <span class="badge bg-success">
                                {{ $producto->Stock }}
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ optional($producto->categoria)->Nombre ?? 'Sin categoría' }}
                    </td>

                    <td class="text-center">
                        @if(Auth::user()->role == 'admin')
                            <a href="/productos/{{ $producto->Id }}/edit"
                               class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="/productos/{{ $producto->Id }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar este producto?')">
                                    Eliminar
                                </button>
                            </form>
                        @else
                            <span class="badge bg-secondary">Sin permisos</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $productos->links() }}
        </div>

    </div>
</div>

@endsection