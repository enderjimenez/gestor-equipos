<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EquipoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => $this->faker->randomElement(['Portátil Dell', 'Monitor LG 24"', 'Proyector Epson', 'Tablet Samsung', 'PC Escritorio HP']) . ' #' . $this->faker->numberBetween(1, 99),
            'codigo' => 'EQ-' . $this->faker->unique()->numerify('#####'),
            'serial' => strtoupper($this->faker->unique()->bothify('SN-????-####')),
            'ubicacion' => $this->faker->optional()->randomElement(['Sala Sistemas 1', 'Sala Sistemas 2', 'Laboratorio TIC', 'Auditorio']),
        ];
    }
}