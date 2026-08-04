<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('registers a user and returns a token', function (): void {
    $response = $this->postJson('/api/register', [
        'name' => 'Demo Admin',
        'email' => 'admin@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.email', 'admin@example.com')
        ->assertJsonStructure([
            'success',
            'message',
            'data' => ['user', 'token'],
        ]);
});

it('logs in and returns a bearer token', function (): void {
    User::factory()->create([
        'email' => 'login@example.com',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'login@example.com',
        'password' => 'password123',
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.email', 'login@example.com');
});

it('rejects invalid credentials', function (): void {
    $response = $this->postJson('/api/login', [
        'email' => 'missing@example.com',
        'password' => 'password123',
    ]);

    $response->assertUnauthorized()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Invalid credentials');
});

it('returns the authenticated user profile', function (): void {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/me');

    $response->assertOk()
        ->assertJsonPath('data.email', $user->email);
});