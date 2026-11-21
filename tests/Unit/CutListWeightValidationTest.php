<?php

use App\Http\Controllers\CutListController;
use App\Services\CutListOptimizer;
use Illuminate\Http\Request;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\TestCase;

final class CutListWeightValidationTest extends TestCase
{
    public function testActualControllerRulesBeforeAnyQuery(): void
    {
        $valid = ['kerf'=>.3,'separar_materiales'=>true,'considerar_grano'=>true,'permitir_rotacion'=>true];
        $cases = [
            [[], true],
            [['pesos_hojas'=>[]], true],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_hoja','valor'=>37.21]]], true],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2','valor'=>10]]], true],
            [['pesos_hojas'=>[1=>['unidad'=>'kg','valor'=>10]]], false],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2','valor'=>0]]], false],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2','valor'=>-1]]], false],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2','valor'=>'abc']]], false],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2']]], false],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2','valor'=>1000001]]], false],
            [['pesos_hojas'=>[1=>['unidad'=>'kg_m2','valor'=>10,'extra'=>'invalid']]], false],
            [['pesos_hojas'=>'invalid'], false],
            [['pesos_hojas'=>array_fill(0,201,['unidad'=>'kg_m2','valor'=>10])], false],
        ];
        foreach ($cases as [$extra,$expected]) {
            // Execute actual controller validation, then stop BEFORE Eloquent.
            $request = new class(array_replace($valid,$extra)) extends Request {
                public function validate(array $rules): array
                {
                    $factory = new Factory(new Translator(new ArrayLoader, 'en'));
                    $factory->make($this->all(),$rules)->validate();
                    throw new LogicException('validation_passed_before_queries');
                }
            };
            try {
                (new CutListController)->optimizar($request,new CutListOptimizer);
                self::fail('Boundary guard did not stop controller');
            } catch (ValidationException $e) {
                self::assertFalse($expected);
                self::assertNotEmpty($e->errors());
            } catch (LogicException $e) {
                self::assertTrue($expected);
                self::assertSame('validation_passed_before_queries',$e->getMessage());
            }
        }
    }
}
