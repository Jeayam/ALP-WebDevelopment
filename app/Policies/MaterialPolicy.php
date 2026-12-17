<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    /**
     * Determine whether the user can view the curriculum validator panel.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['teacher', 'admin'], true);
    }

    /**
     * Determine whether the user can verify or revert curriculum material status.
     */
    public function verify(User $user, Material $material): bool
    {
        return in_array($user->role, ['teacher', 'admin'], true);
    }
}
