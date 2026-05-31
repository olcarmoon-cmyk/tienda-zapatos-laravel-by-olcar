<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;

class ProductoController extends Controller
{
    public function index()
    {
        return ProductoResource::collection(
            Producto::with('categoria')->orderBy('Id', 'desc')->paginate(15)
        );
    }

    public function show(int $id): ProductoResource
    {
        return new ProductoResource(
            Producto::with('categoria')->findOrFail($id)
        );
    }

    public function store(StoreProductoRequest $request): JsonResponse
    {
        $datos = $request->validated();

        if ($request->hasFile('Imagen')) {
            $datos['Imagen'] = $request->file('Imagen')->store('productos', 'public');
        }

        $producto = Producto::create($datos);

        return (new ProductoResource($producto->load('categoria')))
            ->response()
            ->setStatusCode(201);
    }
}
