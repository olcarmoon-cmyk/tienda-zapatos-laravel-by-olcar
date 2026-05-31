<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use Illuminate\Http\Request;

use App\Models\Producto;
use App\Models\Categoria;

class ProductoController extends Controller
{
    // LISTAR + BUSCAR + PAGINAR
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $productos = Producto::where(
                'Nombre',
                'like',
                "%$buscar%"
            )
            ->orWhere(
                'Marca',
                'like',
                "%$buscar%"
            )
            ->paginate(5);

        return view(
            'productos.index',
            compact(
                'productos',
                'buscar'
            )
        );
    }

    // FORMULARIO CREAR
    public function create()
    {
        if(auth()->user()->role != 'admin') {
         abort(403);
        }
        $categorias = Categoria::all();

        return view(
            'productos.create',
            compact('categorias')
        );
    }

    // GUARDAR
    public function store(StoreProductoRequest $request)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $datos = $request->validated();
        $rutaImagen = null;
    

        if ($request->hasFile('Imagen')) {
            $rutaImagen = $request->file('Imagen')
                                 ->store('productos', 'public');
        }

        $datos['Imagen'] = $rutaImagen;

        Producto::create($datos);

     return redirect('/productos');
    }

    // FORMULARIO EDITAR
    public function edit($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $producto = Producto::find($id);

        $categorias = Categoria::all();

        return view(
            'productos.edit',
            compact(
                'producto',
                'categorias'
            )
        );
    }

    // ACTUALIZAR
    public function update(
        UpdateProductoRequest $request,
        $id
    )
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $producto = Producto::findOrFail($id);
        $datos = $request->validated();

        if ($request->hasFile('Imagen')) {
            $datos['Imagen'] = $request->file('Imagen')
                ->store('productos', 'public');
        } else {
            unset($datos['Imagen']);
        }

       $producto->update($datos);

     return redirect('/productos');
    }

    // ELIMINAR
    public function destroy($id)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $producto = Producto::findOrFail($id);
        $producto->delete();
        return redirect('/productos');
    }
}
