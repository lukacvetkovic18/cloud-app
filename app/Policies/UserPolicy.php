<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin']);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin']);
    }

    public function update(User $user, User $targetUser): bool
    {
        if ($user->hasRole('super_admin')) {
            return true;
        }

        return $user->hasRole('admin')
            && !$targetUser->hasAnyRole(['super_admin', 'admin']);
    }

    public function delete(User $user, User $targetUser): bool
    {
        return $user->hasRole('super_admin')
            && $user->id !== $targetUser->id
            && !$targetUser->hasRole('super_admin');
    }

    public function assignRoles(User $user): bool
    {
        return $user->hasRole('super_admin');
    }
}