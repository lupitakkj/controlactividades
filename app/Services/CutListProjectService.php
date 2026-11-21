<?php

namespace App\Services;

use App\Models\CutListProyecto;
use App\Models\Hoja;
use App\Models\Pieza;
use App\Models\User;
use App\Policies\CutListProyectoPolicy;
use Illuminate\Contracts\Validation\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CutListProjectService
{
    public function validate(array $payload, bool $requireVersion = false, bool $draft = false, ?Factory $factory = null): array
    {
        if ($draft && (!isset($payload['nombre']) || (is_string($payload['nombre']) && trim($payload['nombre']) === ''))) {
            $payload['nombre'] = 'Borrador';
        }
        $rules = [
            'nombre' => ($draft ? 'sometimes' : 'required').'|string|max:150',
            'descripcion' => 'nullable|string|max:3000',
            'version' => ($requireVersion ? 'required' : 'sometimes').'|integer|min:1|max:4294967294',
            'configuracion' => 'required|array:kerf,separar_materiales,considerar_grano,permitir_rotacion,lado_minimo_retal_cm,area_minima_retal_cm2,prioridad_optimizacion',
            'configuracion.prioridad_optimizacion' => 'sometimes|in:menor_cantidad_tableros,menor_desperdicio,mejores_retales',
            'configuracion.kerf' => 'required|numeric|min:0|max:5',
            'configuracion.separar_materiales' => 'required|boolean',
            'configuracion.considerar_grano' => 'required|boolean',
            'configuracion.permitir_rotacion' => 'required|boolean',
            'configuracion.lado_minimo_retal_cm' => 'sometimes|numeric|min:0|max:100000|decimal:0,2',
            'configuracion.area_minima_retal_cm2' => 'sometimes|numeric|min:0|max:10000000000|decimal:0,2',
            'piezas' => 'present|array|max:200',
            'hojas' => 'present|array|max:200',
        ];
        foreach (['piezas', 'hojas'] as $type) {
            $extra = $type === 'piezas' ? 'direccion_grano,permitir_rotacion' : 'peso_valor,peso_unidad';
            $rules[$type.'.*'] = 'array:id,largo,ancho,cantidad,material_id,material_nombre,material_espesor,etiqueta,'.$extra;
            $rules[$type.'.*.id'] = 'required|integer|min:1|max:1000000|distinct';
            $rules[$type.'.*.largo'] = 'required|numeric|min:0.01|max:100000|decimal:0,2';
            $rules[$type.'.*.ancho'] = 'required|numeric|min:0.01|max:100000|decimal:0,2';
            $rules[$type.'.*.cantidad'] = 'required|integer|min:1|max:'.($type === 'piezas' ? '2000' : '200');
            $rules[$type.'.*.material_id'] = 'nullable|integer|min:1|max:9223372036854775807';
            $rules[$type.'.*.material_nombre'] = 'required|string|max:150';
            $rules[$type.'.*.material_espesor'] = 'nullable|numeric|min:0.0001|max:100000|decimal:0,4';
            $rules[$type.'.*.etiqueta'] = 'nullable|string|max:150';
        }
        $rules['piezas.*.direccion_grano'] = 'required|in:horizontal,vertical,indiferente';
        $rules['piezas.*.permitir_rotacion'] = 'required|boolean';
        $rules['hojas.*.peso_valor'] = 'nullable|numeric|min:0.000001|max:1000000|decimal:0,6';
        $rules['hojas.*.peso_unidad'] = 'nullable|in:kg_hoja,kg_m2';
        $validator = $factory ? $factory->make($payload, $rules) : Validator::make($payload, $rules);
        $validator->after(function ($validator) use ($payload) {
            foreach (array_diff(array_keys($payload), ['nombre', 'descripcion', 'version', 'configuracion', 'piezas', 'hojas', '_token']) as $field) {
                $validator->errors()->add((string) $field, 'Campo no permitido. El propietario lo determina la sesión.');
            }
            foreach (['piezas' => 2000, 'hojas' => 200] as $type => $limit) {
                $total = 0;
                foreach (is_array($payload[$type] ?? null) ? $payload[$type] : [] as $index => $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $total += is_numeric($row['cantidad'] ?? null) ? (float) $row['cantidad'] : 0;
                    foreach (['largo', 'ancho', 'material_espesor', 'peso_valor'] as $field) {
                        if (isset($row[$field]) && is_numeric($row[$field]) && !is_finite((float) $row[$field])) {
                            $validator->errors()->add("$type.$index.$field", 'El valor debe ser finito.');
                        }
                    }
                    if ($type === 'hojas' && (($row['peso_valor'] ?? null) === null) !== (($row['peso_unidad'] ?? null) === null)) {
                        $validator->errors()->add("hojas.$index.peso_valor", 'Indica valor y unidad de peso juntos, o deja ambos vacíos.');
                    }
                }
                if ($total > $limit) {
                    $validator->errors()->add($type, "Se permiten como máximo $limit unidades en total.");
                }
            }
        });
        $data = $validator->validate();
        $data['nombre'] = trim($data['nombre'] ?? 'Borrador');
        if ($data['nombre'] === '') {
            // No permite nombres que solo contienen espacios tras normalizar.
            $validator->errors()->add('nombre', 'Escribe un nombre de proyecto.');
            throw new \Illuminate\Validation\ValidationException($validator);
        }
        $data['descripcion'] = $data['descripcion'] ?? null;
        $data['configuracion'] = [
            'prioridad_optimizacion' => $data['configuracion']['prioridad_optimizacion'] ?? 'menor_cantidad_tableros',
            'kerf' => (float) $data['configuracion']['kerf'],
            'separar_materiales' => (bool) $data['configuracion']['separar_materiales'],
            'considerar_grano' => (bool) $data['configuracion']['considerar_grano'],
            'permitir_rotacion' => (bool) $data['configuracion']['permitir_rotacion'],
            'lado_minimo_retal_cm' => (float) ($data['configuracion']['lado_minimo_retal_cm'] ?? 10.0),
            'area_minima_retal_cm2' => (float) ($data['configuracion']['area_minima_retal_cm2'] ?? 100.0),
        ];
        foreach (['piezas', 'hojas'] as $type) {
            $data[$type] = array_values(array_map(function ($row) use ($type) {
                $normalized = [
                    'id' => (int) $row['id'], 'largo' => (float) $row['largo'], 'ancho' => (float) $row['ancho'],
                    'cantidad' => (int) $row['cantidad'], 'material_id' => isset($row['material_id']) ? (int) $row['material_id'] : null,
                    'material_nombre' => $row['material_nombre'], 'material_espesor' => isset($row['material_espesor']) ? (float) $row['material_espesor'] : null,
                    'etiqueta' => $row['etiqueta'] ?? null,
                ];
                return $type === 'piezas'
                    ? $normalized + ['direccion_grano' => $row['direccion_grano'], 'permitir_rotacion' => (bool) $row['permitir_rotacion']]
                    : $normalized + ['peso_valor' => isset($row['peso_valor']) ? (float) $row['peso_valor'] : null, 'peso_unidad' => $row['peso_unidad'] ?? null];
            }, $data[$type]));
        }
        return $data;
    }

    public function list(User $user, string $search = ''): array
    {
        $query = $this->accessible($user)->with('propietario:id,name');
        if ($search !== '') {
            $query->where('nombre', 'like', '%'.addcslashes($search, '%_\\').'%');
        }
        return $query->orderByDesc('updated_at')->orderByDesc('id')->limit(200)->get()->map(fn ($project) => $this->header($project))->all();
    }

    public function load(User $user, int $id): array
    {
        // Mantener cabecera, versión e hijos en la misma lectura coherente.
        // El guardado toma lockForUpdate sobre esa misma cabecera.
        return DB::transaction(fn () => $this->dto(
            $this->accessible($user)->sharedLock()->with(['propietario:id,name', 'piezas', 'hojas'])->findOrFail($id)
        ));
    }

    public function create(User $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data) {
            $project = CutListProyecto::create([
                'usuario_id' => $user->getKey(), 'nombre' => $data['nombre'], 'descripcion' => $data['descripcion'],
                'configuracion' => $data['configuracion'], 'version' => 1,
            ]);
            $this->replaceRows($project, $data);
            return $this->dto($project->load(['propietario:id,name', 'piezas', 'hojas']));
        });
    }

    public function update(User $user, int $id, array $data): array
    {
        return DB::transaction(function () use ($user, $id, $data) {
            $project = $this->accessible($user)->lockForUpdate()->findOrFail($id);
            if ((int) $project->version !== (int) $data['version']) {
                throw new ConflictHttpException('El proyecto cambió en otra sesión. Recarga o guarda una copia.');
            }
            $project->fill(['nombre' => $data['nombre'], 'descripcion' => $data['descripcion'], 'configuracion' => $data['configuracion'], 'version' => $project->version + 1]);
            $project->save();
            $this->replaceRows($project, $data);
            return $this->dto($project->load(['propietario:id,name', 'piezas', 'hojas']));
        });
    }

    private function accessible(User $user)
    {
        $query = CutListProyecto::query();
        if (!(new CutListProyectoPolicy)->isAdministrator($user)) {
            $query->where('usuario_id', $user->getKey());
        }
        return $query;
    }

    private function replaceRows(CutListProyecto $project, array $data): void
    {
        foreach (['piezas', 'hojas'] as $type) {
            // La relación impone proyecto_id; nunca se localizan hijos por ID global.
            $project->{$type}()->delete();
            foreach ($data[$type] as $row) {
                $row['clave_local'] = $row['id'];
                unset($row['id']);
                $project->{$type}()->create($row);
            }
        }
    }

    private function header(CutListProyecto $project): array
    {
        return [
            'id' => (int) $project->getKey(), 'usuario_id' => (int) $project->usuario_id,
            'propietario' => ['id' => (int) $project->usuario_id, 'nombre' => $project->propietario?->name],
            'nombre' => $project->nombre, 'descripcion' => $project->descripcion, 'version' => (int) $project->version,
            'updated_at' => $project->updated_at?->toIso8601String(),
        ];
    }

    public function dto(CutListProyecto $project): array
    {
        $result = $this->header($project) + ['configuracion' => $project->configuracion];
        foreach (['piezas', 'hojas'] as $type) {
            $result[$type] = $project->{$type}->sortBy('clave_local')->values()->map(function ($row) use ($type) {
                $fields = ['largo', 'ancho', 'cantidad', 'material_id', 'material_nombre', 'material_espesor', 'etiqueta'];
                $fields = array_merge($fields, $type === 'piezas' ? ['direccion_grano', 'permitir_rotacion'] : ['peso_valor', 'peso_unidad']);
                return ['id' => (int) $row->clave_local] + $row->only($fields);
            })->all();
        }
        return $result;
    }

    public function optimizerInput(array $data): array
    {
        $identities = [];
        $convert = function (array $row) use (&$identities) {
            // La instantánea define la identidad; no mezcla materiales ausentes
            // del catálogo ni espesores históricos distintos con ID coincidente.
            $signature = json_encode([$row['material_id'], $row['material_nombre'], $row['material_espesor']], JSON_THROW_ON_ERROR);
            $identities[$signature] ??= count($identities) + 1;
            return (object) [
                'id' => $row['id'], 'largo' => $row['largo'], 'ancho' => $row['ancho'], 'cantidad' => $row['cantidad'],
                'material_id' => $identities[$signature],
                'material' => (object) ['nombre' => $row['material_nombre'], 'espesor' => $row['material_espesor']],
                'etiqueta' => $row['etiqueta'], 'direccion_grano' => $row['direccion_grano'] ?? 'indiferente',
                'permitir_rotacion' => $row['permitir_rotacion'] ?? false,
            ];
        };
        $pieces = array_map($convert, $data['piezas']);
        $sheets = array_map($convert, $data['hojas']);
        $weights = [];
        foreach ($data['hojas'] as $row) {
            if ($row['peso_valor'] !== null) {
                $weights[$row['id']] = ['valor' => $row['peso_valor'], 'unidad' => $row['peso_unidad']];
            }
        }
        return [$pieces, $sheets, $data['configuracion'], $weights];
    }

    /** Lectura explícita del legado: devuelve solo un borrador, nunca lo guarda. */
    public function legacyDraft(User $user): array
    {
        if (!(new CutListProyectoPolicy)->isAdministrator($user)) {
            throw new HttpException(403, 'Solo Administrador puede copiar los datos anteriores de CutList.');
        }

        $pieces = Pieza::with('material')->where('activo', 1)->orderBy('id')->limit(201)->get();
        $sheets = Hoja::with('material')->where('cantidad', '>', 0)->orderBy('id')->limit(201)->get();
        if ($pieces->count() > 200 || $sheets->count() > 200) {
            throw new HttpException(422, 'Los datos anteriores superan 200 filas por tipo. No se copió una parte ni se guardó ningún proyecto.');
        }

        $convert = function ($row, int $index, bool $piece): array {
            if (!$row->material) {
                throw new HttpException(422, 'Hay datos anteriores sin material de referencia. Revisa el catálogo antes de copiar; no se guardó ningún proyecto.');
            }
            $snapshot = [
                'id' => $index + 1,
                'largo' => (float) $row->largo,
                'ancho' => (float) $row->ancho,
                'cantidad' => (int) $row->cantidad,
                'material_id' => (int) $row->material_id,
                'material_nombre' => $row->material->nombre,
                'material_espesor' => $row->material->espesor === null ? null : (float) $row->material->espesor,
                'etiqueta' => $row->etiqueta,
            ];

            return $piece
                ? $snapshot + ['direccion_grano' => $row->direccion_grano, 'permitir_rotacion' => (bool) $row->permitir_rotacion]
                : $snapshot + ['peso_valor' => null, 'peso_unidad' => null];
        };
        $draft = [
            'nombre' => 'Datos anteriores de CutList',
            'descripcion' => null,
            'configuracion' => ['kerf' => 0.3, 'separar_materiales' => true, 'considerar_grano' => true, 'permitir_rotacion' => true, 'lado_minimo_retal_cm' => 10.0, 'area_minima_retal_cm2' => 100.0],
            'piezas' => $pieces->values()->map(fn ($row, $index) => $convert($row, $index, true))->all(),
            'hojas' => $sheets->values()->map(fn ($row, $index) => $convert($row, $index, false))->all(),
        ];

        // Validación completa también rechaza totales excesivos y datos incompatibles,
        // sin truncarlos ni modificar las tablas originales.
        return $this->validate($draft) + ['id' => null, 'version' => null, 'usuario_id' => null, 'propietario' => null];
    }
}
