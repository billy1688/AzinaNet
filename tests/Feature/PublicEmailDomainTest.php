<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

test('registration requires a public domain suffix without DNS lookup', function () {
    app()->setLocale('vi');

    $invalid = [
        'name' => 'QA',
        'email' => 'qa@example',
        'password' => 'Example@123456',
        'password_confirmation' => 'Example@123456',
    ];

    $this->postJson('/register', $invalid)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email')
        ->assertJsonPath('errors.email.0', __('core.errors.email_public_domain'));
    $this->assertDatabaseMissing('users', ['email' => 'qa@example']);

    $this->post('/register', array_replace($invalid, ['email' => 'qa+test@mail.example.vn']))
        ->assertRedirect('/dashboard');
    $this->assertDatabaseHas('users', ['email' => 'qa+test@mail.example.vn']);
});

test('admin creation and profile edits apply the same email rule', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create(['email' => 'admin@example.com']);
    $admin->assignRole('admin');

    $this->actingAs($admin)->postJson('/admin/users', [
        'name' => 'Invalid',
        'email' => 'invalid@example',
        'password' => 'Example@123456',
        'password_confirmation' => 'Example@123456',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');
    $this->assertDatabaseMissing('users', ['email' => 'invalid@example']);

    $this->patchJson('/profile', ['name' => $admin->name, 'email' => 'admin@example'])
        ->assertUnprocessable()->assertJsonValidationErrors('email');
    expect($admin->fresh()->email)->toBe('admin@example.com');

    $this->get('/profile')
        ->assertOk()
        ->assertSee('form="profile-information-form"', false)
        ->assertSee('id="profile-information-form"', false)
        ->assertSee(__('core.profile.save_information'));
});
