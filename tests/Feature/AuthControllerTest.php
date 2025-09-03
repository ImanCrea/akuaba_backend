<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    private array $userData = [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123'
    ];

    public function test_user_can_register(): void {
        $response = $this->postJson('/api/auth/register', $this->userData);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'token',
                'type',
                'user' => ['id', 'name', 'email'],
                'expires_in'
            ]);
    }

    public function test_user_can_login(): void {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123')
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'token',
                'type',
                'user',
                'expires_in'
            ]);
    }

    public function test_user_can_logout(): void {
        $user = User::factory()->create();
        $token = auth()->login($user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Successfully logged out'
            ]);
    }

    public function test_user_can_refresh_token(): void {
        $user = User::factory()->create();
        $token = auth()->login($user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/auth/refresh');

        $response->assertStatus(200)->assertJsonStructure([
            'status',
            'token',
            'type',
            'user',
            'expires_in'
        ]);
    }
}
