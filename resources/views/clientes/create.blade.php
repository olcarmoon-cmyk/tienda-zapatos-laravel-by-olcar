@extends('layouts.app')

@section('contenido')

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Nuevo Cliente
    </div>

    <div class="card-body">
        <form action="/clientes" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nombre</label>
                <input type="text" name="Nombre" class="form-control">
            </div>

            <div class="mb-3">
                <label>Teléfono</label>
                <input type="text" name="Telefono" class="form-control">
            </div>

            <div class="mb-3">
                <label>Correo</label>
                <input type="email" name="Correo" class="form-control">
            </div>

            <button type="submit" class="btn btn-success">
                Guardar
            </button>
        </form>
    </div>
</div>

@endsection