<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

/** Serialize account-role mutations by locking this row within their transaction. */
class AdminAccountGuard
{
    public function lock(): void
    {
        Role::query()->where('name', 'admin')->where('guard_name', 'web')->lockForUpdate()->first();
    }

    public function preventLastAdminRemoval(User $user, string $errorBag = 'default'): void
    {
        $user->unsetRelation('roles');
        if ($user->hasRole('admin') && User::role('admin')->count() <= 1) {
            throw ValidationException::withMessages(['account' => __('core.errors.last_admin')])->errorBag($errorBag);
        }
    }
}
