<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class BootstrapAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = config('admin.bootstrap.email');
        $name = config('admin.bootstrap.name');
        $passwordHash = config('admin.bootstrap.password_hash');

        if (! is_string($email) || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new RuntimeException('Admin bootstrap requires a valid email address.');
        }

        if (! is_string($passwordHash) || ! Hash::isHashed($passwordHash) || ! Hash::verifyConfiguration($passwordHash)) {
            throw new RuntimeException('Admin bootstrap requires a valid password hash.');
        }

        $admin = User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => is_string($name) && $name !== '' ? $name : 'Admin',
                'role' => 'admin',
                'password' => $passwordHash,
            ],
        );

        if ($admin->role !== 'admin') {
            throw new RuntimeException('Admin bootstrap email already belongs to a non-admin user.');
        }
    }
}
