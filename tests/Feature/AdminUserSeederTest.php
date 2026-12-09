<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_admin_using_environment_configuration(): void
    {
        config([
            'admin.name' => 'Project Admin',
            'admin.email' => 'admin@example.com',
            'admin.password' => 'secure-password',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('secure-password', $admin->password));
    }

    public function test_it_promotes_an_existing_account_without_changing_its_password(): void
    {
        config([
            'admin.name' => 'Project Admin',
            'admin.email' => 'existing@example.com',
            'admin.password' => null,
        ]);

        $user = User::factory()->create([
            'email' => 'existing@example.com',
            'password' => 'existing-password',
        ]);
        $passwordHash = $user->password;

        $this->seed(AdminUserSeeder::class);

        $user->refresh();
        $this->assertSame('admin', $user->role);
        $this->assertSame($passwordHash, $user->password);
    }
}
