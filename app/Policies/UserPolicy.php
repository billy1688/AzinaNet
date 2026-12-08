<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $actor, User $target): bool
    {
        return $actor->can('user.edit') && (! $target->hasRole('admin') || $actor->hasRole('admin'));
    }

    public function delete(User $actor, User $target): bool
    {
        return $actor->can('user.delete') && $actor->id !== $target->id && (! $target->hasRole('admin') || $actor->hasRole('admin'));
    }

    public function assignRoles(User $actor): bool
    {
        return $actor->hasRole('admin');
    }
}
