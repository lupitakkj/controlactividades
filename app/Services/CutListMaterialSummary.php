<?php

namespace App\Services;

/**
 * Resumen dimensional sin persistencia. Las dimensiones del motor están en cm.
 * El peso se estima por superficie: no modifica el acomodo ni incluye retales.
 */
class CutListMaterialSummary
{
    private const MAX_PIECES = 2000;
    private const MAX_ADDITIONAL_SHEETS = 200;

    public function summarize(array $resultado, array $pesosHojas = []): array
    {
        $piezas = $resultado['piezas'] ?? [];
        $hojas = $resultado['hojas'] ?? [];
        $pendientes = $resultado['colocacion']['no_colocadas'] ?? [];
        $formatos = [];
        foreach ($hojas as $hoja) {
            // El motor expande una fila por hoja física; el peso es por formato.
            $formatos[(string) $hoja['material_id']][(string) $hoja['id']] = $hoja;
        }

        $densidades = [];
        $avisos = [];
        foreach ($formatos as $materialId => $tipos) {
            [$densidades[$materialId], $aviso] = $this->density($tipos, $pesosHojas);
            if ($aviso !== null) {
                $avisos[] = ['material_id' => $materialId, 'mensaje' => $aviso];
            }
        }

        $filas = [];
        $materiales = [];
        $porUnidad = [];
        $areaTotal = 0.0;
        $pesoConocido = 0.0;
        $pesoCompleto = true;
        foreach ($piezas as $pieza) {
            $materialId = (string) $pieza['material_id'];
            $piezaId = (string) $pieza['id'];
            $porUnidad[$piezaId . ':' . $pieza['numero']] = $pieza;
            $area = $this->area($pieza);
            if (!array_key_exists($materialId, $densidades)) {
                $densidades[$materialId] = null;
                $avisos[] = [
                    'material_id' => $pieza['material_id'],
                    'mensaje' => 'Peso no disponible: no hay un formato de hoja de referencia para este material.',
                ];
            }
            $densidad = $densidades[$materialId] ?? null;
            $peso = $densidad === null ? null : $area * $densidad;
            $areaTotal += $area;
            if ($peso === null) {
                $pesoCompleto = false;
            } else {
                $pesoConocido += $peso;
            }
            $key = $materialId . ':' . $piezaId;
            if (!isset($filas[$key])) {
                $filas[$key] = [
                    'pieza_id' => $pieza['id'],
                    'material_id' => $pieza['material_id'],
                    'etiqueta' => $pieza['etiqueta'] ?? '',
                    'cantidad' => 0,
                    'area_unitaria_m2' => $area,
                    'area_total_m2' => 0.0,
                    'peso_unitario_kg' => $peso,
                    'peso_total_kg' => $peso === null ? null : 0.0,
                ];
            }
            $filas[$key]['cantidad']++;
            $filas[$key]['area_total_m2'] += $area;
            if ($peso !== null) {
                $filas[$key]['peso_total_kg'] += $peso;
            }
            $materiales[$materialId] ??= [
                'material_id' => $pieza['material_id'],
                'material' => $pieza['material'] ?? null,
                'piezas_pendientes' => 0,
                'area_pendiente_m2' => 0.0,
                'incompatibles_grano' => 0,
                'incompatibles_dimension' => 0,
                'sin_formato_disponible' => 0,
                'hojas_adicionales_estimadas' => 0,
                'estado_estimacion' => 'sin_pendientes',
                'tipos_hoja_estimados' => [],
                'avisos' => [],
            ];
        }

        $grupos = [];
        foreach ($pendientes as $pendiente) {
            $key = (string) $pendiente['pieza_id'] . ':' . $pendiente['numero'];
            $pieza = $porUnidad[$key] ?? null;
            if ($pieza === null) {
                // No inferir geometría ni permisos de una unidad desconocida.
                $avisos[] = ['mensaje' => 'Hay una pieza pendiente sin datos geométricos de referencia.'];
                continue;
            }
            $materialId = (string) $pieza['material_id'];
            $resumen = &$materiales[$materialId];
            $resumen['piezas_pendientes']++;
            $resumen['area_pendiente_m2'] += $this->area($pieza);
            $resumen['hojas_adicionales_estimadas'] = null;
            $resumen['estado_estimacion'] = 'pendiente';
            if (($pieza['orientaciones'] ?? []) === []) {
                $resumen['incompatibles_grano']++;
                continue;
            }
            $tipos = array_values($formatos[$materialId] ?? []);
            if ($tipos === []) {
                $resumen['sin_formato_disponible']++;
                continue;
            }
            // Preferir el mayor formato en el que esta unidad realmente cabe.
            usort($tipos, fn ($a, $b) => $this->area($b) <=> $this->area($a));
            $elegido = null;
            foreach ($tipos as $tipo) {
                foreach ($pieza['orientaciones'] as $orientacion) {
                    if ($orientacion['largo'] <= $tipo['largo'] + 0.000001
                        && $orientacion['ancho'] <= $tipo['ancho'] + 0.000001) {
                        $elegido = $tipo;
                        break 2;
                    }
                }
            }
            if ($elegido === null) {
                $resumen['incompatibles_dimension']++;
                continue;
            }
            $grupoKey = $materialId . ':' . $elegido['id'];
            $grupos[$grupoKey] ??= ['material_id' => $materialId, 'hoja' => $elegido, 'piezas' => []];
            $grupos[$grupoKey]['piezas'][] = $pieza;
        }
        unset($resumen);

        $totalEstimadas = [];
        $estimacionFallida = [];
        $presupuestoHojas = self::MAX_ADDITIONAL_SHEETS;
        $limiteTiempo = hrtime(true) + 5_000_000_000;
        foreach ($grupos as $grupo) {
            $materialId = $grupo['material_id'];
            if (count($pendientes) > self::MAX_PIECES || hrtime(true) >= $limiteTiempo) {
                $estimacionFallida[$materialId] = 'limite_calculo';
                continue;
            }
            $estimacion = $this->estimate(
                $grupo['piezas'],
                $grupo['hoja'],
                $resultado['configuracion'] ?? [],
                $presupuestoHojas,
                $limiteTiempo
            );
            if ($estimacion === null) {
                $estimacionFallida[$materialId] = 'limite_o_distribucion_pendiente';
                continue;
            }
            $totalEstimadas[$materialId] = ($totalEstimadas[$materialId] ?? 0) + $estimacion;
            $materiales[$materialId]['tipos_hoja_estimados'][] = [
                'hoja_id' => $grupo['hoja']['id'],
                'largo' => $grupo['hoja']['largo'],
                'ancho' => $grupo['hoja']['ancho'],
                'hojas_adicionales' => $estimacion,
            ];
        }

        foreach ($materiales as $materialId => &$resumen) {
            if ($resumen['piezas_pendientes'] === 0) {
                continue;
            }
            $incompatibles = $resumen['incompatibles_grano'] + $resumen['incompatibles_dimension']
                + $resumen['sin_formato_disponible'];
            if (isset($estimacionFallida[$materialId])) {
                $resumen['estado_estimacion'] = $estimacionFallida[$materialId];
                $resumen['avisos'][] = 'Estimación pendiente: se alcanzó el límite de cálculo o no se pudo completar una distribución válida.';
            } elseif (isset($totalEstimadas[$materialId])) {
                $resumen['hojas_adicionales_estimadas'] = $totalEstimadas[$materialId];
                $resumen['estado_estimacion'] = $incompatibles > 0 ? 'estimado_parcial' : 'estimado';
                $resumen['avisos'][] = 'Estimación geométrica para las piezas compatibles y formatos indicados; no garantiza el mínimo global.';
            } else {
                $resumen['estado_estimacion'] = 'incompatible_o_sin_formato';
            }
            if ($incompatibles > 0) {
                $resumen['avisos'][] = 'Las piezas incompatibles o sin formato no se resuelven comprando más hojas iguales; revisar medidas, grano y giro.';
            }
        }
        unset($resumen);

        return [
            'piezas' => array_values($filas),
            'materiales' => array_values($materiales),
            'area_total_m2' => $areaTotal,
            'peso_total_kg' => $pesoCompleto ? $pesoConocido : null,
            'peso_conocido_kg' => $pesoConocido,
            'avisos' => $avisos,
        ];
    }

    private function area(array $rect): float
    {
        return (float) $rect['largo'] * (float) $rect['ancho'] / 10000;
    }

    private function density(array $formatos, array $pesos): array
    {
        $densidades = [];
        foreach ($formatos as $hoja) {
            $dato = $pesos[$hoja['id']] ?? null;
            $valor = $dato['valor'] ?? null;
            if (!is_numeric($valor) || !is_finite((float) $valor) || (float) $valor <= 0
                || !in_array($dato['unidad'] ?? null, ['kg_hoja', 'kg_m2'], true)
                || $this->area($hoja) <= 0) {
                return [null, 'Peso no disponible: falta una referencia válida para una hoja de este material.'];
            }
            $densidades[] = $dato['unidad'] === 'kg_hoja'
                ? (float) $valor / $this->area($hoja) : (float) $valor;
        }
        if ($densidades === []) {
            return [null, 'Peso no disponible: no hay referencias de hojas para este material.'];
        }
        $primera = $densidades[0];
        foreach ($densidades as $densidad) {
            if (abs($densidad - $primera) > max(0.000001, abs($primera) * 0.000001)) {
                return [null, 'Peso no disponible: las referencias de este material son contradictorias.'];
            }
        }
        return [$primera, null];
    }

    private function estimate(array $piezas, array $hoja, array $configuracion, int &$presupuestoHojas, int $limiteTiempo): ?int
    {
        $configuracion = array_merge([
            'kerf' => 0.0,
            'separar_materiales' => true,
            'considerar_grano' => true,
            'permitir_rotacion' => false,
        ], $configuracion);
        $pendientes = [];
        foreach ($piezas as $i => $pieza) {
            // ID sintético único por unidad permite descontar sin ambigüedad.
            $pendientes[$i + 1] = (object) [
                'id' => $i + 1,
                'cantidad' => 1,
                'largo' => $pieza['largo'],
                'ancho' => $pieza['ancho'],
                'material_id' => $pieza['material_id'],
                'material' => null,
                'etiqueta' => '',
                'direccion_grano' => $pieza['direccion_grano'] ?? 'indiferente',
                'permitir_rotacion' => $pieza['permitir_rotacion'] ?? false,
            ];
        }
        $hojaSintetica = (object) [
            'id' => 1, 'cantidad' => 1,
            'largo' => $hoja['largo'], 'ancho' => $hoja['ancho'],
            'material_id' => $hoja['material_id'], 'material' => null, 'etiqueta' => '',
        ];
        $usadas = 0;
        while ($pendientes !== [] && $presupuestoHojas > 0 && hrtime(true) < $limiteTiempo) {
            $presupuestoHojas--;
            // Una hoja por pasada evita expandir inventarios grandes o búsqueda
            // combinatoria. Cada pasada utiliza exactamente el motor vigente.
            $resultado = (new CutListOptimizer)->optimizar(array_values($pendientes), [$hojaSintetica], $configuracion);
            if (!($resultado['validacion']['correcta'] ?? false)
                || ($resultado['colocacion']['colocadas'] ?? []) === []) {
                return null;
            }
            foreach ($resultado['colocacion']['colocadas'] as $colocada) {
                unset($pendientes[$colocada['pieza_id']]);
            }
            $usadas++;
        }
        return $pendientes === [] ? $usadas : null;
    }
}
