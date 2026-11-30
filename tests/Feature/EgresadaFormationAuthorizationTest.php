<?php

namespace Tests\Feature;

use App\Models\Colegio;
use App\Models\Departamento;
use App\Models\Egresada;
use App\Models\EgresadaFormacion;
use App\Models\Universidad;
use App\Models\Usuario;
use Illuminate\Support\Str;
use Tests\Concerns\BuildsDomainRecords;
use Tests\TestCase;

class EgresadaFormationAuthorizationTest extends TestCase
{
    use BuildsDomainRecords;

    public function test_superadmin_can_register_a_formation_in_any_department(): void
    {
        $laPaz = $this->createDepartamento('La Paz');
        $tarija = $this->createDepartamento('Tarija');
        $colegio = $this->createColegio($laPaz, 'Colegio de La Paz');
        $superAdmin = $this->createUser('SUPER ADMIN', $colegio);
        $universidad = $this->createUniversidad();

        $this->actingAs($superAdmin)
            ->postJson(route('egresadas.store'), $this->datosEgresada(
                $universidad,
                $tarija
            ))
            ->assertCreated();

        $this->assertDatabaseHas('egresada_formacion', [
            'departamento_id' => $tarija->id,
            'carrera' => 'Enfermería',
        ]);

        $formacion = EgresadaFormacion::query()->firstOrFail();
        $egresada = $formacion->egresada;
        $datosActualizacion = $this->datosEgresada(
            $universidad,
            $tarija
        );
        $datosActualizacion['formaciones'][0]['id'] = $formacion->id;
        $datosActualizacion['formaciones'][0]['carrera'] = 'Obstetricia';

        $this->actingAs($superAdmin)
            ->putJson(route('egresadas.update', $egresada), $datosActualizacion)
            ->assertOk();

        $this->assertDatabaseHas('egresada_formacion', [
            'id' => $formacion->id,
            'departamento_id' => $tarija->id,
            'carrera' => 'Obstetricia',
        ]);
    }

    public function test_user_and_admin_inherit_the_department_of_their_regional_college(): void
    {
        $laPaz = $this->createDepartamento('La Paz');
        $regional = $this->createColegio(
            $laPaz,
            'Colegio Regional de El Alto',
            'REGIONAL'
        );
        $usuario = $this->createUser('USUARIO', $regional);
        $admin = $this->createUser('ADMIN', $regional);
        $universidad = $this->createUniversidad();

        $this->actingAs($usuario)
            ->postJson(route('egresadas.store'), $this->datosEgresada(
                $universidad,
                $laPaz,
                '111001'
            ))
            ->assertCreated();

        $this->actingAs($admin)
            ->postJson(route('egresadas.store'), $this->datosEgresada(
                $universidad,
                $laPaz,
                '111002'
            ))
            ->assertCreated();

        $formacion = EgresadaFormacion::query()
            ->whereHas('egresada', fn ($query) => $query->where('ci', '111001'))
            ->firstOrFail();
        $datosActualizacion = $this->datosEgresada(
            $universidad,
            $laPaz,
            '111001'
        );
        $datosActualizacion['formaciones'][0]['id'] = $formacion->id;
        $datosActualizacion['formaciones'][0]['carrera'] = 'Obstetricia';

        $this->actingAs($usuario)
            ->putJson(
                route('egresadas.update', $formacion->egresada),
                $datosActualizacion
            )
            ->assertOk();

        $this->assertSame(
            (int) $laPaz->id,
            (int) $regional->fresh()->departamento_id
        );
        $this->assertTrue($laPaz->colegios->contains('id', $regional->id));
        $this->assertDatabaseHas('egresada_formacion', [
            'id' => $formacion->id,
            'departamento_id' => $laPaz->id,
            'carrera' => 'Obstetricia',
        ]);
        $this->assertDatabaseCount('egresada_formacion', 2);
    }

    public function test_santa_cruz_user_cannot_create_or_change_a_formation_to_la_paz(): void
    {
        $laPaz = $this->createDepartamento('La Paz');
        $santaCruz = $this->createDepartamento('Santa Cruz');
        $colegio = $this->createColegio($santaCruz, 'Colegio de Santa Cruz');
        $usuario = $this->createUser('USUARIO', $colegio);
        $universidad = $this->createUniversidad();

        $this->actingAs($usuario)
            ->postJson(route('egresadas.store'), $this->datosEgresada(
                $universidad,
                $laPaz,
                '222001'
            ))
            ->assertForbidden();

        $egresada = Egresada::query()->create([
            'ci' => '222002',
            'nombres' => 'Nombre de prueba',
            'apellidos' => 'Apellido de prueba',
            'registrado_por' => $usuario->id,
        ]);
        $formacion = EgresadaFormacion::query()->create([
            'egresada_id' => $egresada->id,
            'universidad_id' => $universidad->id,
            'departamento_id' => $santaCruz->id,
            'carrera' => 'Enfermería',
            'registrado_por' => $usuario->id,
        ]);
        $datosActualizacion = $this->datosEgresada(
            $universidad,
            $laPaz,
            '222002'
        );
        $datosActualizacion['formaciones'][0]['id'] = $formacion->id;

        $this->actingAs($usuario)
            ->putJson(route('egresadas.update', $egresada), $datosActualizacion)
            ->assertForbidden();

        $this->assertDatabaseHas('egresada_formacion', [
            'id' => $formacion->id,
            'departamento_id' => $santaCruz->id,
            'carrera' => 'Enfermería',
        ]);
        $this->assertDatabaseCount('egresadas', 1);
    }

    public function test_all_authorized_roles_can_read_the_national_registry_and_universities(): void
    {
        $laPaz = $this->createDepartamento('La Paz');
        $santaCruz = $this->createDepartamento('Santa Cruz');
        $colegioLaPaz = $this->createColegio($laPaz, 'Colegio de La Paz');
        $colegioSantaCruz = $this->createColegio(
            $santaCruz,
            'Colegio de Santa Cruz'
        );
        $superAdmin = $this->createUser('SUPER ADMIN', $colegioLaPaz);
        $admin = $this->createUser('ADMIN', $colegioSantaCruz);
        $usuario = $this->createUser('USUARIO', $colegioSantaCruz);
        $this->createEgresada($superAdmin, '333001', 'Registro La Paz');
        $this->createEgresada($admin, '333002', 'Registro Santa Cruz');
        $universidad = $this->createUniversidad();

        foreach ([$superAdmin, $admin, $usuario] as $actor) {
            $this->actingAs($actor)
                ->getJson(route('egresadas.index'))
                ->assertOk()
                ->assertJsonCount(2, 'data');

            $this->actingAs($actor)
                ->getJson(route('universidades.index'))
                ->assertOk()
                ->assertJsonFragment(['id' => $universidad->id]);
        }
    }

    private function createDepartamento(string $nombre): Departamento
    {
        return Departamento::query()->create([
            'codigo' => Str::upper(Str::random(8)),
            'nombre' => $nombre.' '.Str::upper(Str::random(5)),
        ]);
    }

    private function createColegio(
        Departamento $departamento,
        string $nombre,
        string $tipo = 'DEPARTAMENTAL'
    ): Colegio {
        return Colegio::query()->create([
            'nombre' => $nombre,
            'codigo' => Str::upper(Str::random(8)),
            'tipo' => $tipo,
            'departamento_id' => $departamento->id,
            'estado' => 'ACTIVO',
        ]);
    }

    private function createUniversidad(): Universidad
    {
        return Universidad::query()->create([
            'nombre' => 'Universidad '.Str::upper(Str::random(8)),
            'tipo' => 'PUBLICA',
        ]);
    }

    private function datosEgresada(
        Universidad $universidad,
        Departamento $departamento,
        string $ci = '111000'
    ): array {
        return [
            'ci' => $ci,
            'nombres' => 'Nombre de prueba',
            'apellidos' => 'Apellido de prueba',
            'formaciones' => [[
                'universidad_id' => $universidad->id,
                'departamento_id' => $departamento->id,
                'carrera' => 'Enfermería',
                'estado_titulacion' => 'EGRESADA',
            ]],
        ];
    }

    private function createEgresada(
        Usuario $usuario,
        string $ci,
        string $nombres
    ): Egresada {
        return Egresada::query()->create([
            'ci' => $ci,
            'nombres' => $nombres,
            'apellidos' => 'Apellido de prueba',
            'registrado_por' => $usuario->id,
        ]);
    }
}
