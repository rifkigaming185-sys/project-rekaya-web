<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_a_user_without_returning_the_password(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Arifki',
            'email' => 'arifki@example.com',
            'password' => 'new-secure-password',
        ])
            ->assertCreated()
            ->assertJsonPath('message', 'User registered successfully.')
            ->assertJsonPath('data.name', 'Arifki')
            ->assertJsonPath('data.email', 'arifki@example.com')
            ->assertJsonMissingPath('data.password');

        $user = User::query()->where('email', 'arifki@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('new-secure-password', $user->password));
    }

    public function test_login_returns_a_bearer_token_for_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'arifki@example.com',
            'password' => 'new-secure-password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'arifki@example.com',
            'password' => 'new-secure-password',
        ])->assertOk()
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonPath('data.user.email', 'arifki@example.com');

        $this->assertIsString($response->json('data.token'));
        $this->assertNotSame('', $response->json('data.token'));
        $this->assertDatabaseCount('personal_access_tokens', 1);

        $this->withToken($response->json('data.token'))
            ->getJson('/api/users')
            ->assertOk();
    }

    public function test_login_returns_401_for_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'arifki@example.com',
            'password' => 'new-secure-password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'arifki@example.com',
            'password' => 'wrong-password',
        ])->assertUnauthorized()
            ->assertExactJson([
                'message' => 'Email atau password tidak sesuai.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_users_list_returns_all_users_without_authentication_secrets(): void
    {
        $firstUser = User::factory()->create(['email' => 'first@example.com']);
        $secondUser = User::factory()->create(['email' => 'second@example.com']);
        $token = $firstUser->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/users')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment([
                'id' => $firstUser->id,
                'name' => $firstUser->name,
                'email' => 'first@example.com',
            ])
            ->assertJsonFragment([
                'id' => $secondUser->id,
                'name' => $secondUser->name,
                'email' => 'second@example.com',
            ])
            ->assertJsonMissingPath('data.0.password')
            ->assertJsonMissingPath('data.1.password');
    }

    public function test_users_list_requires_a_bearer_token(): void
    {
        $this->getJson('/api/users')->assertUnauthorized();
    }

    public function test_authenticated_user_can_insert_a_user(): void
    {
        $authenticatedUser = User::factory()->create();
        $token = $authenticatedUser->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/users', [
                'name' => 'New User',
                'email' => 'new@example.com',
                'password' => 'new-secure-password',
            ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'New User')
            ->assertJsonPath('data.email', 'new@example.com')
            ->assertJsonMissingPath('data.password');

        $this->assertDatabaseHas('users', [
            'name' => 'New User',
            'email' => 'new@example.com',
        ]);
    }

    public function test_insert_user_requires_a_bearer_token(): void
    {
        $this->postJson('/api/users', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'new-secure-password',
        ])->assertUnauthorized();

        $this->assertDatabaseMissing('users', [
            'email' => 'new@example.com',
        ]);
    }

    public function test_logout_revokes_the_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertExactJson(['message' => 'Logout berhasil.']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/users')->assertUnauthorized();
    }
}
