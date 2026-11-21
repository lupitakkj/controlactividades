<?php
// CL-S4: carrusel con escenarios sintéticos, sin Laravel ni DB.
if (PHP_SAPI !== 'cli-server' || ($_SERVER['SERVER_NAME'] ?? '') !== '127.0.0.1') {
    http_response_code(403);
    exit;
}
require dirname(__DIR__, 2).'/vendor/autoload.php';
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use App\Services\CutListOptimizer;
use App\Services\CutListMaterialSummary;
Facade::setFacadeApplication(new Container);
Log::swap(new Illuminate\Log\Logger(new Psr\Log\NullLogger));
$material = (object)['id'=>1,'nombre'=>'MDF SINTETICO 15 mm','espesor'=>15];
$pieces = [(object)['id'=>1,'cantidad'=>7,'largo'=>108,'ancho'=>87.2,'material_id'=>1,'material'=>$material,'etiqueta'=>'PRUEBA AISLADA','direccion_grano'=>'indiferente','permitir_rotacion'=>true]];
$sheets = [(object)['id'=>1,'cantidad'=>1,'largo'=>305,'ancho'=>122,'material_id'=>1,'material'=>$material,'etiqueta'=>'SINTETICA']];
$query=[];
parse_str(parse_url($_SERVER['HTTP_REFERER'] ?? '',PHP_URL_QUERY) ?? '',$query);
$scenario=$_GET['case'] ?? $query['case'] ?? 'many';
if ($scenario === 'empty') { $pieces=[]; $sheets=[]; }
elseif ($scenario === 'one') { $pieces[0]->cantidad=3; }
else { $sheets[0]->cantidad=3; }

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/cutlist' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: text/html; charset=utf-8');
    $html = file_get_contents(dirname(__DIR__,2).'/resources/views/cutlist/index.blade.php');
    echo str_replace('<body>', '<body><div style="background:#fef3c7;padding:8px;text-align:center">CL-S4 AISLADO — datos sintéticos; sin base de datos</div>', $html);
    exit;
}
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'GET' && in_array($path,['/api/piezas','/api/hojas','/api/materiales'],true)) {
    echo json_encode(['success'=>true,'data'=>match($path){'/api/piezas'=>$pieces,'/api/hojas'=>$sheets,default=>[$material]}]);
    exit;
}
if ($path === '/api/cutlist/optimizar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input=json_decode(file_get_contents('php://input'),true) ?? [];
    $config=['kerf'=>(float)($input['kerf']??.3),'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>true];
    $result=(new CutListOptimizer)->optimizar($pieces,$sheets,$config);
    $result['resumen_materiales']=(new CutListMaterialSummary)->summarize($result,$input['pesos_hojas']??[]);
    echo json_encode(['success'=>true,'resultado'=>$result]);
    exit;
}
http_response_code(405);
echo json_encode(['success'=>false,'message'=>'Operación fuera del fixture aislado']);

