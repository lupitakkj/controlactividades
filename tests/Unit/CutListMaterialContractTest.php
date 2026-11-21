<?php

use App\Http\Controllers\MaterialController;
use Illuminate\Http\Request;
use Illuminate\Translation\ArrayLoader;
use Illuminate\Translation\Translator;
use Illuminate\Validation\Factory;
use Illuminate\Validation\PresenceVerifierInterface;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\TestCase;

/** Validación real de store; detiene la petición antes de cualquier modelo o SQL. */
final class CutListMaterialContractTest extends TestCase
{
    private function request(array $payload): Request
    {
        return new class($payload) extends Request {
            public array $validatedContract = [];

            public function __construct(array $payload)
            {
                parent::__construct([], $payload);
                $this->setMethod('POST');
            }

            public function validate(array $rules, ...$parameters)
            {
                $factory = new Factory(new Translator(new ArrayLoader, 'es'));
                $factory->setPresenceVerifier(new class implements PresenceVerifierInterface {
                    public function getCount($collection, $column, $value, $excludeId = null, $idColumn = null, array $extra = []) { return 0; }
                    public function getMultiCount($collection, $column, array $values, array $extra = []) { return 0; }
                });
                $this->validatedContract = $factory->make($this->all(), $rules)->validate();
                throw new RuntimeException('VALIDADO_SIN_PERSISTIR');
            }
        };
    }

    private function accepts(array $payload): array
    {
        $request = $this->request($payload);
        try {
            (new MaterialController)->store($request);
            self::fail('La prueba no debe llegar a persistencia.');
        } catch (RuntimeException $error) {
            self::assertSame('VALIDADO_SIN_PERSISTIR', $error->getMessage());
        }
        return $request->validatedContract;
    }

    public function testAcceptsDatabaseBoundariesAndNormalizesNameBeforeValidation(): void
    {
        $data = $this->accepts(['nombre' => str_repeat('A', 100), 'espesor' => '999999.99']);
        self::assertSame(100, mb_strlen($data['nombre']));
        self::assertSame('999999.99', $data['espesor']);
        $data = $this->accepts(['nombre' => '  MDF   sintético  ', 'espesor' => '0.01']);
        self::assertSame('MDF sintético', $data['nombre']);
        self::assertSame('0.01', $data['espesor']);
        self::assertSame('15', $this->accepts(['nombre' => 'MDF', 'espesor' => '15'])['espesor']);
    }

    public function testRejectsOversizedNamesAndUnrepresentableThicknessBeforePersistence(): void
    {
        foreach ([
            [['nombre' => str_repeat('A', 101), 'espesor' => '15'], 'nombre'],
            [['nombre' => '   ', 'espesor' => '15'], 'nombre'],
            [['nombre' => 'MDF', 'espesor' => '1000000'], 'espesor'],
            [['nombre' => 'MDF', 'espesor' => '0'], 'espesor'],
            [['nombre' => 'MDF', 'espesor' => '-1'], 'espesor'],
            [['nombre' => 'MDF', 'espesor' => '1.234'], 'espesor'],
            [['nombre' => 'MDF', 'espesor' => '0.001'], 'espesor'],
        ] as [$payload, $field]) {
            try {
                (new MaterialController)->store($this->request($payload));
                self::fail('Se aceptó un valor fuera del esquema.');
            } catch (ValidationException $error) {
                self::assertArrayHasKey($field, $error->errors());
            }
        }
    }
}
