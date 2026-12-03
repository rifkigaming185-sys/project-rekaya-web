<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\BootstrapAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class BootstrapAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_creates_admin_from_configuration_without_overwriting_existing_password(): void
    {
        $password = 'temporary-password-for-test';

        config([
            'admin.bootstrap.email' => 'admin@example.com',
            'admin.bootstrap.name' => 'Admin',
            'admin.bootstrap.password_hash' => Hash::make($password),
        ]);

        $this->seed(BootstrapAdminSeeder::class);

        $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check($password, $admin->password));

        config([
            'admin.bootstrap.password_hash' => Hash::make('another-password-for-test'),
        ]);

        $this->seed(BootstrapAdminSeeder::class);

        $this->assertTrue(Hash::check($password, $admin->fresh()->password));
    }

    public function test_rejects_missing_bootstrap_credentials(): void
    {
        config([
            'admin.bootstrap.email' => null,
            'admin.bootstrap.password_hash' => null,
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Admin bootstrap requires a valid email address.');

        $this->seed(BootstrapAdminSeeder::class);
    }

    public function test_refuses_to_promote_an_existing_non_admin_account(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'user',
        ]);

        config([
            'admin.bootstrap.email' => $user->email,
            'admin.bootstrap.password_hash' => Hash::make('temporary-password-for-test'),
        ]);

        $exceptionMessage = null;

        try {
            $this->seed(BootstrapAdminSeeder::class);
        } catch (RuntimeException $exception) {
            $exceptionMessage = $exception->getMessage();
        }

        $this->assertSame('Admin bootstrap email already belongs to a non-admin user.', $exceptionMessage);
        $this->assertSame('user', $user->fresh()->role);
    }

    public function test_deploy_command_runs_migrations_and_bootstraps_configured_admin(): void
    {
        config([
            'admin.bootstrap.email' => 'admin@example.com',
            'admin.bootstrap.name' => 'Admin',
            'admin.bootstrap.password_hash' => Hash::make('temporary-password-for-test'),
        ]);

        $this->artisan('app:deploy-application')->assertExitCode(0);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_deploy_command_only_runs_migrations_without_bootstrap_configuration(): void
    {
        config([
            'admin.bootstrap.email' => null,
            'admin.bootstrap.password_hash' => null,
        ]);

        $this->artisan('app:deploy-application')->assertExitCode(0);

        $this->assertDatabaseCount('users', 0);
    }
}
