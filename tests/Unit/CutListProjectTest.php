<?php

use App\Http\Controllers\CutListProyectoController;
use App\Models\CutListProyecto;
use App\Models\CutListProyectoHoja;
use App\Models\CutListProyectoPieza;
use App\Models\User;
use App\Policies\CutListProyectoPolicy;
use App\Services\CutListOptimizer;
use App\Services\CutListProjectService;
use Illuminate\Container\Container;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Symfony\Component\HttpKernel\Exception\HttpException;

final class CutListProjectTest extends TestCase
{
    private CutListProjectService $service;
    private Factory $validator;

    protected function setUp(): void
    {
        $this->service = new CutListProjectService;
        $this->validator = new Factory(new Translator(new ArrayLoader, 'es'));
    }

    private function payload(): array
    {
        return [
            'nombre'=>'Proyecto sintético', 'descripcion'=>null,
            'configuracion'=>['kerf'=>.3,'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>true],
            'piezas'=>[['id'=>1,'largo'=>108,'ancho'=>87.2,'cantidad'=>7,'material_id'=>10,'material_nombre'=>'MDF15','material_espesor'=>15,'etiqueta'=>'Pie','direccion_grano'=>'indiferente','permitir_rotacion'=>true]],
            'hojas'=>[['id'=>1,'largo'=>305,'ancho'=>122,'cantidad'=>1,'material_id'=>10,'material_nombre'=>'MDF15','material_espesor'=>15,'etiqueta'=>'Hoja','peso_valor'=>null,'peso_unidad'=>null]],
        ];
    }

    private function user(int $id = 7, bool $admin = false, string $guard = 'web'): User
    {
        $user = new class($admin, $guard) extends User {
            public function __construct(private bool $testAdmin = false, private string $testGuard = 'web') { parent::__construct(); }
            public function hasRole($roles, ?string $guard = null): bool { return $this->testAdmin && $roles === 'Administrador' && $guard === $this->testGuard; }
        };
        $user->forceFill(['id'=>$id,'name'=>'Usuario sintético']);
        return $user;
    }

    public function testNormalizesCompleteSnapshotWithoutDatabase(): void
    {
        $data=$this->service->validate($this->payload(),factory:$this->validator);
        self::assertSame(7,$data['piezas'][0]['cantidad']);
        self::assertSame(87.2,$data['piezas'][0]['ancho']);
        self::assertNull($data['hojas'][0]['peso_valor']);
        self::assertTrue($data['configuracion']['considerar_grano']);
        self::assertSame('MDF15',$data['piezas'][0]['material_nombre']);
    }

    public function testRejectsInjectedOwnershipAndUnknownFields(): void
    {
        foreach (['usuario_id','user_id','owner_id','id','proyecto_id'] as $field) {
            $data=$this->payload();$data[$field]=999;
            try {$this->service->validate($data,factory:$this->validator);self::fail('Unexpected field accepted');}
            catch(ValidationException $e){self::assertArrayHasKey($field,$e->errors());}
        }
    }

    public function testRequiresVersionForUpdateAndAllowsBlankNameOnlyForDraft(): void
    {
        $data=$this->payload();$data['nombre']=' ';
        self::assertSame('Borrador',$this->service->validate($data,draft:true,factory:$this->validator)['nombre']);
        foreach ([$data,$this->payload()] as $invalid) {
            try {$this->service->validate($invalid,requireVersion:true,factory:$this->validator);self::fail('Invalid update accepted');}
            catch(ValidationException $e){self::assertNotEmpty($e->errors());}
        }
        $data=$this->payload();$data['version']=3;
        self::assertSame(3,$this->service->validate($data,requireVersion:true,factory:$this->validator)['version']);
    }

    public function testRejectsInvalidRowsCountsDimensionsAndDuplicateLocalKeys(): void
    {
        $mutators=[
            fn($p)=>array_replace_recursive($p,['piezas'=>[['cantidad'=>2001]]]),
            fn($p)=>array_replace_recursive($p,['hojas'=>[['cantidad'=>201]]]),
            fn($p)=>array_replace_recursive($p,['piezas'=>[['largo'=>0]]]),
            fn($p)=>array_replace_recursive($p,['piezas'=>[['largo'=>1.123]]]),
            fn($p)=>array_replace_recursive($p,['piezas'=>[['direccion_grano'=>'diagonal']]]),
            fn($p)=>array_replace_recursive($p,['hojas'=>[['peso_valor'=>0,'peso_unidad'=>'kg_hoja']]]),
            fn($p)=>array_replace_recursive($p,['hojas'=>[['peso_valor'=>10,'peso_unidad'=>null]]]),
            function($p){$p['piezas'][]=$p['piezas'][0];return $p;},
            function($p){$p['hojas'][0]['otro']='invalido';return $p;},
        ];
        foreach ($mutators as $mutate) {
            try {$this->service->validate($mutate($this->payload()),factory:$this->validator);self::fail('Invalid rows accepted');}
            catch(ValidationException $e){self::assertNotEmpty($e->errors());}
        }
    }

    public function testPolicyOwnerOtherAdministratorAndWrongGuard(): void
    {
        $policy=new CutListProyectoPolicy;$project=new CutListProyecto(['usuario_id'=>7]);
        self::assertTrue($policy->view($this->user(),$project));
        self::assertTrue($policy->update($this->user(),$project));
        self::assertFalse($policy->view($this->user(8),$project));
        self::assertTrue($policy->view($this->user(8,true),$project));
        self::assertFalse($policy->view($this->user(8,true,'api'),$project));
        self::assertFalse($policy->view($this->user(0,true),$project));
    }

    public function testSnapshotDtoDoesNotExposeInternalChildIds(): void
    {
        $data=$this->service->validate($this->payload(),factory:$this->validator);
        $project=new CutListProyecto(['usuario_id'=>7,'nombre'=>$data['nombre'],'descripcion'=>null,'configuracion'=>$data['configuracion'],'version'=>4]);$project->id=25;
        $project->setRelation('propietario',$this->user());
        $piece=new CutListProyectoPieza(array_replace($data['piezas'][0],['clave_local'=>3]));$piece->id=999;
        $sheet=new CutListProyectoHoja(array_replace($data['hojas'][0],['clave_local'=>5]));$sheet->id=998;
        $project->setRelation('piezas',new Collection([$piece]));$project->setRelation('hojas',new Collection([$sheet]));
        $dto=$this->service->dto($project);
        self::assertSame(25,$dto['id']);self::assertSame(7,$dto['usuario_id']);self::assertSame(4,$dto['version']);
        self::assertSame(3,$dto['piezas'][0]['id']);self::assertSame(5,$dto['hojas'][0]['id']);
        self::assertSame('MDF15',$dto['piezas'][0]['material_nombre']);self::assertNull($dto['hojas'][0]['peso_valor']);
    }

    public function testMaterialSnapshotsDefineIdentityAndWeightReferences(): void
    {
        $data=$this->payload();$data['hojas'][0]['peso_valor']=10;$data['hojas'][0]['peso_unidad']='kg_m2';
        $normalized=$this->service->validate($data,factory:$this->validator);
        [$pieces,$sheets,$config,$weights]=$this->service->optimizerInput($normalized);
        self::assertSame($pieces[0]->material_id,$sheets[0]->material_id);
        self::assertSame(10.0,$weights[1]['valor']);self::assertSame('kg_m2',$weights[1]['unidad']);
        $normalized['hojas'][0]['material_nombre']='Otro nombre histórico';
        [$pieces,$sheets]=$this->service->optimizerInput($normalized);
        self::assertNotSame($pieces[0]->material_id,$sheets[0]->material_id);
    }

    public function testDraftOptimizesRealMotorWithoutLaravelOrDatabase(): void
    {
        $oldApp=Facade::getFacadeApplication();Facade::clearResolvedInstances();Facade::setFacadeApplication(new Container);Log::swap(new Illuminate\Log\Logger(new NullLogger));
        try {
            $data=$this->service->validate($this->payload(),factory:$this->validator);
            [$pieces,$sheets,$config]=$this->service->optimizerInput($data);
            $result=(new CutListOptimizer)->optimizar($pieces,$sheets,$config);
            self::assertCount(3,$result['colocacion']['colocadas']);self::assertCount(4,$result['colocacion']['no_colocadas']);self::assertTrue($result['validacion']['correcta']);
        } finally {Facade::clearResolvedInstances();Facade::setFacadeApplication($oldApp);}
    }

    public function testControllerRejectsGuestsBeforeStorage(): void
    {
        $controller=new CutListProyectoController($this->service);$request=Request::create('/cutlist/proyectos');
        $request->setUserResolver(fn()=>null);
        foreach (['index','store','show','update','optimizar','importarLegado'] as $action) {
            try {
                if (in_array($action,['show','update'],true))$controller->$action($request,1);
                elseif($action==='optimizar')$controller->$action($request,new CutListOptimizer);
                else $controller->$action($request);
                self::fail('Guest accepted');
            } catch(HttpException $e){self::assertSame(401,$e->getStatusCode());}
        }
    }

    public function testMissingSchemaIs503WithoutSqlDisclosure(): void
    {
        $service=new class extends CutListProjectService {
            public function list(User $user,string $search=''):array {
                $previous=new PDOException('sensitive server detail',0);$previous->errorInfo=['42S02',1146,'missing'];
                throw new QueryException('local','SELECT secret FROM hidden',[],$previous);
            }
        };
        $request=Request::create('/cutlist/proyectos');$request->setUserResolver(fn()=>$this->user());
        $response=(new CutListProyectoController($service))->index($request);
        self::assertSame(503,$response->getStatusCode());self::assertStringNotContainsString('SELECT',$response->getContent());
        self::assertSame('cutlist_project_schema_pending',$response->getData(true)['code']);self::assertStringContainsString('no-store',$response->headers->get('Cache-Control'));
    }

    public function testControllerPassesOnlySessionUserAndBoundsSearch(): void
    {
        $service=new class extends CutListProjectService {
            public array $observed=[];
            public function list(User $user,string $search=''):array {$this->observed=[$user->id,$search];return [];}
        };
        $request=Request::create('/cutlist/proyectos','GET',['q'=>'  ejemplo  ','usuario_id'=>999]);$request->setUserResolver(fn()=>$this->user());
        $controller=new CutListProyectoController($service);$response=$controller->index($request);
        self::assertSame([7,'ejemplo'],$service->observed);self::assertSame(200,$response->getData(true)['meta']['limite']);
        $request=Request::create('/cutlist/proyectos','GET',['q'=>['bad']]);$request->setUserResolver(fn()=>$this->user());
        self::assertSame(422,$controller->index($request)->getStatusCode());
    }

    public function testUnexpectedStorageErrorDoesNotExposeSqlOrBindings(): void
    {
        $service=new class extends CutListProjectService {
            public function list(User $user,string $search=''):array {
                $previous=new PDOException('private server detail',0);$previous->errorInfo=['HY000',2006,'gone'];
                throw new QueryException('local','SELECT private_column FROM private_table',['private_binding'],$previous);
            }
        };
        $request=Request::create('/cutlist/proyectos');$request->setUserResolver(fn()=>$this->user());
        $response=(new CutListProyectoController($service))->index($request);
        self::assertSame(500,$response->getStatusCode());
        self::assertSame('cutlist_project_storage_error',$response->getData(true)['code']);
        self::assertStringNotContainsString('private',$response->getContent());
        self::assertStringNotContainsString('SELECT',$response->getContent());
    }

    public function testLegacyCopyRejectsNonAdministratorsBeforeAnyQuery(): void
    {
        foreach ([$this->user(), $this->user(8, true, 'api')] as $user) {
            try {
                $this->service->legacyDraft($user);
                self::fail('Legacy copy accepted a non-administrator');
            } catch (HttpException $error) {
                self::assertSame(403, $error->getStatusCode());
            }
        }
    }
}
