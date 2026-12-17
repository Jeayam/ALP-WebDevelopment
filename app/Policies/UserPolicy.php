<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view the target profile.
     */
    public function view(User $user, User $model): bool
    {
        return $user->is($model) || in_array($user->role, ['teacher', 'admin'], true);
    }

    /**
     * Determine whether the user can update the target profile.
     */
    public function update(User $user, User $model): bool
    {
        return $user->is($model) || $user->role === 'admin';
    }
}
