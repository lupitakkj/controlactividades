<?php

namespace Tests\Feature;

use App\Http\Middleware\RegistrarAuditoria;
use App\Models\Pedido;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

final class ControlOperativoAuthorizationTest extends TestCase
{
    private const ABILITIES = [
        'control-operativo.ver', 'control-operativo.editar', 'control-operativo.cambiar-estado',
        'control-operativo.cancelar', 'control-operativo.actividades', 'control-operativo.ventas',
        'control-operativo.exportar', 'despiece.capturar',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'cos1_fixture',
            'database.connections' => [
                'cos1_fixture' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => ''],
            ],
        ]);
        DB::connection()->beforeExecuting(static function (): never {
            throw new \LogicException('Esta prueba no admite ejecutar SQL.');
        });
        $this->withoutMiddleware(RegistrarAuditoria::class);
    }

    public static function roles(): array
    {
        return [
            'admin' => [['Administrador'], '11101111'],
            'gerente' => [['Gerente Producción'], '11101001'],
            'supervisor' => [['Supervisor'], '11101101'],
            'gerencia ventas' => [['Gerencia Ventas'], '11000110'],
            'produccion' => [['Producción'], '11101001'],
            'calidad' => [['Calidad'], '10000000'],
            'operador' => [['Operador de producción'], '10001001'],
            'diseñador' => [['Diseñador'], '00000000'],
            'sin rol' => [[], '00000000'],
            'desconocido' => [['Ventas'], '00000000'],
            'precedencia supervisor' => [['Producción', 'Supervisor'], '11101101'],
            'precedencia admin' => [['Diseñador', 'Administrador'], '11101111'],
            'precedencia ventas' => [['Producción', 'Gerencia Ventas'], '11000110'],
            'guard distinto' => [[['Administrador', 'api']], '00000000'],
        ];
    }

    #[DataProvider('roles')]
    public function test_capacidades_se_resuelven_por_el_rol_de_mayor_precedencia(array $roles, string $expected): void
    {
        foreach ([$roles, array_reverse($roles)] as $assigned) {
            $gate = Gate::forUser($this->userWithRoles($assigned));
            foreach (self::ABILITIES as $i => $ability) {
                self::assertSame($expected[$i] === '1', $gate->allows($ability), $ability);
            }
        }
    }

    public function test_las_rutas_rechazan_acceso_directo_sin_capacidad(): void
    {
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\SubstituteBindings::class);
        $this->actingAs($this->userWithRoles(['Diseñador']));

        $routes = [
            'GET' => [''],
            'POST' => ['/exportar', '/1/actividad'],
            'PATCH' => [
                '/1/fecha-produccion', '/1/pedido-interno', '/1/comentario',
                '/actividad/1', '/actividad/1/eliminar', '/1/responsable', '/1/prioridad',
                '/1/abastecimiento', '/1/estado', '/1/resultado-entrega',
            ],
        ];
        foreach ($routes as $method => $suffixes) {
            foreach ($suffixes as $suffix) {
                $this->json($method, '/control-operativo'.$suffix)->assertForbidden();
            }
        }
        $this->postJson('/despiece/proceso')->assertForbidden();
    }

    public function test_operador_no_puede_modificar_campos_de_consulta_por_http(): void
    {
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\SubstituteBindings::class);
        $this->actingAs($this->userWithRoles(['Operador de producción']));

        foreach (['fecha-produccion', 'abastecimiento', 'resultado-entrega'] as $campo) {
            $this->patchJson('/control-operativo/1/'.$campo)->assertForbidden();
        }
    }

    public function test_cancelacion_y_surtido_se_rechazan_antes_de_abrir_una_transaccion(): void
    {
        app('router')->bind('pedido', fn () => new Pedido);
        DB::shouldReceive('transaction')->never();

        $this->actingAs($this->userWithRoles(['Administrador']))
            ->patchJson('/control-operativo/1/estado', ['estado_operativo' => 'Cancelado'])
            ->assertForbidden();

        $this->actingAs($this->userWithRoles(['Gerencia Ventas']))
            ->patchJson('/control-operativo/1/abastecimiento', [
                'abastecimiento' => 'entregado',
                'motivo' => 'Surtido completo',
            ])->assertForbidden();
    }

    public function test_capturar_e_importar_conservan_sus_capacidades_independientes(): void
    {
        $this->postJson('/despiece/proceso')->assertUnauthorized();

        $this->actingAs($this->userWithRoles(['Operador de producción']))
            ->postJson('/despiece/proceso')->assertUnprocessable();

        foreach (['Ventas', 'Gerencia Ventas'] as $role) {
            $user = \Mockery::mock(User::class)->makePartial();
            $user->shouldReceive('checkPermissionTo')->andReturn(false);
            $user->setRelation('roles', new Collection([new Role(['name' => $role, 'guard_name' => 'web'])]));
            $gate = Gate::forUser($user);
            self::assertTrue($gate->allows('ver importacion pedidos'));
            self::assertTrue($gate->allows('importar pedidos'));
        }
    }

    private function userWithRoles(array $names): User
    {
        $user = new User;
        $user->id = 1;
        $user->setRelation('roles', new Collection(array_map(function ($entry) {
            [$name, $guard] = is_array($entry) ? $entry : [$entry, 'web'];
            return (new Role(['name' => $name, 'guard_name' => $guard]))->setRelation('permissions', new Collection);
        }, $names)));
        $user->setRelation('permissions', new Collection);

        return $user;
    }
}
