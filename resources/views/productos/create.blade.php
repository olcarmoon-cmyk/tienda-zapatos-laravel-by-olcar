@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold">Nuevo Producto</h1>

    <a href="/productos" class="btn btn-secondary">
        Volver
    </a>
</div>

<div class="card shadow-sm">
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

        <form action="/productos"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nombre</label>
                    <input type="text" name="Nombre" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Marca</label>
                    <input type="text" name="Marca" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Talla</label>
                    <input type="number" name="Talla" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Color</label>
                    <input type="text" name="Color" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Categoría</label>
                    <select name="IdCategoria" class="form-control">
                        <option value="">Seleccione categoría</option>

                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->Id }}">
                                {{ $categoria->Nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Precio</label>
                    <input type="number" step="0.01" name="Precio" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Stock</label>
                    <input type="number" name="Stock" class="form-control">
                </div>

                <div class="col-md-12 mb-3">
                    <label>Imagen</label>
                    <input type="file" name="Imagen" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-success">
                Guardar Producto
            </button>

        </form>

    </div>
</div>

@endsection