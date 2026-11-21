<?php
// CL-S5: fixture CLI loopback con estado sintético JSON en carpeta temporal.
if (PHP_SAPI !== 'cli-server' || ($_SERVER['SERVER_NAME'] ?? '') !== '127.0.0.1') { http_response_code(403); exit; }
require dirname(__DIR__,2).'/vendor/autoload.php';
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use App\Services\CutListOptimizer;
use App\Services\CutListMaterialSummary;
Facade::setFacadeApplication(new Container);
Log::swap(new Illuminate\Log\Logger(new Psr\Log\NullLogger));
$stateDir=trim(getenv('RIJAYA_CL5_FIXTURE_DIR') ?: '');
$tempRoot=rtrim(str_replace('/', DIRECTORY_SEPARATOR, sys_get_temp_dir()), DIRECTORY_SEPARATOR);
$realDir=$stateDir ? realpath($stateDir) : false;
if (!$realDir || strtolower(dirname($realDir)) !== strtolower($tempRoot) || !str_starts_with(basename($realDir),'rijaya-cl-s5-')) { http_response_code(503); exit('Fixture directory not isolated'); }
$stateFile=$realDir.'/synthetic-state.json';
$materials=[['id'=>1,'nombre'=>'MDF SINTETICO 15 mm','espesor'=>15]];
$initial=['marker'=>'cl-s5-synthetic-only','piezas'=>[['id'=>1,'cantidad'=>7,'largo'=>108,'ancho'=>87.2,'material_id'=>1,'material'=>$materials[0],'etiqueta'=>'PRUEBA AISLADA','direccion_grano'=>'indiferente','permitir_rotacion'=>true]],'hojas'=>[['id'=>1,'cantidad'=>3,'largo'=>305,'ancho'=>122,'material_id'=>1,'material'=>$materials[0],'etiqueta'=>'SINTETICA']]];
$state=is_file($stateFile) ? json_decode(file_get_contents($stateFile),true) : $initial;
if (($state['marker']??'')!=='cl-s5-synthetic-only') {http_response_code(503);exit('Invalid fixture marker');}
$materials=$state['materiales']??$materials;
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);$method=$_SERVER['REQUEST_METHOD'];
if ($path==='/cutlist' && $method==='GET') {
 header('Content-Type: text/html; charset=utf-8');
 echo str_replace('<body>','<body><div style="background:#fef3c7;padding:4px;text-align:center">CL-S5 AISLADO — datos sintéticos; sin base de datos</div>',file_get_contents(dirname(__DIR__,2).'/resources/views/cutlist/index.blade.php'));exit;
}
header('Content-Type: application/json');
$input=json_decode(file_get_contents('php://input'),true)??[];
if ($path==='/api/materiales' && $method==='GET') {echo json_encode(['success'=>true,'data'=>$materials]);exit;}
if (preg_match('#^/api/materiales(?:/(\d+))?$#',$path,$match) && in_array($method,['POST','PUT'],true)) {
 if ($method==='POST') {$material=['id'=>max(array_column($materials,'id'))+1,'nombre'=>$input['nombre']??'SINTETICO','espesor'=>$input['espesor']??15];$materials[]=$material;}
 else {$id=(int)($match[1]??0);foreach($materials as &$materialRow){if($materialRow['id']===$id){$materialRow['nombre']=$input['nombre']??$materialRow['nombre'];$material=$materialRow;}}unset($materialRow);}
 if (!isset($material)) {http_response_code(404);echo json_encode(['success'=>false]);exit;}
 $state['materiales']=$materials;
 foreach(['piezas','hojas'] as $type){foreach($state[$type] as &$row){if($row['material_id']===$material['id'])$row['material']=$material;}unset($row);}
 file_put_contents($stateFile,json_encode($state),LOCK_EX);echo json_encode(['success'=>true,'data'=>$material]);exit;
}

if (preg_match('#^/api/(piezas|hojas)(?:/(\d+))?$#',$path,$match)) {
 $type=$match[1];$id=isset($match[2])?(int)$match[2]:null;
 if ($method==='GET') {$data=$id===null?$state[$type]:(array_values(array_filter($state[$type],fn($row)=>$row['id']===$id))[0]??null);echo json_encode(['success'=>true,'data'=>$data]);exit;}
 if ($method==='PUT' && $id!==null) {
  foreach($state[$type] as &$row) {if($row['id']===$id){$row=array_replace($row,array_intersect_key($input,$row));$row['material']=$materials[0];$updated=$row;}}unset($row);
  file_put_contents($stateFile,json_encode($state),LOCK_EX);echo json_encode(['success'=>true,'data'=>$updated??null]);exit;
 }
 if ($method==='POST' && $id===null) {$row=array_replace($initial[$type][0],$input);$row['id']=max(array_column($state[$type],'id'))+1;$row['material']=$materials[0];$state[$type][]=$row;file_put_contents($stateFile,json_encode($state),LOCK_EX);echo json_encode(['success'=>true,'data'=>$row]);exit;}
}
if ($path==='/api/cutlist/optimizar' && $method==='POST') {
 $pieces=array_map(fn($v)=>(object)$v,$state['piezas']);$sheets=array_map(fn($v)=>(object)$v,$state['hojas']);
 foreach($pieces as $p)$p->material=(object)$p->material;foreach($sheets as $h)$h->material=(object)$h->material;
 $config=['kerf'=>(float)($input['kerf']??.3),'separar_materiales'=>(bool)($input['separar_materiales']??true),'considerar_grano'=>(bool)($input['considerar_grano']??true),'permitir_rotacion'=>(bool)($input['permitir_rotacion']??true)];
 $result=(new CutListOptimizer)->optimizar($pieces,$sheets,$config);$result['resumen_materiales']=(new CutListMaterialSummary)->summarize($result,$input['pesos_hojas']??[]);
 echo json_encode(['success'=>true,'resultado'=>$result]);exit;
}
http_response_code(405);echo json_encode(['success'=>false,'message'=>'Fuera del fixture aislado']);
