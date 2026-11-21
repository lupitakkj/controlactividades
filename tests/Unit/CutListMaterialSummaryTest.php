<?php

use App\Services\CutListMaterialSummary;
use App\Services\CutListOptimizer;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class CutListMaterialSummaryTest extends TestCase
{
    private mixed $oldApp;

    protected function setUp(): void
    {
        $this->oldApp = Facade::getFacadeApplication();
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(new Container);
        Log::swap(new Illuminate\Log\Logger(new NullLogger));
    }

    protected function tearDown(): void
    {
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication($this->oldApp);
    }

    private function makeResult(int $quantity = 4, int $stock = 1, bool $rotation = true, string $grain = 'indiferente'): array
    {
        return (new CutListOptimizer)->optimizar(
            [(object) ['id'=>1,'cantidad'=>$quantity,'largo'=>108,'ancho'=>87.2,'material_id'=>1,'material'=>null,'etiqueta'=>'Sintetica','direccion_grano'=>$grain,'permitir_rotacion'=>$rotation]],
            [(object) ['id'=>1,'cantidad'=>$stock,'largo'=>305,'ancho'=>122,'material_id'=>1,'material'=>null,'etiqueta'=>'Hoja sintetica']],
            ['kerf'=>.3,'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>$rotation]
        );
    }

    public function testOptionalWeightAndAreaConversion(): void
    {
        $summary = (new CutListMaterialSummary)->summarize($this->makeResult(2));
        self::assertEqualsWithDelta(.94176, $summary['piezas'][0]['area_unitaria_m2'], .0000001);
        self::assertEqualsWithDelta(1.88352, $summary['area_total_m2'], .0000001);
        self::assertNull($summary['peso_total_kg']);
        self::assertNull($summary['piezas'][0]['peso_unitario_kg']);
        self::assertSame(0, $summary['materiales'][0]['hojas_adicionales_estimadas']);
    }

    public function testKgPerSquareMetreAndKgPerSheetAreEquivalent(): void
    {
        $result = $this->makeResult(2);
        $service = new CutListMaterialSummary;
        $density = $service->summarize($result, [1=>['unidad'=>'kg_m2','valor'=>10]]);
        $sheet = $service->summarize($result, [1=>['unidad'=>'kg_hoja','valor'=>37.21]]);
        self::assertEqualsWithDelta(9.4176, $density['piezas'][0]['peso_unitario_kg'], .000001);
        self::assertEqualsWithDelta(18.8352, $sheet['peso_total_kg'], .000001);
        self::assertEqualsWithDelta($density['peso_total_kg'], $sheet['peso_total_kg'], .000001);
    }

    public function testShortageUsesGeometryRatherThanAreaOnly(): void
    {
        $summary = (new CutListMaterialSummary)->summarize($this->makeResult(10));
        $material = $summary['materiales'][0];
        self::assertSame(7, $material['piezas_pendientes']);
        self::assertEqualsWithDelta(7 * .94176, $material['area_pendiente_m2'], .000001);
        // Seven remaining pieces need3sheets, although area alone rounds to2.
        self::assertSame(3, $material['hojas_adicionales_estimadas']);
        self::assertSame('estimado', $material['estado_estimacion']);
        self::assertSame(305.0, (float) $material['tipos_hoja_estimados'][0]['largo']);
    }

    public function testIncompatibleGrainDoesNotBecomePurchaseRecommendation(): void
    {
        $summary = (new CutListMaterialSummary)->summarize($this->makeResult(2, 1, false, 'vertical'));
        $material = $summary['materiales'][0];
        self::assertSame(2, $material['incompatibles_grano']);
        self::assertNull($material['hojas_adicionales_estimadas']);
        self::assertSame('incompatible_o_sin_formato', $material['estado_estimacion']);
    }

    public function testOversizeAndNoFormatAreReportedSeparately(): void
    {
        $result = $this->makeResult(1);
        $piece = $result['piezas'][0];
        $piece['orientaciones'] = [['largo'=>400,'ancho'=>400,'rotada'=>false]];
        $result['piezas'] = [$piece];
        $result['colocacion']['no_colocadas'] = [['pieza_id'=>1,'numero'=>1]];
        $summary = (new CutListMaterialSummary)->summarize($result);
        self::assertSame(1, $summary['materiales'][0]['incompatibles_dimension']);
        self::assertNull($summary['materiales'][0]['hojas_adicionales_estimadas']);
        $result['hojas'] = [];
        $summary = (new CutListMaterialSummary)->summarize($result);
        self::assertSame(1, $summary['materiales'][0]['sin_formato_disponible']);
    }

    public function testWeightContradictionIsNotSilentlyAveraged(): void
    {
        $result = $this->makeResult(1);
        $result['hojas'][] = array_replace($result['hojas'][0], ['id'=>2]);
        $summary = (new CutListMaterialSummary)->summarize($result, [
            1=>['unidad'=>'kg_m2','valor'=>10],
            2=>['unidad'=>'kg_m2','valor'=>20],
        ]);
        self::assertNull($summary['peso_total_kg']);
        self::assertStringContainsString('contradictorias', $summary['avisos'][0]['mensaje']);
    }

    public function testInvalidOrMissingWeightRemainsUnknown(): void
    {
        foreach ([null, ['unidad'=>'kg_m2','valor'=>0], ['unidad'=>'otro','valor'=>10], ['unidad'=>'kg_m2','valor'=>INF]] as $weight) {
            $summary = (new CutListMaterialSummary)->summarize($this->makeResult(1), [1=>$weight]);
            self::assertNull($summary['peso_total_kg']);
        }
    }

    public function testMaterialsAreNotSubstituted(): void
    {
        $result = $this->makeResult(1);
        $result['piezas'][0]['material_id'] = 2;
        $result['colocacion']['no_colocadas'] = [['pieza_id'=>1,'numero'=>1]];
        $summary = (new CutListMaterialSummary)->summarize($result);
        self::assertSame(2, $summary['materiales'][0]['material_id']);
        self::assertSame(1, $summary['materiales'][0]['sin_formato_disponible']);
        self::assertNull($summary['materiales'][0]['hojas_adicionales_estimadas']);
    }

    public function testEmptyInputHasNoShortage(): void
    {
        $summary = (new CutListMaterialSummary)->summarize([]);
        self::assertSame([], $summary['piezas']);
        self::assertSame([], $summary['materiales']);
        self::assertSame(0.0, $summary['area_total_m2']);
    }

    public function testUsesSmallerFormatIfLargestDoesNotFit(): void
    {
        $result = $this->makeResult(1);
        $result['piezas'][0]['largo'] = 90;
        $result['piezas'][0]['ancho'] = 90;
        $result['piezas'][0]['orientaciones'] = [['largo'=>90,'ancho'=>90,'rotada'=>false]];
        $result['colocacion']['no_colocadas'] = [['pieza_id'=>1,'numero'=>1]];
        $result['hojas'] = [
            ['id'=>1,'numero'=>1,'largo'=>300,'ancho'=>50,'material_id'=>1],
            ['id'=>2,'numero'=>1,'largo'=>100,'ancho'=>100,'material_id'=>1],
        ];
        $summary = (new CutListMaterialSummary)->summarize($result, [
            1=>['unidad'=>'kg_hoja','valor'=>15],
            2=>['unidad'=>'kg_m2','valor'=>10],
        ]);
        self::assertSame(1, $summary['materiales'][0]['hojas_adicionales_estimadas']);
        self::assertSame(2, $summary['materiales'][0]['tipos_hoja_estimados'][0]['hoja_id']);
        self::assertEqualsWithDelta(8.1, $summary['peso_total_kg'], .000001);
    }

    public function testCalculationLimitReturnsUnknownRatherThanZero(): void
    {
        $result = $this->makeResult(1);
        $result['piezas'] = [];
        $result['colocacion']['no_colocadas'] = [];
        for ($i = 1; $i <= 2001; $i++) {
            $result['piezas'][] = ['id'=>1,'numero'=>$i,'largo'=>10,'ancho'=>10,'material_id'=>1,'orientaciones'=>[['largo'=>10,'ancho'=>10,'rotada'=>false]]];
            $result['colocacion']['no_colocadas'][] = ['pieza_id'=>1,'numero'=>$i];
        }
        $summary = (new CutListMaterialSummary)->summarize($result);
        self::assertNull($summary['materiales'][0]['hojas_adicionales_estimadas']);
        self::assertSame('limite_calculo', $summary['materiales'][0]['estado_estimacion']);
    }

    public function testExpiredTimeAndZeroSheetBudgetsDoNotRunOptimizer(): void
    {
        $service = new CutListMaterialSummary;
        $method = new ReflectionMethod($service, 'estimate');
        $piece = $this->makeResult(1)['piezas'];
        $sheet = ['id'=>1,'largo'=>305,'ancho'=>122,'material_id'=>1];
        $remaining = 200;
        $expired = hrtime(true) - 1;
        $args = [$piece,$sheet,[],&$remaining,$expired];
        self::assertNull($method->invokeArgs($service,$args));
        self::assertSame(200,$remaining);
        $remaining = 0;
        $args = [$piece,$sheet,[],&$remaining,hrtime(true) + 5_000_000_000];
        self::assertNull($method->invokeArgs($service,$args));
    }
}
