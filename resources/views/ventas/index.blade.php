@extends('layouts.app')

@section('contenido')

<h1>Ventas</h1>

<a href="/ventas/create" class="btn btn-success mb-3">
    Nueva Venta
</a>


<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Vendedor</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($ventas as $venta)
        <tr>
            <td>{{ $venta->Id }}</td>
            <td>{{ $venta->Fecha }}</td>
            <td>{{ optional($venta->cliente)->Nombre }}</td>
            <td>{{ optional($venta->usuario)->name }}</td>
            <td>{{ $venta->Total }}</td>
            <td>
                <a href="/ventas/{{ $venta->Id }}" class="btn btn-info btn-sm">
            Ver
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $ventas->links() }}

@endsection