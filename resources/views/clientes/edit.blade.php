@extends('layouts.app')

@section('contenido')

<div class="card shadow">

    <div class="card-header bg-warning">
        Editar Cliente
    </div>

    <div class="card-body">

        <form action="/clientes/{{ $cliente->Id }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Nombre</label>

                <input type="text"
                       name="Nombre"
                       class="form-control"
                       value="{{ $cliente->Nombre }}">

            </div>

            <div class="mb-3">

                <label>Teléfono</label>

                <input type="text"
                       name="Telefono"
                       class="form-control"
                       value="{{ $cliente->Telefono }}">

            </div>

            <div class="mb-3">

                <label>Correo</label>

                <input type="email"
                       name="Correo"
                       class="form-control"
                       value="{{ $cliente->Correo }}">

            </div>

            <button type="submit"
                    class="btn btn-success">

                Actualizar

            </button>

            <a href="/clientes"
               class="btn btn-secondary">

                Volver

            </a>

        </form>

    </div>

</div>

@endsection