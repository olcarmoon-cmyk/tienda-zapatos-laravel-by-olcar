<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition(): array
    {
        return [
            'Nombre' => fake()->name(),
            'Telefono' => fake()->numerify('7#######'),
            'Correo' => fake()->optional(0.8)->safeEmail(),
        ];
    }
}
