<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
        'nombre' => $this->faker->words(2, true),
        'descripcion'=> $this->faker->sentence(10),
        'categoria' => $this->faker->randomElement(['comida', 'cereales', 'linea blanca', 'dulces', 'ropa']),
        'precio' => $this->faker->numberBetween(0, 100),
        'cantidad' => $this->faker->numberBetween(0, 100),
        ];
    }
}
