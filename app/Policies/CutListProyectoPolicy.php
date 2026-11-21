<?php

namespace App\Policies;

use App\Models\CutListProyecto;
use App\Models\User;

class CutListProyectoPolicy
{
    public function isAdministrator(User $user): bool
    {
        return $user->hasRole('Administrador', 'web');
    }

    public function view(User $user, CutListProyecto $proyecto): bool
    {
        return (int) $user->getKey() > 0
            && ((int) $user->getKey() === (int) $proyecto->usuario_id || $this->isAdministrator($user));
    }

    public function update(User $user, CutListProyecto $proyecto): bool
    {
        return $this->view($user, $proyecto);
    }
}
