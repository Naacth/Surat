<?php

namespace App\Policies;

use App\Models\Letter;
use App\Models\User;

class LetterPolicy
{
    public function view(User $user, Letter $letter)
    {
        // Admin can view all letters
        if ($user->isAdmin()) {
            return true;
        }

        // Direktur can view all letters
        if ($user->isDirektur()) {
            return true;
        }

        // Pimpinan can view letters in their division or assigned to them
        if ($user->isPimpinan()) {
            return $letter->created_by === $user->id 
                || $letter->assigned_to === $user->id 
                || $letter->division === $user->division;
        }

        // Staff can view letters they created or are assigned to
        if ($user->isStaff()) {
            return $letter->created_by === $user->id || $letter->assigned_to === $user->id;
        }

        return false;
    }

    public function create(User $user)
    {
        return true; // All authenticated users can create letters
    }

    public function update(User $user, Letter $letter)
    {
        // Admin can update all letters
        if ($user->isAdmin()) {
            return true;
        }

        // Users can update letters they created
        return $letter->created_by === $user->id;
    }

    public function delete(User $user, Letter $letter)
    {
        // Admin can delete all letters
        if ($user->isAdmin()) {
            return true;
        }

        // Users can delete letters they created
        return $letter->created_by === $user->id;
    }
}
