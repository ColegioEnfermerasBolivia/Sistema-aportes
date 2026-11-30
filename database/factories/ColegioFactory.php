<?php

namespace Database\Factories;

use App\Models\Colegio;
use App\Models\Departamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Colegio>
 */
class ColegioFactory extends Factory
{
    protected $model = Colegio::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->city(),
            'codigo' => fake()->unique()->bothify('??##'),
            'tipo' => 'REGIONAL',
            'departamento_id' => fn () => Departamento::query()->firstOrCreate(
                ['codigo' => 'TST'],
                ['nombre' => 'Departamento de prueba']
            )->id,
            'colegio_padre_id' => null,
            'estado' => 'ACTIVO',
        ];
    }

    public function departamental(): static
    {
        return $this->state(fn () => ['tipo' => 'DEPARTAMENTAL']);
    }
}
