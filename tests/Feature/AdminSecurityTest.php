<?php

use App\Models\User;
use App\Support\CorePermissions;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('each admin action rejects guests and staff', function (string $method, string $path) {
    $target = User::factory()->create();
    $url = str_replace(['{user}', '{role}', '{permission}'], [(string) $target->id, (string) Role::findByName('manager')->id, (string) Permission::findByName('user.view')->id], $path);
    $this->call($method, $url)->assertRedirect('/login');
    $staff = User::factory()->create();
    $staff->assignRole('staff');
    $this->actingAs($staff)->call($method, $url)->assertForbidden();
})->with([
    ['GET', '/admin/users'], ['GET', '/admin/users/create'], ['POST', '/admin/users'], ['GET', '/admin/users/{user}/edit'], ['PUT', '/admin/users/{user}'], ['DELETE', '/admin/users/{user}'],
    ['GET', '/admin/roles'], ['GET', '/admin/roles/create'], ['POST', '/admin/roles'], ['GET', '/admin/roles/{role}/edit'], ['PUT', '/admin/roles/{role}'], ['DELETE', '/admin/roles/{role}'],
    ['GET', '/admin/permissions'], ['GET', '/admin/permissions/create'], ['POST', '/admin/permissions'], ['GET', '/admin/permissions/{permission}/edit'], ['PUT', '/admin/permissions/{permission}'], ['DELETE', '/admin/permissions/{permission}'],
]);

test('manager can read lists but cannot mutate or see create links', function () {
    $manager = User::factory()->create();
    $manager->assignRole('manager');
    $this->actingAs($manager);
    foreach (['users', 'roles', 'permissions'] as $resource) {
        $this->get('/admin/'.$resource)->assertOk()->assertDontSee(route('admin.'.$resource.'.create'), false);
        $this->postJson('/admin/'.$resource, [])->assertForbidden();
    }
});

test('user editors cannot elevate roles or modify admin accounts', function () {
    $editor = User::factory()->create();
    $editor->givePermissionTo(['user.edit', 'user.create', 'user.delete']);
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($editor);
    $this->putJson('/admin/users/'.$editor->id, ['name' => $editor->name, 'email' => $editor->email, 'roles' => ['admin']])->assertForbidden();
    $this->putJson('/admin/users/'.$admin->id, ['name' => 'Changed', 'email' => $admin->email])->assertForbidden();
    $this->deleteJson('/admin/users/'.$admin->id)->assertForbidden();
    $this->postJson('/admin/users', ['name' => 'Elevated', 'email' => 'elevated@example.com', 'password' => 'Example@123456', 'password_confirmation' => 'Example@123456', 'roles' => ['admin']])->assertForbidden();
    expect($editor->fresh()->hasRole('admin'))->toBeFalse()->and($admin->fresh()->name)->toBe($admin->name);
    $this->assertDatabaseMissing('users', ['email' => 'elevated@example.com']);
});

test('user editor can update a normal user without stripping their roles', function () {
    $editor = User::factory()->create();
    $editor->givePermissionTo('user.edit');
    $target = User::factory()->create();
    $target->assignRole('staff');
    $this->actingAs($editor)->put('/admin/users/'.$target->id, ['name' => 'Updated', 'email' => $target->email])->assertRedirect('/admin/users');
    expect($target->fresh()->name)->toBe('Updated')->and($target->fresh()->hasRole('staff'))->toBeTrue();
});

test('granting permission management abilities alone cannot bypass the admin role boundary', function () {
    $editor = User::factory()->create();
    $editor->givePermissionTo(['role.edit', 'permission.create']);
    $this->actingAs($editor)->putJson('/admin/roles/'.Role::findByName('staff')->id, ['name' => 'staff', 'permissions' => ['user.edit']])->assertForbidden();
    $this->postJson('/admin/permissions', ['name' => 'example.create'])->assertForbidden();
});

test('invalid role and permission values are rejected without partial writes', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
    $this->postJson('/admin/users', ['name' => 'Invalid', 'email' => 'invalid@example.com', 'password' => 'Example@123456', 'password_confirmation' => 'Example@123456', 'roles' => ['missing']])->assertUnprocessable()->assertJsonValidationErrors('roles.0');
    $this->assertDatabaseMissing('users', ['email' => 'invalid@example.com']);
    $role = Role::findByName('staff');
    $this->putJson('/admin/roles/'.$role->id, ['name' => 'Changed', 'permissions' => ['missing']])->assertUnprocessable()->assertJsonValidationErrors('permissions.0');
    expect($role->fresh()->name)->toBe('staff');
});

test('admin role and core permission identifiers cannot be changed or deleted', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
    $role = Role::findByName('admin');
    $this->putJson('/admin/roles/'.$role->id, ['name' => 'renamed', 'permissions' => []])->assertUnprocessable();
    $this->deleteJson('/admin/roles/'.$role->id)->assertUnprocessable();
    foreach (CorePermissions::ALL as $name) {
        $permission = Permission::findByName($name);
        $this->putJson('/admin/permissions/'.$permission->id, ['name' => 'changed'])->assertUnprocessable();
        $this->deleteJson('/admin/permissions/'.$permission->id)->assertUnprocessable();
    }
    expect($role->fresh()->name)->toBe('admin');
});

test('last admin cannot be demoted or delete their profile', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin)->putJson('/admin/users/'.$admin->id, ['name' => 'Changed', 'email' => $admin->email, 'roles' => []])->assertUnprocessable();
    expect($admin->fresh()->name)->toBe($admin->name)->and($admin->fresh()->hasRole('admin'))->toBeTrue();
    $this->deleteJson('/profile', ['password' => 'password'])->assertUnprocessable();
    $this->assertDatabaseHas('users', ['id' => $admin->id]);
    $this->assertAuthenticatedAs($admin);
});

test('another admin may be demoted and all unchecked roles are handled explicitly', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $other = User::factory()->create();
    $other->assignRole('admin');
    $this->actingAs($admin)->put('/admin/users/'.$other->id, ['name' => $other->name, 'email' => $other->email, 'roles_present' => '1'])->assertRedirect('/admin/users');
    expect($other->fresh()->hasRole('admin'))->toBeFalse()->and(User::role('admin')->count())->toBe(1);
});

test('admin can create a hashed account with validated roles', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin)->post('/admin/users', ['name' => 'New', 'email' => 'new@example.com', 'password' => 'Example@123456', 'password_confirmation' => 'Example@123456', 'roles' => ['staff']])->assertRedirect('/admin/users');
    $user = User::where('email', 'new@example.com')->firstOrFail();
    expect(Hash::check('Example@123456', $user->password))->toBeTrue()->and($user->hasRole('staff'))->toBeTrue();
});

test('public registration ignores injected roles', function () {
    $this->post('/register', ['name' => 'Public', 'email' => 'public@example.com', 'password' => 'Example@123456', 'password_confirmation' => 'Example@123456', 'roles' => ['admin']])->assertRedirect('/dashboard');
    expect(User::where('email', 'public@example.com')->firstOrFail()->hasRole('admin'))->toBeFalse();
});

test('admin can manage custom roles and permissions without changing core identifiers', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
    $this->post('/admin/permissions', ['name' => 'example.view'])->assertRedirect('/admin/permissions');
    $permission = Permission::findByName('example.view');
    $this->put('/admin/permissions/'.$permission->id, ['name' => 'example.read'])->assertRedirect('/admin/permissions');
    $this->post('/admin/roles', ['name' => 'example-reader', 'permissions' => ['example.read']])->assertRedirect('/admin/roles');
    $role = Role::findByName('example-reader');
    expect($role->hasPermissionTo('example.read'))->toBeTrue();
    $this->put('/admin/roles/'.$role->id, ['name' => 'example-reader', 'permissions' => []])->assertRedirect('/admin/roles');
    expect($role->fresh()->permissions)->toHaveCount(0);
    $this->delete('/admin/roles/'.$role->id)->assertRedirect('/admin/roles');
    $this->delete('/admin/permissions/'.$permission->id)->assertRedirect('/admin/permissions');
});

test('removing one of two administrators keeps the other and self admin deletion stays forbidden', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $other = User::factory()->create();
    $other->assignRole('admin');
    $this->actingAs($admin)->deleteJson('/admin/users/'.$admin->id)->assertForbidden();
    $this->delete('/admin/users/'.$other->id)->assertRedirect('/admin/users');
    expect(User::role('admin')->count())->toBe(1);
});

test('browser profile deletion cannot remove the sole admin', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->from('/profile')
        ->delete('/profile', ['password' => 'password'])
        ->assertRedirect('/profile')
        ->assertSessionHasErrorsIn('userDeletion', 'account');

    $this->assertDatabaseHas('users', ['id' => $admin->id]);
    $this->assertAuthenticatedAs($admin);
});

test('protected admin role redirects to the role list from an unrelated page', function () {
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $role = Role::findByName('admin');

    $this->actingAs($admin)->from('/admin/permissions')
        ->get('/admin/roles/'.$role->id.'/edit')
        ->assertRedirect('/admin/roles')
        ->assertSessionHasErrors('name');
});
