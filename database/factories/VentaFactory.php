<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venta>
 */
class VentaFactory extends Factory
{
    protected $model = Venta::class;

    public function definition(): array
    {
        return [
            'Fecha' => fake()->dateTimeBetween('-6 months', 'now'),
            'IdCliente' => Cliente::query()->inRandomOrder()->value('Id') ?? Cliente::factory(),
            'IdUsuario' => User::query()->inRandomOrder()->value('id') ?? User::factory(),
            'Total' => 0,
        ];
    }
}
