<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('super-admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('super-admin');
    }

    public function update(User $user, User $model): bool
    {
        return $user->hasRole('super-admin') && (int) $user->institution_id === (int) $model->institution_id;
    }

    public function delete(User $user, User $model): bool
    {
        return $this->update($user, $model) && $user->id !== $model->id;
    }
}
