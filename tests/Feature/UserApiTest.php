<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\put;
use function Pest\Laravel\delete;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Generate a test user for auth operations
    $this->user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'testuser@example.com',
        'password' => Hash::make('password123'),
    ]);
});

test('can fetch 10 users via GET', function () {
    User::factory()->count(15)->create();

    $response = get('/api/users');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'current_page',
        'data' => [
            '*' => ['id', 'name', 'email']
        ],
        'total'
    ]);
    
    // Assert pagination size is 10
    expect(count($response->json('data')))->toBeLessThanOrEqual(10);
});

test('can create a new user via POST', function () {
    $payload = [
        'name' => 'New User',
        'email' => 'newuser@example.com',
        'password' => 'secret123'
    ];

    $response = post('/api/users/create', $payload);

    $response->assertStatus(201);
    $response->assertJsonFragment(['message' => 'Usuario creado']);
    
    $this->assertDatabaseHas('users', [
        'email' => 'newuser@example.com',
        'name' => 'New User'
    ]);
});

test('can login with valid credentials via POST', function () {
    $payload = [
        'email' => 'testuser@example.com',
        'password' => 'password123'
    ];

    $response = post('/api/users/login', $payload);

    $response->assertStatus(200);
    $response->assertJsonFragment(['message' => 'Login exitoso']);
    expect($response->json('user.name'))->toBe('Original Name');
});

test('cannot login with invalid credentials', function () {
    $payload = [
        'email' => 'testuser@example.com',
        'password' => 'wrongpassword'
    ];

    $response = post('/api/users/login', $payload);

    $response->assertStatus(401);
});

test('can update username via PUT', function () {
    $payload = [
        'email' => 'testuser@example.com',
        'password' => 'password123',
        'new_username' => 'Updated Name'
    ];

    $response = put('/api/users/update_username', $payload);

    $response->assertStatus(200);
    $this->assertDatabaseHas('users', [
        'email' => 'testuser@example.com',
        'name' => 'Updated Name'
    ]);
});

test('can update email via PUT', function () {
    $payload = [
        'email' => 'testuser@example.com',
        'password' => 'password123',
        'new_email' => 'updatedemail@example.com'
    ];

    $response = put('/api/users/update_email', $payload);

    $response->assertStatus(200);
    $this->assertDatabaseHas('users', [
        'email' => 'updatedemail@example.com',
        'name' => 'Original Name'
    ]);
});

test('can update password via PUT', function () {
    $payload = [
        'email' => 'testuser@example.com',
        'password' => 'password123',
        'new_password' => 'newpassword456'
    ];

    $response = put('/api/users/update_password', $payload);

    $response->assertStatus(200);
    
    // Test the new password works
    $loginResponse = post('/api/users/login', [
        'email' => 'testuser@example.com',
        'password' => 'newpassword456'
    ]);

    $loginResponse->assertStatus(200);
});

test('can delete user via DELETE', function () {
    $payload = [
        'email' => 'testuser@example.com',
        'password' => 'password123'
    ];

    $response = delete('/api/users/delete', $payload);

    $response->assertStatus(200);
    $this->assertDatabaseMissing('users', [
        'email' => 'testuser@example.com'
    ]);
});
