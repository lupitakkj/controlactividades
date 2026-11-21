<?php

/**
 * CL-CUT-EXPERIMENTO: exporta un resultado real del motor V2 usando objetos
 * sintéticos. No arranca Laravel, no usa Eloquent ni conexiones SQL.
 * Solo escribe docs/evidencias/CL-CUT-EXPERIMENTO/referencia-v2.json.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';

use App\Services\CutListOptimizer;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use Psr\Log\NullLogger;

$motorPath = $root.'/app/Services/CutListOptimizer.php';
$motorHashBefore = hash_file('sha256', $motorPath);
$motorSource = file_get_contents($motorPath);
if (!str_contains($motorSource, '_retal_protegido')
    || !str_contains($motorSource, 'cantidad_retales_protegidos')) {
    throw new RuntimeException('El motor actual no expone la protección V2 de retales.');
}

$configuration = [
    'kerf' => 0.01,
    'separar_materiales' => true,
    'considerar_grano' => true,
    'permitir_rotacion' => true,
    'prioridad_optimizacion' => 'menor_cantidad_tableros',
    'lado_minimo_retal_cm' => 10.0,
    'area_minima_retal_cm2' => 100.0,
    'saneado_bordes_cm' => 0.0,
];
$piece = static fn (int $id, float $length, float $width): object => (object) [
    'id' => $id, 'cantidad' => 6, 'largo' => $length, 'ancho' => $width,
    'material_id' => 1, 'material' => null, 'etiqueta' => 'Pieza sintética '.$id,
    'direccion_grano' => 'indiferente', 'permitir_rotacion' => true,
];
$pieces = [$piece(1, 91.5, 53.0), $piece(2, 82.0, 9.5)];
$sheets = [(object) [
    'id' => 1, 'cantidad' => 1, 'largo' => 305.0, 'ancho' => 122.0,
    'material_id' => 1, 'material' => null, 'etiqueta' => 'Lámina sintética',
]];

$oldApp = Facade::getFacadeApplication();
Facade::clearResolvedInstances();
Facade::setFacadeApplication(new Container);
Log::swap(new Illuminate\Log\Logger(new NullLogger));
try {
    $optimizer = new CutListOptimizer;
    $result = $optimizer->optimizar($pieces, $sheets, $configuration);
    if (count($result['estadisticas']['detalle_hojas']) !== 1
        || count($result['colocacion']['colocadas']) !== 12
        || count($result['colocacion']['no_colocadas']) !== 0) {
        throw new RuntimeException('No se reprodujo la colocación completa en una lámina.');
    }
    $sheet = $result['estadisticas']['detalle_hojas'][0];
    $placed = array_values($result['colocacion']['colocadas']);
    usort($placed, static fn ($a, $b) => [$a['pieza_id'], $a['numero']] <=> [$b['pieza_id'], $b['numero']]);
    foreach ($placed as &$p) {
        $p['id'] = 'P'.$p['pieza_id'].':'.$p['numero'];
    }
    unset($p);
    $remnants = array_values(array_filter($sheet['retales'] ?? [], static fn ($r) => $r['recuperable'] === true));
    usort($remnants, static fn ($a, $b) => [$a['x'], $a['y'], $a['largo'], $a['ancho']] <=> [$b['x'], $b['y'], $b['largo'], $b['ancho']]);
    foreach ($remnants as $index => &$remnant) {
        $remnant['id'] = 'R'.($index + 1);
    }
    unset($remnant);
    $grid = static function ($number): int {
        $scaled = (float) $number * 100;
        if (!is_finite($scaled) || abs($scaled - round($scaled)) > 0.000001) {
            throw new RuntimeException('Una coordenada no pertenece a la rejilla exacta de 0.01 cm.');
        }
        return (int) round($scaled);
    };
    $objects = [];
    foreach ([['piece', $placed], ['remnant', $remnants]] as [$kind, $rectangles]) {
        foreach ($rectangles as $rectangle) {
            $objects[] = [
                'id' => $rectangle['id'], 'kind' => $kind,
                'x' => $grid($rectangle['x']), 'y' => $grid($rectangle['y']),
                'w' => $grid($rectangle['largo']), 'h' => $grid($rectangle['ancho']),
            ];
        }
    }
    $protected = array_map(static fn ($r, $i) => [
        'x' => $r['x'], 'y' => $r['y'], 'largo' => $r['largo'], 'ancho' => $r['ancho'],
        '_retal_protegido' => true, '_retal_id' => $i,
    ], $remnants, array_keys($remnants));
    $treeMethod = new ReflectionMethod(CutListOptimizer::class, 'detectarBloquesRecursivos');
    $listMethod = new ReflectionMethod(CutListOptimizer::class, 'generarListaCortesOrdenada');
    $alternatives = [];
    foreach ([false, true] as $horizontalFirst) {
        foreach ([false, true] as $descending) {
            $tree = $treeMethod->invoke($optimizer, array_merge($placed, $protected), 0.0, 0.0,
                305.0, 122.0, 0.01, $horizontalFirst, $descending);
            $list = $listMethod->invoke($optimizer, [[
                'hoja_id' => 1, 'hoja_numero' => 1, 'cantidad_piezas' => count($placed),
                'cantidad_retales_protegidos' => count($remnants), 'arbol' => $tree,
            ]])[0];
            $alternatives[] = [
                'id' => ($horizontalFirst ? 'horizontal' : 'vertical').'-'.($descending ? 'descendente' : 'ascendente'),
                'horizontal_primero' => $horizontalFirst, 'posiciones_descendentes' => $descending,
                'cantidad_cortes' => $list['cantidad_cortes'], 'lista_completa' => $list['lista_completa'],
                'arbol' => $tree, 'secuencia' => $list,
            ];
        }
    }
    $sequence = $result['lista_cortes'][0];
    $reproduced = $sequence['lista_completa'] === true
        && $sequence['cantidad_cortes'] === 15 && count($remnants) === 2
        && abs($sheet['area_retales_recuperables'] - 1595.78) < 0.000001;
    $gridRoot = ['x' => 0, 'y' => 0, 'w' => 30500, 'h' => 12200];
    $document = [
        'experimento' => 'CL-CUT-EXPERIMENTO', 'estado' => 'Referencia sintética real; sin modificar motor',
        'generado_utc' => gmdate('c'), 'motor_archivo' => 'app/Services/CutListOptimizer.php',
        'motor_sha256' => $motorHashBefore, 'motor_v2_proteccion_retales_verificada' => true,
        'supuestos_no_especificados' => ['grano_indiferente', 'giro_global_y_por_pieza_permitido', 'material_id_sintetico_1', 'retal_lado_minimo_10_cm_y_area_100_cm2'],
        'referencia_usuario' => ['cortes' => 15, 'retales' => 2, 'area_recuperable_cm2' => 1595.78],
        'referencia_reproducida' => $reproduced,
        'hoja' => ['id' => 1, 'numero' => 1, 'x' => 0.0, 'y' => 0.0, 'largo' => 305.0, 'ancho' => 122.0],
        'configuracion' => $result['configuracion'],
        'piezas' => $placed, 'retales_recuperables' => $remnants,
        'superficie_recuperable_cm2' => $sheet['area_retales_recuperables'],
        'superficie_recuperable_geometrica_cm2' => array_sum(array_map(
            static fn ($o) => $o['kind'] === 'remnant' ? $o['w'] * $o['h'] : 0,
            $objects
        )) / 10000,
        'nota_superficie' => 'El motor redondea cada área de retal a 2 decimales antes de sumar; la grilla conserva las dimensiones exactas de 0.01 cm.',
        'secuencia_v2' => $sequence, 'arbol_v2' => $result['bloques_recursivos'][0]['arbol'],
        'alternativas_v2' => $alternatives,
        'validacion_motor' => $result['validacion'],
        'sobrantes_motor' => $result['colocacion']['sobrantes'],
        'unit_scale' => 100, 'root' => $gridRoot, 'kerf' => 1, 'objects' => $objects,
        'objetos_grid' => ['escala' => 100, 'hoja' => $gridRoot, 'kerf' => 1,
            'objetos' => array_map(static fn ($o) => ['id' => $o['id'], 'tipo' => $o['kind'] === 'piece' ? 'pieza' : 'retal',
                'x' => $o['x'], 'y' => $o['y'], 'largo' => $o['w'], 'ancho' => $o['h']], $objects)],
    ];
} finally {
    Facade::clearResolvedInstances();
    Facade::setFacadeApplication($oldApp);
}
if (hash_file('sha256', $motorPath) !== $motorHashBefore) {
    throw new RuntimeException('Motor concurrentemente modificado; no exportar una referencia mixta.');
}
$outputDirectory = $root.'/docs/evidencias/CL-CUT-EXPERIMENTO';
if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0777, true) && !is_dir($outputDirectory)) {
    throw new RuntimeException('No se pudo crear el directorio asignado de evidencia.');
}
$output = $outputDirectory.'/referencia-v2.json';
file_put_contents($output, json_encode($document, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL);
echo json_encode([
    'referencia_reproducida' => $reproduced, 'piezas' => count($placed),
    'cortes' => $sequence['cantidad_cortes'], 'retales' => $remnants,
    'superficie_recuperable_cm2' => $sheet['area_retales_recuperables'],
    'superficie_recuperable_geometrica_cm2' => $document['superficie_recuperable_geometrica_cm2'],
    'motor_sha256' => $motorHashBefore,
    'alternativas' => array_map(static fn ($a) => ['id' => $a['id'], 'cortes' => $a['cantidad_cortes'], 'completa' => $a['lista_completa']], $alternatives),
    'output' => $output,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL;
exit($reproduced ? 0 : 2);
