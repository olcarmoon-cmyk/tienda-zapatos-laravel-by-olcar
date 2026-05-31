@extends('layouts.app')

@section('contenido')

<h1 class="mb-4">Clientes</h1>

<a href="/clientes/create" class="btn btn-primary mb-3">
    Nuevo Cliente
</a>

<table class="table table-bordered table-hover bg-white">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($clientes as $cliente)
        <tr>
            <td>{{ $cliente->Id }}</td>
            <td>{{ $cliente->Nombre }}</td>
            <td>{{ $cliente->Telefono }}</td>
            <td>{{ $cliente->Correo }}</td>
            <td>
                <a href="/clientes/{{ $cliente->Id }}/edit"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="/clientes/{{ $cliente->Id }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger btn-sm">
                        Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $clientes->links() }}

@endsection