<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VentaSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::pluck('Id');
        $usuarios = User::pluck('id');

        DB::transaction(function () use ($clientes, $usuarios) {
            for ($i = 0; $i < 80; $i++) {
                $venta = Venta::create([
                    'Fecha' => fake()->dateTimeBetween('-6 months', 'now'),
                    'IdCliente' => $clientes->random(),
                    'IdUsuario' => $usuarios->random(),
                    'Total' => 0,
                ]);

                $total = 0;
                $productos = Producto::query()
                    ->where('Stock', '>', 0)
                    ->inRandomOrder()
                    ->limit(fake()->numberBetween(2, 5))
                    ->get();

                foreach ($productos as $producto) {
                    $cantidad = min(fake()->numberBetween(1, 3), $producto->Stock);
                    $subtotal = $producto->Precio * $cantidad;

                    DetalleVenta::create([
                        'IdVenta' => $venta->Id,
                        'IdProducto' => $producto->Id,
                        'Cantidad' => $cantidad,
                        'Precio' => $producto->Precio,
                        'SubTotal' => $subtotal,
                    ]);

                    $producto->decrement('Stock', $cantidad);
                    $total += $subtotal;
                }

                $venta->update(['Total' => $total]);
            }
        });
    }
}
