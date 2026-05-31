<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        return [
            'Nombre' => fake()->unique()->randomElement([
                'Deportivos',
                'Formales',
                'Casuales',
                'Botas',
                'Sandalias',
                'Tacones',
                'Escolares',
                'Running',
                'Outdoor',
                'Infantiles',
            ]),
        ];
    }
}
