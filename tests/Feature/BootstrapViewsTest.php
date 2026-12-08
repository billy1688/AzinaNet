<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('guest pages render after replacing the CSS framework', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/', '/login', '/register', '/forgot-password', '/reset-password/example-token']);

test('authenticated core pages render with existing routes and data', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
    $role = Role::findByName('manager');
    $permission = Permission::create(['name' => 'example.view', 'guard_name' => 'web']);
    foreach ([
        '/dashboard', '/profile', '/confirm-password',
        '/admin/users', '/admin/users/create', "/admin/users/{$admin->id}/edit",
        '/admin/roles', '/admin/roles/create', "/admin/roles/{$role->id}/edit",
        '/admin/permissions', '/admin/permissions/create', "/admin/permissions/{$permission->id}/edit",
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('user pagination retains links to subsequent pages', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    User::factory()->count(12)->create();
    $this->actingAs($admin)->get('/admin/users')->assertOk()->assertSee('page=2', false);
    $this->get('/admin/users?page=2')->assertOk();
});

test('profile deletion validation reopens the confirmation dialog', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->followingRedirects()->from('/profile')
        ->delete('/profile', ['password' => 'incorrect-password'])
        ->assertOk()->assertSee('data-core-show-modal', false);
    $this->assertDatabaseHas('users', ['id' => $user->id]);
});
