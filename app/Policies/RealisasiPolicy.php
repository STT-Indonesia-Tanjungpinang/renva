<?php

namespace App\Policies;

use App\Models\Realisasi;
use App\Models\User;
use App\Policies\Concerns\AuthorizesInstitution;

class RealisasiPolicy
{
    use AuthorizesInstitution;

    public function viewAny(User $user): bool
    {
        return $this->canViewInstitution($user);
    }

    public function view(User $user, Realisasi $realisasi): bool
    {
        $subKegiatan = $realisasi->subKegiatan;

        return $subKegiatan && $user->can('view', $subKegiatan);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super-admin') || $user->hasRole('unit');
    }

    public function update(User $user, Realisasi $realisasi): bool
    {
        $subKegiatan = $realisasi->subKegiatan;

        return $subKegiatan
            && $this->sameInstitution($user, $subKegiatan)
            && $this->canMutateUnitData($user, $subKegiatan->unit_id);
    }
}
