<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any users.
     */
    public function viewAny(User $currentUser): bool
    {
        return $currentUser->type === 'admin';
    }

    /**
     * Determine whether the user can view the user.
     */
    public function view(User $currentUser, User $targetUser): bool
    {
        if (!$targetUser) {
            return false;
        }
        return $currentUser->type === 'admin';
    }

    /**
     * Determine whether the user can create users.
     */
    public function create(User $currentUser): bool
    {
        return $currentUser->type === 'admin';
    }

    /**
     * Determine whether the user can update the user.
     */
    public function update(User $currentUser, User $targetUser): bool
    {
        if (!$targetUser) {
            return false;
        }
        return $currentUser->type === 'admin';
    }

    /**
     * Determine whether the user can delete the user and themselves.
     */
    public function delete(User $currentUser, User $targetUser): bool
    {
        // Prevent admin from deleting himself
        if ($currentUser->id === $targetUser->id) {
            return false;
        }
        return $currentUser->type === 'admin';
    }
}
