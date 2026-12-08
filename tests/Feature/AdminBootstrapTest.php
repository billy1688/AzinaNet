<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('production seeding creates no accounts and preserves custom role grants', function () {
    $this->app->detectEnvironment(fn () => 'production');
    $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();
    $manager = Role::findByName('manager');
    $manager->givePermissionTo('user.create');
    $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();
    expect(User::count())->toBe(0)->and($manager->fresh()->hasPermissionTo('user.create'))->toBeTrue();
});

test('interactive admin provisioning creates a hashed administrator', function () {
    $this->artisan('app:create-admin')->expectsQuestion(__('core.fields.name'), 'Administrator')->expectsQuestion(__('core.fields.email'), 'owner@example.com')->expectsQuestion(__('core.fields.password'), 'Example@123456')->expectsQuestion(__('core.fields.password_confirmation'), 'Example@123456')->expectsOutput(__('core.admin.created'))->assertSuccessful();
    $user = User::where('email', 'owner@example.com')->firstOrFail();
    expect($user->hasRole('admin'))->toBeTrue()->and(Hash::check('Example@123456', $user->password))->toBeTrue();
});

test('admin provisioning rejects weak or mismatched passwords', function (string $password, string $confirmation) {
    $this->artisan('app:create-admin')->expectsQuestion(__('core.fields.name'), 'Administrator')->expectsQuestion(__('core.fields.email'), 'owner@example.com')->expectsQuestion(__('core.fields.password'), $password)->expectsQuestion(__('core.fields.password_confirmation'), $confirmation)->assertFailed();
    expect(User::count())->toBe(0);
})->with([['short', 'short'], ['Example@123456', 'different']]);

test('admin provisioning cannot overwrite or promote an existing account', function () {
    $user = User::factory()->create(['email' => 'owner@example.com']);
    $hash = $user->password;
    $this->artisan('app:create-admin')->expectsQuestion(__('core.fields.name'), 'Changed')->expectsQuestion(__('core.fields.email'), 'owner@example.com')->expectsQuestion(__('core.fields.password'), 'Example@123456')->expectsQuestion(__('core.fields.password_confirmation'), 'Example@123456')->assertFailed();
    expect($user->fresh()->password)->toBe($hash)->and($user->fresh()->hasRole('admin'))->toBeFalse();
});

test('noninteractive provisioning is refused', function () {
    $this->artisan('app:create-admin --no-interaction')->expectsOutput(__('core.admin.interactive_required'))->assertFailed();
    expect(User::count())->toBe(0);
});

test('admin provisioning rejects email without a public domain suffix', function () {
    $this->artisan('app:create-admin')
        ->expectsQuestion(__('core.fields.name'), 'Administrator')
        ->expectsQuestion(__('core.fields.email'), 'owner@example')
        ->expectsQuestion(__('core.fields.password'), 'Example@123456')
        ->expectsQuestion(__('core.fields.password_confirmation'), 'Example@123456')
        ->assertFailed();

    expect(User::count())->toBe(0);
});
