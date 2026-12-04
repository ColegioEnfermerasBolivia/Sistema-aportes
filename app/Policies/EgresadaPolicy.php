<?php

namespace App\Policies;

use App\Models\Colegio;
use App\Models\Egresada;
use App\Models\EgresadaFormacion;
use App\Models\Usuario;

class EgresadaPolicy
{
    private const ROLES_LECTURA = [
        'SUPER ADMIN',
        'ADMIN',
        'USUARIO',
    ];

    public function viewAny(Usuario $usuario): bool
    {
        return in_array($usuario->rol?->nombre, self::ROLES_LECTURA, true);
    }

    public function view(Usuario $usuario, Egresada $egresada): bool
    {
        return $this->viewAny($usuario);
    }

    public function create(Usuario $usuario): bool
    {
        return $this->viewAny($usuario);
    }

    public function update(Usuario $usuario, Egresada $egresada): bool
    {
        if ($egresada->estaConvertida()) {
            return false;
        }

        if (in_array($usuario->rol?->nombre, ['SUPER ADMIN', 'ADMIN'], true)) {
            return true;
        }

        return $usuario->rol?->nombre === 'USUARIO'
            && $this->usuarioPerteneceAEgresada($usuario, $egresada);
    }

    public function convert(Usuario $usuario, Egresada $egresada): bool
    {
        if ($egresada->estaConvertida()) {
            return false;
        }

        if (in_array($usuario->rol?->nombre, ['SUPER ADMIN', 'ADMIN'], true)) {
            return true;
        }

        return $usuario->rol?->nombre === 'USUARIO'
            && $this->usuarioPerteneceAEgresada($usuario, $egresada);
    }

    public function convertToCollege(
        Usuario $usuario,
        Egresada $egresada,
        int $colegioId
    ): bool {
        if ($egresada->estaConvertida()) {
            return false;
        }

        if ($usuario->rol?->nombre === 'USUARIO') {
            return $usuario->colegio_id !== null
                && (int) $usuario->colegio_id === $colegioId
                && $usuario->colegio?->estado === 'ACTIVO';
        }

        return in_array($usuario->rol?->nombre, [
            'ADMIN',
            'SUPER ADMIN',
        ], true)
            && Colegio::query()
                ->whereKey($colegioId)
                ->where('estado', 'ACTIVO')
                ->exists();
    }

    public function import(Usuario $usuario): bool
    {
        return $usuario->rol?->nombre === 'SUPER ADMIN';
    }

    public function createFormation(
        Usuario $usuario,
        int $departamentoId
    ): bool {
        if ($usuario->rol?->nombre === 'SUPER ADMIN') {
            return true;
        }

        if (! in_array($usuario->rol?->nombre, ['ADMIN', 'USUARIO'], true)) {
            return false;
        }

        return $this->usuarioPerteneceAlDepartamento(
            $usuario,
            $departamentoId
        );
    }

    public function updateFormation(
        Usuario $usuario,
        EgresadaFormacion $formacion
    ): bool {
        return $this->createFormation(
            $usuario,
            (int) $formacion->departamento_id
        );
    }

    private function usuarioPerteneceAlDepartamento(
        Usuario $usuario,
        int $departamentoId
    ): bool {
        if ($usuario->colegio_id === null) {
            return false;
        }

        $departamentoAutorizado = $usuario->colegio?->departamento_id;

        return $departamentoAutorizado !== null
            && (int) $departamentoAutorizado === $departamentoId;
    }

    private function usuarioPerteneceAEgresada(
        Usuario $usuario,
        Egresada $egresada
    ): bool {
        if (! $egresada->exists || $usuario->colegio_id === null) {
            return false;
        }

        $departamentoId = $usuario->colegio?->departamento_id;

        if ($departamentoId === null) {
            return false;
        }

        return $egresada->formaciones()
            ->where('departamento_id', (int) $departamentoId)
            ->exists();
    }
}
