<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaterialController extends Controller
{
    public function index()
    {
        $materiales = Materia::where('activo', 1)
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $materiales
        ]);
    }

    public function show($id)
    {
        $material = Materia::find($id);

        if (!$material) {
            return response()->json([
                'success' => false,
                'message' => 'Material no encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $material
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['nombre' => $this->normalizar($request->input('nombre'))]);
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('materiales', 'nombre')],
            'espesor' => ['required', 'numeric', 'gt:0', 'max:999999.99', 'decimal:0,2'],
        ]);

        $material = Materia::create([
            'nombre' => $datos['nombre'],
            'espesor' => $datos['espesor'],
            'activo' => 1,
        ]);

        return response()->json(['success' => true, 'data' => $material], 201);
    }

    public function update(Request $request, int $id)
    {
        $material = Materia::findOrFail($id);
        $request->merge(['nombre' => $this->normalizar($request->input('nombre'))]);
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', Rule::unique('materiales', 'nombre')->ignore($material->id)],
        ]);

        $material->update(['nombre' => $datos['nombre']]);
        return response()->json(['success' => true, 'data' => $material->fresh()]);
    }

    private function normalizar(mixed $valor): mixed
    {
        return is_string($valor) ? trim(preg_replace('/\s+/u', ' ', $valor)) : $valor;
    }
}
