<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Property $property): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Property $property): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isAnalyst());
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->is_active && ($user->isAdmin() || $property->created_by === $user->id || $property->assigned_user_id === $user->id);
    }
}
