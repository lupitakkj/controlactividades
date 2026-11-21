<?php
use App\Services\CutListOptimizer;
use Illuminate\Container\Container;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

final class CutListOptimizerTest extends TestCase
{
    private function invoke(string $method, ...$args): mixed
    {
        return (new ReflectionMethod(CutListOptimizer::class, $method))->invoke(new CutListOptimizer, ...$args);
    }

    public function testOrientationMatrix(): void
    {
        foreach (['horizontal', 'vertical', 'indiferente'] as $grain) {
            foreach ([false, true] as $consider) {
                foreach ([false, true] as $global) {
                    foreach ([false, true] as $individual) {
                        $piece = ['largo'=>10, 'ancho'=>20, 'direccion_grano'=>$grain, 'permitir_rotacion'=>$individual];
                        $actual = $this->invoke('obtenerOrientaciones', $piece, ['considerar_grano'=>$consider, 'permitir_rotacion'=>$global]);
                        $canRotate = $global && $individual;
                        $expected = $consider && $grain === 'vertical'
                            ? ($canRotate ? [true] : [])
                            : (($canRotate && (!$consider || $grain === 'indiferente')) ? [false, true] : [false]);
                        self::assertSame($expected, array_column($actual, 'rotada'));
                        foreach ($actual as $orientation) {
                            self::assertSame($orientation['rotada'] ? 20 : 10, $orientation['largo']);
                            self::assertSame($orientation['rotada'] ? 10 : 20, $orientation['ancho']);
                        }
                    }
                }
            }
        }
    }

    public function testKerfAndBounds(): void
    {
        $sheet = [['id'=>1, 'numero'=>1, 'largo'=>20, 'ancho'=>20]];
        $a = ['pieza_id'=>1, 'etiqueta'=>'A', 'hoja_id'=>1, 'hoja_numero'=>1, 'x'=>0, 'y'=>0, 'largo'=>10, 'ancho'=>10];
        foreach ([[10.1,0.3,false],[10.3,0.3,true],[10,0,true],[9,0,false]] as [$x,$kerf,$valid]) {
            $b = array_replace($a, ['pieza_id'=>2, 'x'=>$x, 'largo'=>5]);
            self::assertSame($valid, $this->invoke('validarColocacion', [$a,$b], $sheet, $kerf) === []);
        }
        self::assertSame([], $this->invoke('validarColocacion', [array_replace($a,['largo'=>20,'ancho'=>20])], $sheet, .3));
        self::assertNotEmpty($this->invoke('validarColocacion', [array_replace($a,['largo'=>21])], $sheet, .3));
        foreach ([[10.1,false],[10.3,true]] as [$y,$valid]) {
            $b = array_replace($a,['pieza_id'=>2,'y'=>$y,'ancho'=>5]);
            self::assertSame($valid,$this->invoke('validarColocacion',[$a,$b],$sheet,.3) === []);
        }
        $sheet[] = array_replace($sheet[0],['numero'=>2]);
        self::assertSame([],$this->invoke('validarColocacion',[$a,array_replace($a,['hoja_numero'=>2])],$sheet,.3));
    }

    private function optimize(int $quantity, bool $rotate, string $grain = 'indiferente', int $stock = 100, float $length = 108, float $width = 87.2): array
    {
        $oldApp = Facade::getFacadeApplication();
        Facade::clearResolvedInstances();
        Facade::setFacadeApplication(new Container);
        Log::swap(new Illuminate\Log\Logger(new NullLogger));
        try {
            return (new CutListOptimizer)->optimizar(
                [(object)['id'=>1,'cantidad'=>$quantity,'largo'=>$length,'ancho'=>$width,'material_id'=>1,'material'=>null,'etiqueta'=>'Sintetica','direccion_grano'=>$grain,'permitir_rotacion'=>$rotate]],
                [(object)['id'=>1,'cantidad'=>$stock,'largo'=>305,'ancho'=>122,'material_id'=>1,'material'=>null,'etiqueta'=>'Hoja sintetica']],
                ['kerf'=>.3,'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>$rotate]
            );
        } finally {
            Facade::clearResolvedInstances();
            Facade::setFacadeApplication($oldApp);
        }
    }

    public function testReferenceWithRotation(): void
    {
        $r=$this->optimize(99,true);
        self::assertCount(99,$r['colocacion']['colocadas']);
        self::assertCount(0,$r['colocacion']['no_colocadas']);
        self::assertCount(33,array_unique(array_column($r['colocacion']['colocadas'],'hoja_numero')));
        self::assertTrue($r['validacion']['correcta']);
        self::assertCount(99,array_unique(array_column($r['colocacion']['colocadas'],'numero')));
    }

    public function testReferenceWithoutRotation(): void
    {
        $r=$this->optimize(99,false);
        self::assertCount(99,$r['colocacion']['colocadas']);
        self::assertCount(50,array_unique(array_column($r['colocacion']['colocadas'],'hoja_numero')));
        self::assertTrue($r['validacion']['correcta']);
    }

    public function testIncompatibleGrainPreservesQuantity(): void
    {
        $r=$this->optimize(2,false,'vertical',1);
        self::assertCount(2,$r['piezas']);
        self::assertCount(0,$r['colocacion']['colocadas']);
        self::assertCount(2,$r['colocacion']['no_colocadas']);
        self::assertSame(['grano_incompatible_con_rotacion'],array_values(array_unique(array_column($r['colocacion']['no_colocadas'],'motivo'))));
    }

    public function testInsufficientStockAndOversize(): void
    {
        $r=$this->optimize(4,true,'indiferente',1);
        self::assertSame(4,count($r['colocacion']['colocadas'])+count($r['colocacion']['no_colocadas']));
        self::assertCount(1,$r['colocacion']['no_colocadas']);
        $r=$this->optimize(1,true,'indiferente',1,400,400);
        self::assertCount(1,$r['colocacion']['no_colocadas']);
    }
}

