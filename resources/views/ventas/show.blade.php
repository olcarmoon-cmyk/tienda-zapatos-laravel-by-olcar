@extends('layouts.app')

@section('contenido')

<h1>Detalle de Venta #{{ $venta->Id }}</h1>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Fecha:</strong> {{ $venta->Fecha }}</p>
        <p><strong>Cliente:</strong> {{ optional($venta->cliente)->Nombre ?? 'Sin cliente' }}</p>
        <p><strong>Vendedor:</strong> {{ optional($venta->usuario)->name ?? 'Sin usuario' }}</p>
        <p><strong>Total:</strong> Bs. {{ $venta->Total }}</p>
    </div>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-dark">
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Subtotal</th>
        </tr>
    </thead>

    <tbody>
        @foreach($venta->detalles as $detalle)
        <tr>
            <td>{{ optional($detalle->producto)->Nombre ?? 'Producto eliminado' }}</td>
            <td>{{ $detalle->Cantidad }}</td>
            <td>Bs. {{ $detalle->Precio }}</td>
            <td>Bs. {{ $detalle->SubTotal }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="/ventas" class="btn btn-secondary">
    Volver
</a>

@endsection