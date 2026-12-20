<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_registering_returns_a_working_token(): void
    {
        $response = $this->postJson('/api/v1/register', [
            'name' => 'Andi', 'email' => 'andi@example.com', 'password' => 'password',
        ]);

        $response->assertCreated()->assertExactJsonStructure(['data' => ['id', 'name'], 'token']);
        $this->withToken($response['token'])->getJson('/api/v1/posts')->assertOk();
    }

    public function test_an_email_can_only_be_registered_once(): void
    {
        User::factory()->create(['email' => 'andi@example.com']);

        $this->postJson('/api/v1/register', [
            'name' => 'Andi', 'email' => 'andi@example.com', 'password' => 'password',
        ])->assertUnprocessable()->assertJsonValidationErrorFor('email');
    }

    public function test_login_needs_the_right_password(): void
    {
        User::factory()->create(['name' => 'Andi', 'email' => 'andi@example.com']);

        $this->postJson('/api/v1/login', ['email' => 'andi@example.com', 'password' => 'salah'])
            ->assertUnauthorized();
        $this->postJson('/api/v1/login', ['email' => 'andi@example.com', 'password' => 'password'])
            ->assertOk()->assertJsonPath('data.name', 'Andi');
    }

    public function test_login_attempts_are_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/api/v1/login', ['email' => 'andi@example.com', 'password' => 'salah'])->assertUnauthorized();
        }

        $this->postJson('/api/v1/login', ['email' => 'andi@example.com', 'password' => 'salah'])->assertTooManyRequests();
    }

    public function test_requests_without_a_valid_token_get_a_json_401(): void
    {
        $this->get('/api/v1/posts')->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
        $this->withToken('bukan.token.asli')->get('/api/v1/posts')->assertUnauthorized();
    }

    public function test_a_token_stops_working_after_logout(): void
    {
        User::factory()->create(['name' => 'Andi', 'email' => 'andi@example.com']);
        $token = $this->postJson('/api/v1/login', ['email' => 'andi@example.com', 'password' => 'password'])['token'];

        $this->withToken($token)->postJson('/api/v1/logout')->assertNoContent();
        $this->withToken($token)->getJson('/api/v1/posts')->assertUnauthorized();
    }
}
