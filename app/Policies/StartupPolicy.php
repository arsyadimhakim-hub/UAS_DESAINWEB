<?php

namespace App\Policies;

use App\Models\Startup;
use App\Models\User;

class StartupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function view(User $user, Startup $startup): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function update(User $user, Startup $startup): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }

    public function delete(User $user, Startup $startup): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
