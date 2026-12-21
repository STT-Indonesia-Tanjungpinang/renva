<?php

namespace App\Policies;

use App\Models\Unit;
use App\Models\User;
use App\Policies\Concerns\AuthorizesInstitution;

class UnitPolicy
{
    use AuthorizesInstitution;

    public function viewAny(User $user): bool
    {
        return $this->canViewInstitution($user);
    }

    public function view(User $user, Unit $unit): bool
    {
        if (! $this->sameInstitution($user, $unit)) {
            return false;
        }

        return $user->canViewAllUnits() || (int) $user->unit_id === (int) $unit->id;
    }

    public function create(User $user): bool
    {
        return $this->canManageMaster($user);
    }

    public function update(User $user, Unit $unit): bool
    {
        return $this->canManageMaster($user) && $this->sameInstitution($user, $unit);
    }

    public function delete(User $user, Unit $unit): bool
    {
        return $this->update($user, $unit);
    }
}
