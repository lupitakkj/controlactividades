<?php

use App\Services\CutListOptimizer;
use App\Services\CutListProjectService;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\ValidationException;

/** Pure geometry tests: no Laravel application, SQL connection or real records. */
final class CutListCalculationCorrectionTest extends TestCase
{
    private function invoke(string $method, mixed ...$args): mixed
    {
        return (new ReflectionMethod(CutListOptimizer::class, $method))->invoke(new CutListOptimizer, ...$args);
    }

    private function configuration(array $replace = []): array
    {
        return array_replace([
            'kerf' => .3, 'separar_materiales' => true, 'considerar_grano' => true,
            'permitir_rotacion' => false, 'prioridad_optimizacion' => 'menor_cantidad_tableros',
            'lado_minimo_retal_cm' => 10.0, 'area_minima_retal_cm2' => 100.0,
        ], $replace);
    }

    private function piece(array $replace = []): object
    {
        return (object) array_replace([
            'id' => 1, 'cantidad' => 1, 'largo' => 50, 'ancho' => 40,
            'material_id' => 1, 'material' => null, 'etiqueta' => 'Synthetic piece',
            'direccion_grano' => 'indiferente', 'permitir_rotacion' => false,
        ], $replace);
    }

    private function sheet(array $replace = []): object
    {
        return (object) array_replace([
            'id' => 1, 'cantidad' => 1, 'largo' => 100, 'ancho' => 100,
            'material_id' => 1, 'material' => null, 'etiqueta' => 'Synthetic sheet',
        ], $replace);
    }

    private function optimize(array $pieces = [], array $sheets = [], array $config = []): array
    {
        $oldApp = Facade::getFacadeApplication();
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(new Container);
        Log::swap(new Illuminate\Log\Logger(new NullLogger));
        try {
            return (new CutListOptimizer)->optimizar(
                $pieces ?: [$this->piece()], $sheets ?: [$this->sheet()], $this->configuration($config)
            );
        } finally {
            Facade::clearResolvedInstances();
            Facade::setFacadeApplication($oldApp);
        }
    }

    private function placed(array $replace = []): array
    {
        return array_replace([
            'pieza_id' => 1, 'numero' => 1, 'etiqueta' => 'Synthetic', 'material_id' => 1,
            'hoja_id' => 1, 'hoja_numero' => 1, 'x' => 0.0, 'y' => 0.0,
            'largo' => 50.0, 'ancho' => 40.0, 'rotada' => false,
        ], $replace);
    }

    private function treeAreaAndPieces(array $node, array &$identities): float
    {
        $type = $node['tipo'];
        self::assertNotSame('bloque', $type, 'A declared complete tree must have no unresolved block.');
        if ($type === 'pieza') {
            $identities[] = $node['pieza_id'].':'.$node['numero'];
        }
        // Los retales protegidos también son hojas geométricas del árbol.
        // Mantener la suma de área y kerf de todos los bloques padre.
        if (in_array($type, ['pieza', 'retal', 'retal_protegido'], true)) {
            return $node['largo'] * $node['ancho'];
        }
        $vertical = $type === 'corte_vertical';
        $kerfArea = ($node['corte']['kerf_en_bloque'] ?? $node['corte']['kerf']) * ($vertical ? $node['ancho'] : $node['largo']);
        $area = $kerfArea;
        foreach ($vertical ? ['izquierda', 'derecha'] : ['arriba', 'abajo'] as $branch) {
            if (isset($node[$branch])) {
                $area += $this->treeAreaAndPieces($node[$branch], $identities);
            }
        }
        self::assertEqualsWithDelta($node['largo'] * $node['ancho'], $area, .00001);
        return $area;
    }

    public function testSinglePartialPieceRequiresTwoPhysicalCuts(): void
    {
        $r = $this->optimize();
        self::assertTrue($r['validacion']['correcta']);
        self::assertCount(1, $r['lista_cortes']);
        self::assertTrue($r['lista_cortes'][0]['lista_completa']);
        self::assertSame(2, $r['lista_cortes'][0]['cantidad_cortes']);
        $identities = [];
        self::assertEqualsWithDelta(10000.0, $this->treeAreaAndPieces($r['bloques_recursivos'][0]['arbol'], $identities), .00001);
        self::assertSame(['1:1'], $identities);
    }

    public function testExactSheetNeedsNoCutAndNoWaste(): void
    {
        $r = $this->optimize([$this->piece(['largo' => 100, 'ancho' => 100])]);
        self::assertTrue($r['lista_cortes'][0]['lista_completa']);
        self::assertSame(0, $r['lista_cortes'][0]['cantidad_cortes']);
        self::assertEquals(0, $r['estadisticas']['area_desperdicio']);
        self::assertEquals(0, $r['estadisticas']['porcentaje_desperdicio']);
        self::assertEquals(100, $r['estadisticas']['porcentaje_aprovechamiento']);
    }

    public function testSawCanOverhangTheOuterEdgeWithoutLosingTheFinalPiece(): void
    {
        $r = $this->optimize([$this->piece(['largo' => 99.9, 'ancho' => 100])]);
        self::assertTrue($r['validacion']['correcta']);
        self::assertTrue($r['lista_cortes'][0]['lista_completa']);
        self::assertSame(1, $r['lista_cortes'][0]['cantidad_cortes']);
        $identities = [];
        self::assertEqualsWithDelta(10000, $this->treeAreaAndPieces($r['bloques_recursivos'][0]['arbol'], $identities), .00001);
        self::assertSame(['1:1'], $identities);
    }

    public function testSmallestSufficientSheetWinsInsteadOfRewardingExtraStockArea(): void
    {
        foreach (['menor_cantidad_tableros', 'menor_desperdicio', 'mejores_retales'] as $priority) {
            $r = $this->optimize([], [$this->sheet(), $this->sheet(['id' => 2, 'largo' => 200])], ['prioridad_optimizacion' => $priority]);
            self::assertSame(1, $r['colocacion']['colocadas'][0]['hoja_id'], $priority);
            self::assertEquals(10000, $r['estadisticas']['area_hojas']);
            self::assertEquals(20, $r['estadisticas']['porcentaje_aprovechamiento']);
        }
    }

    public function testWastePercentAndRecoverableRemaindersDescribeTheSameAreas(): void
    {
        $r = $this->optimize();
        foreach ([$r['estadisticas'], ...$r['estadisticas']['detalle_hojas']] as $stats) {
            $area = $stats['area_hojas'] ?? $stats['area_hoja'];
            self::assertEqualsWithDelta(round(100 * $stats['area_desperdicio'] / $area, 2), $stats['porcentaje_desperdicio'], .001);
            self::assertEqualsWithDelta(round(100 * $stats['area_retales_recuperables'] / $area, 2), $stats['porcentaje_retales_recuperables'], .001);
            self::assertEqualsWithDelta($area, $stats['area_piezas'] + $stats['area_retales_recuperables'] + $stats['area_desperdicio'], .02);
            self::assertEqualsWithDelta(100, $stats['porcentaje_aprovechamiento'] + $stats['porcentaje_retales_recuperables'] + $stats['porcentaje_desperdicio'], .02);
        }
    }

    public function testCutCoordinatesUseBlockOriginAndRemainInsideIt(): void
    {
        $tree = $this->invoke('detectarBloquesRecursivos', [$this->placed(['x' => 10.0, 'y' => 20.0])], 10.0, 20.0, 100.0, 100.0, .3);
        self::assertEquals(10, $tree['x']);
        self::assertEquals(20, $tree['y']);
        $list = $this->invoke('generarListaCortesOrdenada', [['hoja_id' => 1, 'hoja_numero' => 1, 'arbol' => $tree]])[0];
        self::assertTrue($list['lista_completa']);
        self::assertSame(2, $list['cantidad_cortes']);
        foreach ($list['cortes'] as $cut) {
            $block = $cut['bloque'];
            self::assertGreaterThan(0, $cut['distancia_borde_bloque']);
            foreach ([['desde_x', 'x', 'largo'], ['hasta_x', 'x', 'largo'], ['desde_y', 'y', 'ancho'], ['hasta_y', 'y', 'ancho']] as [$coordinate, $origin, $size]) {
                self::assertGreaterThanOrEqual($block[$origin] - .001, $cut[$coordinate]);
                self::assertLessThanOrEqual($block[$origin] + $block[$size] + .001, $cut[$coordinate]);
            }
        }
    }

    public function testNonGuillotineLayoutIsNeverReportedAsACompleteCuttingProcedure(): void
    {
        $pieces = [];
        foreach ([[0,0,6,4], [6,0,4,6], [4,6,6,4], [0,4,4,6], [4,4,2,2]] as $i => [$x,$y,$l,$w]) {
            $pieces[] = $this->placed(['pieza_id' => $i + 1, 'x' => (float) $x, 'y' => (float) $y, 'largo' => (float) $l, 'ancho' => (float) $w]);
        }
        $tree = $this->invoke('detectarBloquesRecursivos', $pieces, 0.0, 0.0, 10.0, 10.0, 0.0);
        $list = $this->invoke('generarListaCortesOrdenada', [['hoja_id' => 1, 'hoja_numero' => 1, 'arbol' => $tree]])[0];
        self::assertFalse($list['lista_completa']);
        self::assertNotEmpty($list['bloques_pendientes_revision']);
    }

    public function testMultiplePiecesAreConservedAndRespectMaterialsBoundsAndKerf(): void
    {
        $r = $this->optimize([
            $this->piece(['cantidad' => 3, 'largo' => 30, 'ancho' => 20]),
            $this->piece(['id' => 2, 'cantidad' => 2, 'largo' => 20, 'ancho' => 15]),
            $this->piece(['id' => 3, 'material_id' => 2, 'largo' => 30, 'ancho' => 30]),
        ], [$this->sheet(), $this->sheet(['id' => 2, 'material_id' => 2])]);
        self::assertTrue($r['validacion']['correcta']);
        self::assertCount(6, $r['colocacion']['colocadas']);
        self::assertSame([], $r['colocacion']['no_colocadas']);
        $expected = [];
        foreach ($r['colocacion']['colocadas'] as $piece) {
            $expected[] = $piece['pieza_id'].':'.$piece['numero'];
            self::assertSame($piece['material_id'], $piece['hoja_id']);
        }
        $actual = [];
        foreach ($r['bloques_recursivos'] as $i => $block) {
            self::assertTrue($r['lista_cortes'][$i]['lista_completa']);
            $this->treeAreaAndPieces($block['arbol'], $actual);
        }
        sort($expected);
        sort($actual);
        self::assertSame($expected, $actual);
    }

    public function testConfiguredRetalThresholdControlsBothScoringAndStatistics(): void
    {
        $sheets = [['id' => 1, 'numero' => 1, 'largo' => 100.0, 'ancho' => 100.0, 'etiqueta' => 'Synthetic', 'material_id' => 1, 'material' => null]];
        $candidate = ['colocadas' => [$this->placed()], 'no_colocadas' => [], 'sobrantes' => [
            ['hoja_id' => 1, 'hoja_numero' => 1, 'x' => 0, 'y' => 0, 'largo' => 15.0, 'ancho' => 20.0, 'area' => 300.0],
        ]];
        $low = $this->configuration(['lado_minimo_retal_cm' => 10]);
        $high = $this->configuration(['lado_minimo_retal_cm' => 16]);
        self::assertTrue($this->invoke('puntuarCandidato', $candidate, $sheets, $low) > $this->invoke('puntuarCandidato', $candidate, $sheets, $high));
        $a = $this->invoke('calcularEstadisticas', $candidate['colocadas'], $sheets, $candidate['sobrantes'], 10.0, 100.0);
        $b = $this->invoke('calcularEstadisticas', $candidate['colocadas'], $sheets, $candidate['sobrantes'], 16.0, 100.0);
        self::assertEquals(300, $a['area_retales_recuperables']);
        self::assertEquals(0, $b['area_retales_recuperables']);
    }

    public function testMinimumWasteAndMinimumSheetCountActuallyRankCandidatesDifferently(): void
    {
        $sheets = [
            ['id' => 1, 'numero' => 1, 'largo' => 100, 'ancho' => 100],
            ['id' => 2, 'numero' => 1, 'largo' => 80, 'ancho' => 50],
            ['id' => 3, 'numero' => 1, 'largo' => 80, 'ancho' => 50],
        ];
        $one = ['colocadas' => [$this->placed(['largo' => 25]), $this->placed(['pieza_id' => 2, 'largo' => 25, 'x' => 25.3])], 'no_colocadas' => [], 'sobrantes' => [
            ['hoja_id' => 1, 'hoja_numero' => 1, 'largo' => 100, 'ancho' => 70, 'area' => 7000],
        ]];
        $two = ['colocadas' => [$this->placed(['hoja_id' => 2, 'largo' => 25]), $this->placed(['pieza_id' => 2, 'hoja_id' => 3, 'largo' => 25])], 'no_colocadas' => [], 'sobrantes' => [
            ['hoja_id' => 2, 'hoja_numero' => 1, 'largo' => 59, 'ancho' => 50, 'area' => 2950],
            ['hoja_id' => 3, 'hoja_numero' => 1, 'largo' => 59, 'ancho' => 50, 'area' => 2950],
        ]];
        $default = $this->configuration();
        $waste = $this->configuration(['prioridad_optimizacion' => 'menor_desperdicio']);
        self::assertTrue($this->invoke('puntuarCandidato', $one, $sheets, $default) > $this->invoke('puntuarCandidato', $two, $sheets, $default));
        self::assertTrue($this->invoke('puntuarCandidato', $two, $sheets, $waste) > $this->invoke('puntuarCandidato', $one, $sheets, $waste));
    }

    public function testBetterRemnantsPrefersConcentrationOverFragmentedRecovery(): void
    {
        $sheets = [['id' => 1, 'numero' => 1, 'largo' => 100, 'ancho' => 100]];
        $base = ['colocadas' => [$this->placed()], 'no_colocadas' => []];
        $remnant = fn (int $length): array => ['hoja_id' => 1, 'hoja_numero' => 1, 'largo' => $length, 'ancho' => 100, 'area' => $length * 100];
        // Controlled scoring fixtures: equal demand and consumed sheet area.
        $concentrated = $base + ['sobrantes' => [$remnant(60)]];
        $fragmented = $base + ['sobrantes' => [$remnant(50), $remnant(20)]];
        $default = $this->configuration();
        $better = $this->configuration(['prioridad_optimizacion' => 'mejores_retales']);
        self::assertTrue($this->invoke('puntuarCandidato', $fragmented, $sheets, $default) > $this->invoke('puntuarCandidato', $concentrated, $sheets, $default));
        self::assertTrue($this->invoke('puntuarCandidato', $concentrated, $sheets, $better) > $this->invoke('puntuarCandidato', $fragmented, $sheets, $better));
    }

    public function testProjectValidationDefaultsAndPreservesAllSupportedPriorities(): void
    {
        $service = new CutListProjectService;
        $factory = new Factory(new Translator(new ArrayLoader, 'es'));
        $payload = ['nombre' => 'Synthetic project', 'configuracion' => $this->configuration(), 'piezas' => [], 'hojas' => []];
        foreach (['menor_cantidad_tableros', 'menor_desperdicio', 'mejores_retales'] as $priority) {
            $payload['configuracion']['prioridad_optimizacion'] = $priority;
            $data = $service->validate($payload, factory: $factory);
            self::assertSame($priority, $data['configuracion']['prioridad_optimizacion']);
            self::assertSame($priority, $service->optimizerInput($data)[2]['prioridad_optimizacion']);
        }
        unset($payload['configuracion']['prioridad_optimizacion']);
        self::assertSame('menor_cantidad_tableros', $service->validate($payload, factory: $factory)['configuracion']['prioridad_optimizacion']);
        $payload['configuracion']['prioridad_optimizacion'] = 'untrusted_priority';
        try {
            $service->validate($payload, factory: $factory);
            self::fail('Invalid priority accepted.');
        } catch (ValidationException $error) {
            self::assertArrayHasKey('configuracion.prioridad_optimizacion', $error->errors());
        }
    }
}
