<?php

namespace App\Policies;

use App\Models\SubKegiatan;
use App\Models\User;
use App\Policies\Concerns\AuthorizesInstitution;

class SubKegiatanPolicy
{
    use AuthorizesInstitution;

    public function viewAny(User $user): bool
    {
        return $this->canViewInstitution($user);
    }

    public function view(User $user, SubKegiatan $subKegiatan): bool
    {
        if (! $this->sameInstitution($user, $subKegiatan)) {
            return false;
        }

        return $user->canViewAllUnits() || (int) $user->unit_id === (int) $subKegiatan->unit_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super-admin') || $user->hasRole('unit');
    }

    public function update(User $user, SubKegiatan $subKegiatan): bool
    {
        return $this->sameInstitution($user, $subKegiatan)
            && $this->canMutateUnitData($user, $subKegiatan->unit_id);
    }

    public function delete(User $user, SubKegiatan $subKegiatan): bool
    {
        return $this->update($user, $subKegiatan);
    }
}
