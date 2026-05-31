<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVentaRequest;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function create()
    {
        $productos = Producto::all();
        $clientes = Cliente::all();

        return view('ventas.create', compact('productos', 'clientes'));
    }
    public function show($id)
    {
        $venta = Venta::with([
            'cliente',
            'usuario',
            'detalles.producto'
        ])->findOrFail($id);

          return view('ventas.show', compact('venta'));
    }

    public function index()
    {
        $ventas = Venta::with(['cliente', 'usuario'])
            ->orderBy('Id', 'desc')
            ->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function store(StoreVentaRequest $request)
    {
        $total = 0;
        $detalles = [];

        foreach ($request->productos as $index => $idProducto) {
            $cantidad = $request->cantidades[$index];

            if ($idProducto == null || $cantidad == null) {
                continue;
            }

            $producto = Producto::find($idProducto);

            if (!$producto) {
                return back()
                    ->withErrors(['Producto no encontrado'])
                    ->withInput();
            }

            if ($cantidad <= 0) {
                return back()
                    ->withErrors(['La cantidad debe ser mayor a 0'])
                    ->withInput();
            }

            if ($cantidad > $producto->Stock) {
                return back()
                    ->withErrors([
                        'Cantidad' => 'Stock insuficiente para: ' . $producto->Nombre
                    ])
                    ->withInput();
            }

            $subtotal = $producto->Precio * $cantidad;
            $total += $subtotal;

            $detalles[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
                'precio' => $producto->Precio,
                'subtotal' => $subtotal
            ];
        }

        if (count($detalles) == 0) {
            return back()
                ->withErrors(['Debe seleccionar al menos un producto'])
                ->withInput();
        }

        DB::transaction(function () use ($request, $total, $detalles) {
            $venta = Venta::create([
                'Fecha' => now(),
                'IdCliente' => $request->IdCliente,
                'IdUsuario' => auth()->id(),
                'Total' => $total
            ]);

            foreach ($detalles as $detalle) {
                DetalleVenta::create([
                    'IdVenta' => $venta->Id,
                    'IdProducto' => $detalle['producto']->Id,
                    'Cantidad' => $detalle['cantidad'],
                    'Precio' => $detalle['precio'],
                    'SubTotal' => $detalle['subtotal']
                ]);

                $detalle['producto']->Stock =
                    $detalle['producto']->Stock - $detalle['cantidad'];
                $detalle['producto']->save();
            }
        });

        return redirect('/ventas');
    }
}
