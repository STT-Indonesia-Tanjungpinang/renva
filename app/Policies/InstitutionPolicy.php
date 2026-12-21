<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\User;

class InstitutionPolicy
{
    public function view(User $user, Institution $institution): bool
    {
        return (int) $user->institution_id === (int) $institution->id;
    }

    public function update(User $user, Institution $institution): bool
    {
        return $user->hasRole('super-admin') && (int) $user->institution_id === (int) $institution->id;
    }
}
