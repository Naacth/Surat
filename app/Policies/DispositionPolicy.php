<?php

namespace App\Policies;

use App\Models\Disposition;
use App\Models\User;

class DispositionPolicy
{
    public function view(User $user, Disposition $disposition)
    {
        // Admin can view all dispositions
        if ($user->isAdmin()) {
            return true;
        }

        // Users can view dispositions they created or are assigned to
        return $disposition->from_user_id === $user->id || $disposition->to_user_id === $user->id;
    }

    public function create(User $user)
    {
        return true; // All authenticated users can create dispositions
    }

    public function update(User $user, Disposition $disposition)
    {
        // Admin can update all dispositions
        if ($user->isAdmin()) {
            return true;
        }

        // Users can update dispositions they created or are assigned to
        return $disposition->from_user_id === $user->id || $disposition->to_user_id === $user->id;
    }

    public function delete(User $user, Disposition $disposition)
    {
        // Admin can delete all dispositions
        if ($user->isAdmin()) {
            return true;
        }

        // Users can delete dispositions they created
        return $disposition->from_user_id === $user->id;
    }
}

