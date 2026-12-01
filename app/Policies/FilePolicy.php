<?php

namespace App\Policies;

use App\Models\File;
use App\Models\User;

class FilePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'super_admin',
            'admin',
            'user',
        ]);
    }

    public function view(User $user, File $file): bool
    {
        if ($user->hasAnyRole(['super_admin', 'admin'])) {
            return true;
        }

        return $user->hasRole('user')
            && $user->id === $file->user_id;
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function download(User $user, File $file): bool
    {
        return $this->view($user, $file);
    }

    public function delete(User $user, File $file): bool
    {
        return $this->view($user, $file);
    }
}