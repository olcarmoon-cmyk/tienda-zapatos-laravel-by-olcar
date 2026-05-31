<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VentaResource;
use App\Models\Venta;

class VentaController extends Controller
{
    public function index()
    {
        return VentaResource::collection(
            Venta::with(['cliente', 'usuario'])
                ->orderBy('Id', 'desc')
                ->paginate(15)
        );
    }

    public function show(int $id): VentaResource
    {
        return new VentaResource(
            Venta::with(['cliente', 'usuario', 'detalles.producto.categoria'])
                ->findOrFail($id)
        );
    }
}
