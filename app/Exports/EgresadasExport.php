<?php

namespace App\Exports;

use App\Support\ExcelSafe;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EgresadasExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(
        private Builder $query
    ) {}

    public function query(): Builder
    {
        return $this->query
            ->with([
                'formaciones.universidad',
                'formaciones.departamento',
                'afiliado.colegio',
            ])
            ->orderBy('apellidos')
            ->orderBy('nombres');
    }

    public function headings(): array
    {
        return [
            'CI',
            'Nombres',
            'Apellidos',
            'Celular',
            'Estado de incorporación',
            'Registro departamental',
            'Matrícula profesional',
            'Colegio asignado',
            'Universidad',
            'Departamento de formación',
            'Carrera',
            'Fecha de egreso',
            'Estado de titulación',
            'Número de título',
        ];
    }

    public function map($egresada): array
    {
        $afiliado = $egresada->afiliado;
        $convertida = $afiliado !== null || $egresada->estado === 'AFILIADA';
        $formaciones = $egresada->formaciones;

        if ($formaciones->isEmpty()) {
            $formaciones = collect([null]);
        }

        return $formaciones
            ->map(fn ($formacion): array => [
                ExcelSafe::text($egresada->ci),
                ExcelSafe::text($egresada->nombres),
                ExcelSafe::text($egresada->apellidos),
                ExcelSafe::text($egresada->celular),
                ExcelSafe::text($convertida ? 'AFILIADA' : 'PENDIENTE'),
                ExcelSafe::text($afiliado?->registro_departamental),
                ExcelSafe::text($afiliado?->matricula_profesional),
                ExcelSafe::text($afiliado?->colegio?->nombre),
                ExcelSafe::text($formacion?->universidad?->nombre),
                ExcelSafe::text($formacion?->departamento?->nombre),
                ExcelSafe::text($formacion?->carrera),
                ExcelSafe::text($formacion?->fecha_egreso?->format('d/m/Y')),
                ExcelSafe::text($formacion?->estado_titulacion),
                ExcelSafe::text($formacion?->numero_titulo),
            ])
            ->all();
    }
}
