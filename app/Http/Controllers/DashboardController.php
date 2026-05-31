<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Venta;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();

        $totalVentas = Venta::count();

      $stockBajo =
         Producto::where('Stock', '<=', 5)
                 ->count();

       $ingresos =
           Venta::sum('Total');

      return view(
          'dashboard.index',

         compact(
             'totalProductos',
             'totalVentas',
             'stockBajo',
              'ingresos'
            )
        );
    }
}
