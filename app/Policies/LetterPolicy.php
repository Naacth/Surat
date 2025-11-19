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

        // Pimpinan can view all letters from all divisions
        if ($user->isPimpinan()) {
            return true;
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

        // Direktur can update all letters
        if ($user->isDirektur()) {
            return true;
        }

        // Pimpinan can update all letters from all divisions
        if ($user->isPimpinan()) {
            return true;
        }

        // For staff, allow different levels of access based on their role in the letter
        if ($user->isStaff()) {
            // Creator can only edit if it's still a draft
            if ($letter->created_by === $user->id && $letter->status === 'draft') {
                return true;
            }
            // Assigned user can manage the letter (update status, etc.)
            if ($letter->assigned_to === $user->id) {
                return true;
            }
        }

        return false;
    }

    public function delete(User $user, Letter $letter)
    {
        // Admin can delete all letters
        if ($user->isAdmin()) {
            return true;
        }

        // Direktur can delete all letters
        if ($user->isDirektur()) {
            return true;
        }

        // Pimpinan can delete all letters from all divisions
        if ($user->isPimpinan()) {
            return true;
        }

        // Staff can delete letters they created
        if ($user->isStaff()) {
            return $letter->created_by === $user->id;
        }

        return false;
    }
}
