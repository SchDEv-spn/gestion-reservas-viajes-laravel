<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Destino>
 */
class DestinoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre_destino' => fake()->randomElement([
                'Cartagena',
                'San Andrés',
                'Medellín',
                'Santa Marta',
                'Punta Cana',
                'Cancún',
                'Miami',
                'Madrid',
                'París',
                'Roma',
            ]),
            'pais' => fake()->randomElement([
                'Colombia',
                'República Dominicana',
                'México',
                'Estados Unidos',
                'España',
                'Francia',
                'Italia',
            ]),
            'precio_base' => fake()->numberBetween(300000, 3500000),
        ];
    }
}