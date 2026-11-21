<?php
// Fixture UI CL-P1: vista y servicios puros reales; proyectos SOLO en JSON sintético temporal.
if (PHP_SAPI!=='cli-server'||($_SERVER['SERVER_NAME']??'')!=='127.0.0.1'){http_response_code(403);exit;}
require dirname(__DIR__,2).'/vendor/autoload.php';
use App\Services\CutListProjectService;
use App\Services\CutListOptimizer;
use App\Services\CutListMaterialSummary;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
Facade::setFacadeApplication(new Container);Log::swap(new Illuminate\Log\Logger(new Psr\Log\NullLogger));
$dir=realpath(trim(getenv('RIJAYA_CLP1_FIXTURE_DIR')?:''));$temp=rtrim(str_replace('/',DIRECTORY_SEPARATOR,sys_get_temp_dir()),DIRECTORY_SEPARATOR);
if(!$dir||strtolower(dirname($dir))!==strtolower($temp)||!str_starts_with(basename($dir),'rijaya-cl-p1-')){http_response_code(503);exit('Isolated fixture directory required');}
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);$method=$_SERVER['REQUEST_METHOD'];$refer=[];parse_str(parse_url($_SERVER['HTTP_REFERER']??'',PHP_URL_QUERY)??'',$refer);
$actorName=$_GET['actor']??$refer['actor']??'alpha';$actors=['alpha'=>['id'=>101,'nombre'=>'Usuario Alfa'],'beta'=>['id'=>202,'nombre'=>'Usuario Beta'],'admin'=>['id'=>999,'nombre'=>'Administrador sintético']];$actor=$actors[$actorName]??null;
if(!$actor){http_response_code(401);exit;}
$stateFile=$dir.'/projects-synthetic.json';$state=is_file($stateFile)?json_decode(file_get_contents($stateFile),true):['marker'=>'clp1-synthetic-only','next'=>1,'projects'=>[]];
if(($state['marker']??'')!=='clp1-synthetic-only'){http_response_code(503);exit;}
$catalog=[['id'=>1,'nombre'=>'MDF SINTETICO 15 mm','espesor'=>15],['id'=>2,'nombre'=>'LAMINA SINTETICA','espesor'=>1.5]];
if($path==='/cutlist'&&$method==='GET'){
 header('Content-Type:text/html;charset=utf-8');$html=file_get_contents(dirname(__DIR__,2).'/resources/views/cutlist/index.blade.php');$html=str_replace('{{ csrf_token() }}','clp1-synthetic-csrf',$html);echo str_replace('<body>','<body><div style="background:#fef3c7;text-align:center;padding:4px">CL-P1 AISLADO — '.$actor['nombre'].' — JSON sintético, sin base de datos</div>',$html);exit;
}
header('Content-Type:application/json');header('Cache-Control:private, no-store');$input=json_decode(file_get_contents('php://input'),true)??[];$service=new CutListProjectService;$factory=new Factory(new Translator(new ArrayLoader,'es'));
try{
 if($path==='/api/materiales'&&$method==='GET'){echo json_encode(['success'=>true,'data'=>$catalog]);exit;}
 if($path==='/cutlist/proyectos'&&$method==='GET'){
  $data=array_values(array_filter($state['projects'],fn($p)=>$actorName==='admin'||$p['usuario_id']===$actor['id']));$q=$_GET['q']??'';
  if($q!=='')$data=array_values(array_filter($data,fn($p)=>str_contains(mb_strtolower($p['nombre']),mb_strtolower($q))));
  echo json_encode(['success'=>true,'data'=>$data,'meta'=>['limite'=>200]]);exit;
 }
 if($path==='/cutlist/proyectos/importar-legado'&&$method==='POST'){
  if($actorName!=='admin'){http_response_code(403);echo json_encode(['success'=>false,'message'=>'Solo Administrador puede copiar datos anteriores']);exit;}
  echo json_encode(['success'=>true,'data'=>['id'=>null,'version'=>null,'nombre'=>'Legado sintético','descripcion'=>null,'configuracion'=>['kerf'=>.3,'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>true],'piezas'=>[],'hojas'=>[]]]);exit;
 }
 if($path==='/cutlist/proyectos/optimizar'&&$method==='POST'){
  $data=$service->validate($input,draft:true,factory:$factory);[$pieces,$sheets,$config,$weights]=$service->optimizerInput($data);$r=(new CutListOptimizer)->optimizar($pieces,$sheets,$config);$r['resumen_materiales']=(new CutListMaterialSummary)->summarize($r,$weights);echo json_encode(['success'=>true,'resultado'=>$r]);exit;
 }
 if($path==='/cutlist/proyectos'&&$method==='POST'){
  $data=$service->validate($input,factory:$factory);$id=$state['next']++;$data=array_merge($data,['id'=>$id,'usuario_id'=>$actor['id'],'propietario'=>$actor,'version'=>1,'updated_at'=>gmdate('c')]);$state['projects'][(string)$id]=$data;file_put_contents($stateFile,json_encode($state),LOCK_EX);http_response_code(201);echo json_encode(['success'=>true,'data'=>$data]);exit;
 }
 if(preg_match('#^/cutlist/proyectos/(\d+)$#',$path,$m)){
  $id=(int)$m[1];$project=$state['projects'][(string)$id]??null;
  if(!$project||($actorName!=='admin'&&$project['usuario_id']!==$actor['id'])){http_response_code(404);echo json_encode(['success'=>false,'message'=>'Proyecto no encontrado']);exit;}
  if($method==='GET'){echo json_encode(['success'=>true,'data'=>$project]);exit;}
  if($method==='PUT'){
   $data=$service->validate($input,true,factory:$factory);
   if($data['version']!==$project['version']){http_response_code(409);echo json_encode(['success'=>false,'message'=>'Conflicto de versión']);exit;}
   $data=array_merge($data,['id'=>$id,'usuario_id'=>$project['usuario_id'],'propietario'=>$project['propietario'],'version'=>$project['version']+1,'updated_at'=>gmdate('c')]);$state['projects'][(string)$id]=$data;file_put_contents($stateFile,json_encode($state),LOCK_EX);echo json_encode(['success'=>true,'data'=>$data]);exit;
  }
 }
 http_response_code(404);echo json_encode(['success'=>false,'message'=>'Endpoint fuera del fixture']);
}catch(\Illuminate\Validation\ValidationException $e){http_response_code(422);echo json_encode(['success'=>false,'message'=>'Validación','errors'=>$e->errors()]);}
