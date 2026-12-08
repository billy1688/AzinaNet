<?php

namespace Database\Seeders;

use App\Support\CorePermissions;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (CorePermissions::ALL as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        Role::findOrCreate('admin', 'web')->givePermissionTo(Permission::where('guard_name', 'web')->get());
        $manager = Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        if ($manager->wasRecentlyCreated) {
            $manager->givePermissionTo(['user.view', 'role.view', 'permission.view']);
        }
        Role::findOrCreate('staff', 'web');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
