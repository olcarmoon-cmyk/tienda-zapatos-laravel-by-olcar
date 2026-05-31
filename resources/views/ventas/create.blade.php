@extends('layouts.app')

@section('contenido')

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h3>Nueva Venta</h3>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/ventas" method="POST">
            @csrf

            <div class="mb-3">
                <label>Cliente</label>
                <select name="IdCliente" class="form-control">
                    <option value="">Seleccione cliente</option>

                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->Id }}">
                            {{ $cliente->Nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <h5 class="mt-4">Productos</h5>

            <div id="productos-container">
                <div class="row mb-3 producto-row">
                    <div class="col-md-7">
                        <label>Producto</label>

                        <select name="productos[]" class="form-control">
                            <option value="">Seleccione producto</option>

                            @foreach($productos as $producto)
                                <option value="{{ $producto->Id }}">
                                    {{ $producto->Nombre }}
                                    - Stock: {{ $producto->Stock }}
                                    - Bs. {{ $producto->Precio }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Cantidad</label>

                        <input type="number"
                               name="cantidades[]"
                               class="form-control"
                               min="1">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button"
                                class="btn btn-danger btn-eliminar">
                            X
                        </button>
                    </div>
                </div>
            </div>

            <button type="button"
                    id="btn-agregar"
                    class="btn btn-primary mb-3">
                + Agregar producto
            </button>

            <br>

            <button type="submit" class="btn btn-success">
                Registrar Venta
            </button>

            <a href="/ventas" class="btn btn-secondary">
                Volver
            </a>
        </form>

    </div>
</div>

<script>
    document.getElementById('btn-agregar').addEventListener('click', function () {
        let container = document.getElementById('productos-container');
        let fila = document.querySelector('.producto-row');
        let nuevaFila = fila.cloneNode(true);

        nuevaFila.querySelector('select').value = '';
        nuevaFila.querySelector('input').value = '';

        container.appendChild(nuevaFila);
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-eliminar')) {
            let filas = document.querySelectorAll('.producto-row');

            if (filas.length > 1) {
                e.target.closest('.producto-row').remove();
            }
        }
    });
</script>

@endsection