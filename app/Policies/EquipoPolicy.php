<?php

namespace App\Policies;

use App\Models\Equipo;
use App\Models\User;

class EquipoPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'tecnico', 'consulta'], true);
    }

    public function view(User $user, Equipo $equipo): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'tecnico'], true);
    }

    public function update(User $user, Equipo $equipo): bool
    {
        return in_array($user->role, ['admin', 'tecnico'], true);
    }

    public function delete(User $user, Equipo $equipo): bool
    {
        return $user->isAdmin();
    }
}