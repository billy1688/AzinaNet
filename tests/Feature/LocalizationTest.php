<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Arr;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

test('Vietnamese and English catalogs have matching keys and placeholders', function () {
    foreach (['core', 'auth', 'pagination', 'passwords', 'validation'] as $group) {
        $vi = Arr::dot(require lang_path('vi/'.$group.'.php'));
        $en = Arr::dot(require lang_path('en/'.$group.'.php'));
        if ($group === 'validation') {
            $vi = array_filter($vi, fn ($key) => str_starts_with($key, 'attributes.') === false, ARRAY_FILTER_USE_KEY);
            $en = array_filter($en, fn ($key) => ! str_starts_with($key, 'attributes.'), ARRAY_FILTER_USE_KEY);
        }
        expect(array_diff_key($vi, $en))->toBe([])->and(array_diff_key($en, $vi))->toBe([]);
        foreach ($vi as $key => $value) {
            preg_match_all('/:[a-zA-Z_]+/', $value, $a);
            preg_match_all('/:[a-zA-Z_]+/', $en[$key], $b);
            sort($a[0]);
            sort($b[0]);
            expect($a[0])->toBe($b[0]);
        }
    }
    $vi = json_decode(file_get_contents(lang_path('vi.json')), true);
    $en = json_decode(file_get_contents(lang_path('en.json')), true);
    expect(array_diff_key($vi, $en))->toBe([])->and(array_diff_key($en, $vi))->toBe([]);
});

test('core screens render in both locales without Vietnamese leaking into English', function (string $locale) {
    app()->setLocale($locale);
    $this->seed(RolePermissionSeeder::class);
    $user = User::factory()->create();
    $user->assignRole('admin');
    $permission = Permission::create(['name' => 'example.view', 'guard_name' => 'web']);
    foreach (['/', '/login', '/register', '/forgot-password', '/reset-password/example'] as $url) {
        $this->get($url)->assertOk()->assertSee('lang="'.$locale.'"', false);
    }
    $this->actingAs($user);
    foreach (['/dashboard', '/profile', '/admin/users', '/admin/users/create', '/admin/users/'.$user->id.'/edit', '/admin/roles', '/admin/roles/create', '/admin/roles/'.Role::findByName('manager')->id.'/edit', '/admin/permissions', '/admin/permissions/create', '/admin/permissions/'.$permission->id.'/edit'] as $url) {
        $response = $this->get($url)->assertOk();
        expect($response->getContent())->not->toContain('core.users.', 'core.roles.', 'core.permissions.');
        if ($locale === 'en') {
            expect($response->getContent())->not->toMatch('/[À-ỹ]/u');
        }
    }
    $this->get('/missing-page')->assertNotFound()->assertSee(__('core.errors.404'));
})->with(['vi', 'en']);

test('localized validation and success messages follow the selected locale', function () {
    app()->setLocale('en');
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin)->post('/admin/permissions', ['name' => 'example.view'])->assertRedirect('/admin/permissions')->assertSessionHas('success', 'Permission created successfully.');
    $this->postJson('/admin/permissions', ['name' => ''])->assertUnprocessable()->assertJsonValidationErrors('name');
});

test('authenticated missing routes and models use localized 404 page', function () {
    app()->setLocale('vi');
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->get('/admin')->assertNotFound()->assertSee(__('core.errors.404'));
    $this->get('/admin/users/999999/edit')->assertNotFound()->assertSee(__('core.errors.404'));
});
