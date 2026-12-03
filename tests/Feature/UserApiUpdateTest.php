<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserApiUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_account_without_changing_password(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'password' => 'original-password',
        ]);
        $token = $user->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->putJson(route('api.users.update', $user), [
                'name' => 'New Name',
                'email' => 'new@example.com',
            ])
            ->assertOk();

        $user->refresh();

        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertTrue(Hash::check('original-password', $user->password));
    }

    public function test_authenticated_user_can_update_their_account(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'remember_token' => 'original-token',
        ]);
        $token = $user->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->put(
                route('api.users.update', $user),
                [
                    'name' => 'New Name',
                    'email' => 'new@example.com',
                    'password' => 'new-secure-password',
                    'remember_token' => 'injected-token',
                ],
                [
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
            )
            ->assertOk()
            ->assertExactJson([
                'message' => 'User updated successfully.',
                'data' => [
                    'id' => $user->id,
                    'name' => 'New Name',
                    'email' => 'new@example.com',
                ],
            ]);

        $user->refresh();

        $this->assertSame('New Name', $user->name);
        $this->assertSame('new@example.com', $user->email);
        $this->assertSame('original-token', $user->remember_token);
        $this->assertTrue(Hash::check('new-secure-password', $user->password));
    }

    public function test_unauthenticated_request_returns_401(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
        ]);

        $this->putJson(route('api.users.update', $user), [
            'name' => 'New Name',
            'email' => 'new@example.com',
            'password' => 'new-secure-password',
        ])->assertUnauthorized();

        $this->assertSame('Original Name', $user->refresh()->name);
    }

    public function test_authenticated_user_cannot_update_another_account(): void
    {
        $authenticatedUser = User::factory()->create();
        $targetUser = User::factory()->create([
            'name' => 'Target User',
            'email' => 'target@example.com',
        ]);
        $token = $authenticatedUser->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->putJson(route('api.users.update', $targetUser), [
                'name' => 'Changed Name',
                'email' => 'changed@example.com',
                'password' => 'new-secure-password',
            ])
            ->assertForbidden();

        $this->assertSame('Target User', $targetUser->refresh()->name);
        $this->assertSame('target@example.com', $targetUser->email);
    }

    public function test_duplicate_email_returns_422_without_updating_the_account(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);
        User::factory()->create(['email' => 'taken@example.com']);
        $token = $user->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->putJson(route('api.users.update', $user), [
                'name' => 'Changed Name',
                'email' => 'taken@example.com',
                'password' => 'new-secure-password',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertSame('Original Name', $user->refresh()->name);
        $this->assertSame('original@example.com', $user->email);
    }

    public function test_invalid_payload_returns_422_with_required_and_password_errors(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);
        $token = $user->createToken('postman')->plainTextToken;

        $this->withToken($token)
            ->putJson(route('api.users.update', $user), [
                'email' => 'not-an-email',
                'password' => 'short',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'password']);

        $this->assertSame('Original Name', $user->refresh()->name);
        $this->assertSame('original@example.com', $user->email);
    }
}
