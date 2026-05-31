@extends('layouts.app')

@section('contenido')

<h1 class="mb-4">
    Dashboard
</h1>

<div class="row">

    <div class="col-md-3">

        <div class="card text-white bg-primary mb-3">

            <div class="card-body">

                <h5>Total Productos</h5>

                <h2>
                    {{ $totalProductos }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-white bg-success mb-3">

            <div class="card-body">

                <h5>Total Ventas</h5>

                <h2>
                    {{ $totalVentas }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-white bg-danger mb-3">

            <div class="card-body">

                <h5>Stock Bajo</h5>

                <h2>
                    {{ $stockBajo }}
                </h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card text-white bg-dark mb-3">

            <div class="card-body">

                <h5>Ingresos</h5>

                <h2>
                    Bs. {{ $ingresos }}
                </h2>

            </div>

        </div>

    </div>

</div>

@endsection