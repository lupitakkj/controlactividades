<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\CutListMaterialSummary;
use App\Services\CutListOptimizer;
use App\Services\CutListProjectService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CutListProyectoController extends Controller
{
    public function __construct(private CutListProjectService $projects)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $search = $request->query('q', '');
        if (!is_string($search) || mb_strlen($search) > 150) {
            return $this->json(['success' => false, 'message' => 'La búsqueda debe tener como máximo 150 caracteres.'], 422);
        }

        return $this->storage(fn () => $this->json([
            'success' => true,
            'data' => $this->projects->list($user, trim($search)),
            'meta' => ['limite' => 200, 'orden' => 'actualizados_recientes'],
        ]));
    }

    public function store(Request $request): JsonResponse
    {
        $user = $this->user($request);
        $data = $this->projects->validate($request->all());

        return $this->storage(fn () => $this->json([
            'success' => true,
            'data' => $this->projects->create($user, $data),
        ], 201));
    }

    public function show(Request $request, int $proyecto): JsonResponse
    {
        $user = $this->user($request);

        return $this->storage(fn () => $this->json([
            'success' => true,
            'data' => $this->projects->load($user, $proyecto),
        ]));
    }

    public function update(Request $request, int $proyecto): JsonResponse
    {
        $user = $this->user($request);
        $data = $this->projects->validate($request->all(), requireVersion: true);

        return $this->storage(fn () => $this->json([
            'success' => true,
            'data' => $this->projects->update($user, $proyecto, $data),
        ]));
    }

    public function optimizar(Request $request, CutListOptimizer $optimizer): JsonResponse
    {
        $this->user($request);
        $data = $this->projects->validate($request->all(), draft: true);
        [$pieces, $sheets, $config, $weights] = $this->projects->optimizerInput($data);
        $result = $optimizer->optimizar($pieces, $sheets, $config);
        $result['resumen_materiales'] = (new CutListMaterialSummary)->summarize($result, $weights);

        return $this->json(['success' => true, 'resultado' => $result]);
    }

    public function importarLegado(Request $request): JsonResponse
    {
        $user = $this->user($request);

        return $this->storage(fn () => $this->json([
            'success' => true,
            'data' => $this->projects->legacyDraft($user),
        ]));
    }

    private function user(Request $request): User
    {
        $user = $request->user();
        if (!$user instanceof User || (int) $user->getKey() <= 0) {
            throw new HttpException(401, 'Inicia sesión para usar proyectos de CutList.');
        }

        return $user;
    }

    private function storage(callable $action): JsonResponse
    {
        try {
            return $action();
        } catch (QueryException $error) {
            if (($error->errorInfo[1] ?? null) === 1146 || (string) $error->getCode() === '42S02') {
                return $this->json([
                    'success' => false,
                    'message' => 'La estructura de proyectos está pendiente de aplicar. Conserva el borrador y solicita la aplicación del SQL revisado.',
                    'code' => 'cutlist_project_schema_pending',
                ], 503);
            }

            // No devolver SQL, bindings o detalles del servidor aunque APP_DEBUG esté activo.
            // El middleware de auditoría conserva el estado HTTP, sin añadir aquí el payload.
            return $this->json([
                'success' => false,
                'message' => 'No se pudo completar la operación de almacenamiento. Conserva el borrador y solicita una revisión.',
                'code' => 'cutlist_project_storage_error',
            ], 500);
        }
    }

    private function json(array $payload, int $status = 200): JsonResponse
    {
        return new JsonResponse($payload, $status, ['Cache-Control' => 'private, no-store']);
    }
}
