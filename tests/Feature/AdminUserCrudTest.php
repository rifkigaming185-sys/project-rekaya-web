<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'User Baru',
                'email' => 'baru@example.com',
                'phone' => '081234567890',
                'address' => 'Tangerang',
                'role' => 'user',
                'password' => 'password-baru',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'User berhasil ditambahkan.');

        $user = User::query()->where('email', 'baru@example.com')->firstOrFail();

        $this->assertSame('User Baru', $user->name);
        $this->assertSame('081234567890', $user->phone);
        $this->assertSame('Tangerang', $user->address);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('password-baru', $user->password));
    }

    public function test_admin_can_update_a_user_and_change_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'phone' => '081111111111',
            'address' => 'Alamat Lama',
            'role' => 'user',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
                'phone' => '082222222222',
                'address' => 'Alamat Baru',
                'role' => 'admin',
                'password' => 'password-baru',
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'User berhasil diperbarui.');

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertSame('082222222222', $user->phone);
        $this->assertSame('Alamat Baru', $user->address);
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('password-baru', $user->password));
    }

    public function test_admin_can_update_a_user_without_changing_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'password' => 'password-lama',
        ]);
        $originalPassword = $user->password;

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Nama Tetap',
                'email' => $user->email,
                'phone' => null,
                'address' => null,
                'role' => 'user',
                'password' => '',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user->refresh();

        $this->assertSame('Nama Tetap', $user->name);
        $this->assertSame($originalPassword, $user->password);
    }
}
