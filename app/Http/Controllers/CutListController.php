<?php

namespace App\Http\Controllers;

use App\Models\Pieza;
use App\Models\Hoja;
use Illuminate\Http\Request;
use App\Services\CutListOptimizer;
use App\Services\CutListMaterialSummary;

class CutListController extends Controller
{
    public function optimizar(
    Request $request,
    CutListOptimizer $optimizer
) {
    $datos = $request->validate([
        'kerf' => 'required|numeric|min:0|max:5',

        'separar_materiales' =>
            'required|boolean',

        'considerar_grano' =>
            'required|boolean',

        'permitir_rotacion' =>
            'required|boolean',
        'pesos_hojas' => 'sometimes|array|max:200',
        'pesos_hojas.*' => 'array:unidad,valor',
        'pesos_hojas.*.unidad' => 'required|in:kg_hoja,kg_m2',
        'pesos_hojas.*.valor' => 'required|numeric|gt:0|max:1000000',
    ]);


    // ==========================================
    // OBTENER PIEZAS
    // ==========================================

    $piezas = Pieza::with('material')
        ->where('activo', 1)
        ->orderBy('id')
        ->get();


    // ==========================================
    // OBTENER HOJAS
    // ==========================================

    $hojas = Hoja::with('material')
        ->where('cantidad', '>', 0)
        ->orderBy('id')
        ->get();


    // ==========================================
    // EJECUTAR MOTOR
    // ==========================================

    $pesosHojas = $datos['pesos_hojas'] ?? [];
    unset($datos['pesos_hojas']);
    $resultado = $optimizer->optimizar(
        $piezas,
        $hojas,
        $datos
    );
    $resultado['resumen_materiales'] = (new CutListMaterialSummary)->summarize($resultado, $pesosHojas);


    return response()->json([
        'success' => true,

        'message' =>
            'Motor de optimización ejecutado. Las dimensiones y el kerf se interpretan en centímetros (cm).',

        'resultado' => $resultado,
    ]);
}
}
