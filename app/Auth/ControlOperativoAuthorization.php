<?php

namespace App\Auth;

use App\Models\User;

final class ControlOperativoAuthorization
{
    public const ABILITIES = [
        'control-operativo.ver',
        'control-operativo.editar',
        'control-operativo.cambiar-estado',
        'control-operativo.cancelar',
        'control-operativo.actividades',
        'control-operativo.ventas',
        'control-operativo.exportar',
        'despiece.capturar',
    ];

    // El orden de las filas determina la precedencia. Cancelar se habilita en CO-S3.
    private const PERMISSIONS = [
        'Administrador' => ['ver', 'editar', 'cambiar-estado', 'actividades', 'ventas', 'exportar', 'capturar'],
        'Gerente Producción' => ['ver', 'editar', 'cambiar-estado', 'actividades', 'capturar'],
        'Supervisor' => ['ver', 'editar', 'cambiar-estado', 'actividades', 'ventas', 'capturar'],
        'Gerencia Ventas' => ['ver', 'editar', 'ventas', 'exportar'],
        'Producción' => ['ver', 'editar', 'cambiar-estado', 'actividades', 'capturar'],
        'Calidad' => ['ver'],
        'Operador de producción' => ['ver', 'actividades', 'capturar'],
        'Diseñador' => [],
    ];

    public static function allows(User $user, string $ability): ?bool
    {
        if (!in_array($ability, self::ABILITIES, true)) {
            return null;
        }

        $action = substr($ability, strpos($ability, '.') + 1);
        foreach (self::PERMISSIONS as $role => $actions) {
            if ($user->hasRole($role, 'web')) {
                return in_array($action, $actions, true);
            }
        }

        return false;
    }
}
