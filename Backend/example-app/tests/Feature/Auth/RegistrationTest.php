<?php

use App\Models\User;

beforeEach(function () {
    \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'default']);
});

test('new users can register via api', function () {
    $this->withoutExceptionHandling();
    $payload = [
        'name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    $response = $this->postJson('/api/register', $payload);
    $response->assertStatus(201)
        ->assertJson([
            'satus' => 'success',
            'message' => 'User registered successfully',
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'last_name' => 'User',
    ]);

    $user = User::where('email', 'test@example.com')->first();
    $this->assertAuthenticatedAs($user);
});

test('registration fails when last_name is missing', function () {
    $payload = [
        'name' => 'Test',
        'email' => 'invalid@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ];

    $response = $this->postJson('/api/register', $payload);

    $response->assertStatus(422);
});

test('registration succeeds atomically even when default role does not pre-exist', function () {
    \Spatie\Permission\Models\Role::where('name', 'default')->delete();

    $response = $this->postJson('/api/register', [
        'name' => 'Sin',
        'last_name' => 'Seeder',
        'email' => 'no-seeder@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201);

    $user = User::where('email', 'no-seeder@example.com')->firstOrFail();
    expect($user->hasRole('default'))->toBeTrue();
});

test('registration validation errors are returned in spanish', function () {
    User::factory()->create([
        'email' => 'taken@example.com',
    ]);

    $response = $this->postJson('/api/register', [
        'name' => 'Test',
        'last_name' => 'User',
        'email' => 'taken@example.com',
        'password' => '123',
        'password_confirmation' => '456',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'password']);

    $errors = $response->json('errors');

    expect($errors['email'][0])->toContain('registrado')
        ->and($errors['password'])->toContain('La confirmación de contraseña no coincide.')
        ->and($errors['password'])->toContain('El campo contraseña debe tener al menos 8 caracteres.');
});
