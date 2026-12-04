<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const DEPARTAMENTOS = [
        1 => 'La Paz',
        2 => 'Santa Cruz',
        3 => 'Cochabamba',
        4 => 'Chuquisaca',
        5 => 'Oruro',
        6 => 'Potosí',
        7 => 'Tarija',
        8 => 'Beni',
        9 => 'Pando',
    ];

    private const ASIGNACIONES = [
        1 => [
            'nombre' => 'Colegio Departamental de La Paz',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 1,
        ],
        2 => [
            'nombre' => 'Colegio Departamental de Santa Cruz',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 2,
        ],
        3 => [
            'nombre' => 'Colegio Departamental de Cochabamba',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 3,
        ],
        4 => [
            'nombre' => 'Colegio Departamental de Oruro',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 5,
        ],
        5 => [
            'nombre' => 'Colegio Departamental de Potosí',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 6,
        ],
        6 => [
            'nombre' => 'Colegio Departamental de Pando',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 9,
        ],
        7 => [
            'nombre' => 'Colegio Departamental de Chuquisaca',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 4,
        ],
        8 => [
            'nombre' => 'Colegio Departamental de Tarija',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 7,
        ],
        9 => [
            'nombre' => 'Colegio Departamental de Beni',
            'tipo' => 'DEPARTAMENTAL',
            'padre_id' => null,
            'departamento_id' => 8,
        ],
        10 => [
            'nombre' => 'Colegio Regional de El Alto',
            'tipo' => 'REGIONAL',
            'padre_id' => null,
            'departamento_id' => 1,
        ],
        11 => [
            'nombre' => 'Colegio Regional de Tupiza',
            'tipo' => 'REGIONAL',
            'padre_id' => 5,
            'departamento_id' => 6,
        ],
        12 => [
            'nombre' => 'Colegio Regional de Camiri',
            'tipo' => 'REGIONAL',
            'padre_id' => 2,
            'departamento_id' => 2,
        ],
        13 => [
            'nombre' => 'Colegio Regional de Catavi',
            'tipo' => 'REGIONAL',
            'padre_id' => 5,
            'departamento_id' => 6,
        ],
        14 => [
            'nombre' => 'Colegio Regional de Yacuiba',
            'tipo' => 'REGIONAL',
            'padre_id' => 8,
            'departamento_id' => 7,
        ],
    ];

    public function up(): void
    {
        $this->validarAsignacionesExistentes();

        Schema::table('colegios', function (Blueprint $table) {
            $table->foreignId('departamento_id')
                ->nullable()
                ->index('colegios_departamento_id_index')
                ->constrained('departamentos')
                ->restrictOnDelete();
        });

        foreach (self::ASIGNACIONES as $colegioId => $asignacion) {
            DB::table('colegios')
                ->where('id', $colegioId)
                ->update([
                    'departamento_id' => $asignacion['departamento_id'],
                ]);
        }

        if (DB::table('colegios')->whereNull('departamento_id')->exists()) {
            throw new RuntimeException(
                'Hay colegios sin una asignación de departamento confirmada.'
            );
        }

        Schema::table('colegios', function (Blueprint $table) {
            $table->unsignedBigInteger('departamento_id')
                ->nullable(false)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('colegios', function (Blueprint $table) {
            $table->dropForeign(['departamento_id']);
            $table->dropIndex('colegios_departamento_id_index');
            $table->dropColumn('departamento_id');
        });
    }

    private function validarAsignacionesExistentes(): void
    {
        $colegios = DB::table('colegios')->orderBy('id')->get();

        foreach ($colegios as $colegio) {
            $asignacion = self::ASIGNACIONES[$colegio->id] ?? null;

            if (
                ! $asignacion
                || $colegio->nombre !== $asignacion['nombre']
                || $colegio->tipo !== $asignacion['tipo']
                || $colegio->colegio_padre_id != $asignacion['padre_id']
            ) {
                throw new RuntimeException(
                    "No hay una asignación confirmada para el colegio existente ID {$colegio->id} ({$colegio->nombre})."
                );
            }

            $nombreDepartamento = self::DEPARTAMENTOS[
                $asignacion['departamento_id']
            ] ?? null;
            $departamento = DB::table('departamentos')
                ->where('id', $asignacion['departamento_id'])
                ->value('nombre');

            if ($nombreDepartamento === null || $departamento !== $nombreDepartamento) {
                throw new RuntimeException(
                    "No se encontró el departamento confirmado para el colegio ID {$colegio->id}."
                );
            }
        }
    }
};
