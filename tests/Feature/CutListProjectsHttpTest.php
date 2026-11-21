<?php
namespace Tests\Feature;

use App\Http\Middleware\RegistrarAuditoria;
use App\Models\User;
use App\Services\CutListProjectService;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

final class CutListProjectsHttpTest extends TestCase
{
    protected function setUp(): void
    {
        // Incluso antes de bootstrap, cualquier conexión accidental tiene driver inexistente.
        putenv('APP_ENV=testing'); $_ENV['APP_ENV']='testing'; $_SERVER['APP_ENV']='testing';
        putenv('DB_CONNECTION=clp1_blocked'); $_ENV['DB_CONNECTION']='clp1_blocked'; $_SERVER['DB_CONNECTION']='clp1_blocked';
        parent::setUp();
        config(['database.default'=>'clp1_blocked','database.connections'=>['clp1_blocked'=>['driver'=>'sqlite','database'=>':memory:','prefix'=>'']], 'session.driver'=>'array','cache.default'=>'array']);
        DB::connection()->beforeExecuting(static function (): never { throw new \LogicException('CL-P1 HTTP: SQL prohibido en estas pruebas.'); });
        // La navegación consulta @can: catálogo de permisos vacío y sintético,
        // exclusivamente en memoria; no desactiva autorización ni middleware.
        config(['permission.cache.store'=>'array']);
        $this->app->make(\Spatie\Permission\PermissionRegistrar::class)->initializeCache();
        \Illuminate\Support\Facades\Cache::store('array')->put(config('permission.cache.key'), ['alias'=>[], 'permissions'=>[], 'roles'=>[]]);
        $this->withoutMiddleware(RegistrarAuditoria::class);
    }

    private function actor(): User
    {
        // Rol autorizado solo en memoria: mantiene el middleware real activo
        // sin consultar tablas de Spatie ni depender de una base existente.
        $role = new \Spatie\Permission\Models\Role;
        $role->forceFill(['id'=>99001,'name'=>'Producción','guard_name'=>'web']);
        $role->setRelation('permissions',new \Illuminate\Database\Eloquent\Collection);
        $user=new User;
        $user->forceFill(['id'=>101,'name'=>'Usuario sintético']);
        $user->setRelation('roles',new \Illuminate\Database\Eloquent\Collection([$role]));
        $user->setRelation('permissions',new \Illuminate\Database\Eloquent\Collection);
        return $user;
    }

    private function payload(): array
    {
        return ['nombre'=>'Proyecto sintético','configuracion'=>['kerf'=>.3,'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>true],'piezas'=>[],'hojas'=>[]];
    }

    public function test_guest_cannot_access_any_project_action(): void
    {
        $this->getJson('/cutlist')->assertUnauthorized();
        $this->getJson('/cutlist/proyectos')->assertUnauthorized();
        $this->getJson('/cutlist/proyectos/1')->assertUnauthorized();
        $this->postJson('/cutlist/proyectos',$this->payload())->assertUnauthorized();
        $this->putJson('/cutlist/proyectos/1',$this->payload()+['version'=>1])->assertUnauthorized();
        $this->postJson('/cutlist/proyectos/optimizar',$this->payload())->assertUnauthorized();
        $this->postJson('/cutlist/proyectos/importar-legado',[])->assertUnauthorized();
    }

    public function test_old_global_endpoints_are_not_exposed(): void
    {
        foreach (['/api/piezas','/api/piezas/1','/api/hojas','/api/hojas/1'] as $path) {
            $this->getJson($path)->assertNotFound();
            $this->postJson($path,[])->assertNotFound();
            $this->putJson($path,[])->assertNotFound();
            $this->deleteJson($path)->assertNotFound();
        }
        $this->postJson('/api/cutlist/optimizar',[])->assertNotFound();
        $this->getJson('/api/materiales')->assertUnauthorized();
    }

    public function test_authenticated_list_passes_session_user_to_service_and_is_not_cached(): void
    {
        $service=Mockery::mock(CutListProjectService::class);
        $service->shouldReceive('list')->once()->with(Mockery::on(fn($user)=>$user->id===101),'')->andReturn([]);
        $this->app->instance(CutListProjectService::class,$service);
        $this->actingAs($this->actor())->getJson('/cutlist/proyectos')->assertOk()->assertJsonPath('data',[])->assertHeader('Cache-Control','no-store, private');
    }

    public function test_missing_schema_is_explicit_503_without_sql_details(): void
    {
        $error=new \PDOException('Sensitive connection details must not leak'); $error->errorInfo=['42S02',1146,'missing'];
        $service=Mockery::mock(CutListProjectService::class);
        $service->shouldReceive('list')->andThrow(new QueryException('clp1_blocked','select sensitive',[],$error));
        $this->app->instance(CutListProjectService::class,$service);
        $response=$this->actingAs($this->actor())->getJson('/cutlist/proyectos')->assertStatus(503)->assertJsonPath('code','cutlist_project_schema_pending');
        self::assertStringNotContainsString('sensitive',strtolower($response->getContent()));
    }

    public function test_owner_from_client_is_rejected_before_storage(): void
    {
        $service=Mockery::mock(CutListProjectService::class)->makePartial();
        $service->shouldNotReceive('create');
        $this->app->instance(CutListProjectService::class,$service);
        $this->actingAs($this->actor())->postJson('/cutlist/proyectos',$this->payload()+['usuario_id'=>202])->assertUnprocessable()->assertJsonValidationErrors('usuario_id');
    }

    public function test_draft_optimization_runs_without_database_or_project_tables(): void
    {
        $this->actingAs($this->actor())->postJson('/cutlist/proyectos/optimizar',$this->payload())->assertOk()->assertJsonPath('success',true)->assertJsonPath('resultado.colocacion.colocadas',[]);
    }

    public function test_authenticated_view_compiles_without_accessing_real_database(): void
    {
        $this->actingAs($this->actor())->get('/cutlist')->assertOk()
            ->assertSee('cutlist-project-save',false)->assertSee('csrf-token',false);
    }

    public function test_legacy_copy_is_denied_to_non_admin_before_any_query(): void
    {
        $user=$this->actor();
        $user->setRelation('roles',new \Illuminate\Database\Eloquent\Collection);
        $this->actingAs($user)->postJson('/cutlist/proyectos/importar-legado',[])->assertForbidden();
    }

    public function test_project_routes_have_auth_and_web_csrf_stack(): void
    {
        foreach ($this->app['router']->getRoutes() as $route) {
            if ($route->getName() && str_starts_with($route->getName(),'cutlist.')) {
                self::assertContains('auth',$route->gatherMiddleware());
                self::assertContains('web',$route->gatherMiddleware());
            }
        }
    }

    public function test_real_csrf_check_rejects_missing_token_and_accepts_session_token(): void
    {
        $this->app->bind(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, function ($app) {
            return new class($app, $app['encrypter']) extends \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken {
                protected function runningUnitTests(): bool { return false; }
            };
        });
        $service=Mockery::mock(CutListProjectService::class)->makePartial();
        $service->shouldReceive('create')->once()->andReturn(['id'=>1,'version'=>1,'usuario_id'=>101]);
        $this->app->instance(CutListProjectService::class,$service);
        $this->actingAs($this->actor())->withSession(['_token'=>'synthetic-clp1-token'])
            ->postJson('/cutlist/proyectos',$this->payload())->assertStatus(419);
        $this->withHeader('X-CSRF-TOKEN','synthetic-clp1-token')
            ->postJson('/cutlist/proyectos',$this->payload())->assertCreated()->assertJsonPath('data.usuario_id',101);
    }
}
