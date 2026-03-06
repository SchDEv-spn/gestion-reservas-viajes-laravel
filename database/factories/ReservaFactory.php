<?php

namespace Database\Factories;

use App\Models\Destino;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reserva>
 */
class ReservaFactory extends Factory
{
    public function definition(): array
    {
        $fechaSalida = fake()->dateTimeBetween('+5 days', '+2 months');
        $fechaRegreso = (clone $fechaSalida)->modify('+' . fake()->numberBetween(3, 10) . ' days');

        return [
            'nombre_cliente' => fake()->firstName(),
            'apellido_cliente' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'telefono' => fake()->numerify('3#########'),
            'fecha_salida' => $fechaSalida->format('Y-m-d'),
            'fecha_regreso' => $fechaRegreso->format('Y-m-d'),
            'cantidad_personas' => fake()->numberBetween(1, 6),
            'metodo_pago' => fake()->randomElement([
                'tarjeta',
                'efectivo',
                'transferencia',
                'paypal',
            ]),
            'estado_reserva' => fake()->randomElement([
                'pendiente',
                'confirmada',
                'cancelada',
            ]),
            'destino_id' => Destino::inRandomOrder()->value('id') ?? Destino::factory(),
        ];
    }
}