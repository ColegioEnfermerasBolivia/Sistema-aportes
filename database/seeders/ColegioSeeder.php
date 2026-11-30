<?php

namespace Database\Seeders;

use App\Models\Colegio;
use Illuminate\Database\Seeder;

class ColegioSeeder extends Seeder
{
    public function run(): void
    {
        Colegio::insert([
            [
                'id' => 1,
                'nombre' => 'Colegio Departamental de La Paz',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 1,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 2,
                'nombre' => 'Colegio Departamental de Santa Cruz',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 2,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 3,
                'nombre' => 'Colegio Departamental de Cochabamba',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 3,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 4,
                'nombre' => 'Colegio Departamental de Oruro',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 5,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 5,
                'nombre' => 'Colegio Departamental de Potosí',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 6,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 6,
                'nombre' => 'Colegio Departamental de Pando',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 9,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 7,
                'nombre' => 'Colegio Departamental de Chuquisaca',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 4,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 8,
                'nombre' => 'Colegio Departamental de Tarija',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 7,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 9,
                'nombre' => 'Colegio Departamental de Beni',
                'tipo' => 'DEPARTAMENTAL',
                'departamento_id' => 8,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 10,
                'nombre' => 'Colegio Regional de El Alto',
                'tipo' => 'REGIONAL',
                'departamento_id' => 1,
                'colegio_padre_id' => null,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 12,
                'nombre' => 'Colegio Regional de Camiri',
                'tipo' => 'REGIONAL',
                'departamento_id' => 2,
                'colegio_padre_id' => 2,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 13,
                'nombre' => 'Colegio Regional de Catavi',
                'tipo' => 'REGIONAL',
                'departamento_id' => 6,
                'colegio_padre_id' => 5,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 11,
                'nombre' => 'Colegio Regional de Tupiza',
                'tipo' => 'REGIONAL',
                'departamento_id' => 6,
                'colegio_padre_id' => 5,
                'estado' => 'ACTIVO',
            ],
            [
                'id' => 14,
                'nombre' => 'Colegio Regional de Yacuiba',
                'tipo' => 'REGIONAL',
                'departamento_id' => 7,
                'colegio_padre_id' => 8,
                'estado' => 'ACTIVO',
            ],
        ]);
    }
}
