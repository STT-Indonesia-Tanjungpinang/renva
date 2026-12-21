<?php

namespace App\Policies\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait AuthorizesInstitution
{
    protected function sameInstitution(User $user, Model $model): bool
    {
        $institutionId = $model->getAttribute('institution_id')
            ?? $model->institution_id
            ?? null;

        return $user->institution_id && (int) $institutionId === (int) $user->institution_id;
    }

    protected function canViewInstitution(User $user): bool
    {
        return $user->canViewAllUnits() || $user->hasRole('unit') || $user->hasRole('super-admin');
    }

    protected function canManageMaster(User $user): bool
    {
        return $user->hasRole('super-admin');
    }

    protected function canMutateUnitData(User $user, ?int $unitId): bool
    {
        if ($user->isReadOnly() || $user->hasAnyRole(['pimpinan', 'spmi', 'spi'])) {
            return false;
        }

        if ($user->hasRole('super-admin')) {
            return true;
        }

        return $user->hasRole('unit') && $unitId && (int) $user->unit_id === (int) $unitId;
    }
}
