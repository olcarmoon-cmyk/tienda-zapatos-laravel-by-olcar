<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        $tipos = ['Zapatilla', 'Zapato', 'Bota', 'Sandalia', 'Tenis', 'Mocasin'];

        return [
            'Nombre' => fake()->randomElement($tipos).' '.fake()->word(),
            'Marca' => fake()->randomElement(['Nike', 'Adidas', 'Puma', 'Bata', 'Vizzano', 'Reebok', 'Converse']),
            'Talla' => fake()->numberBetween(34, 45),
            'Color' => fake()->safeColorName(),
            'Precio' => fake()->randomFloat(2, 80, 850),
            'Stock' => fake()->numberBetween(20, 120),
            'Imagen' => null,
            'IdCategoria' => Categoria::query()->inRandomOrder()->value('Id') ?? Categoria::factory(),
        ];
    }
}
