<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetalleVenta>
 */
class DetalleVentaFactory extends Factory
{
    protected $model = DetalleVenta::class;

    public function definition(): array
    {
        $producto = Producto::query()->inRandomOrder()->first() ?? Producto::factory()->create();
        $cantidad = fake()->numberBetween(1, 4);
        $precio = $producto->Precio;

        return [
            'IdVenta' => Venta::query()->inRandomOrder()->value('Id') ?? Venta::factory(),
            'IdProducto' => $producto->Id,
            'Cantidad' => $cantidad,
            'Precio' => $precio,
            'SubTotal' => $precio * $cantidad,
        ];
    }
}
