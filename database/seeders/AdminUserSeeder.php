<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');

        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Set a valid ADMIN_EMAIL before running the admin seeder.');
        }

        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $name = config('admin.name');
            $password = config('admin.password');

            if (! is_string($name) || $name === '' || ! is_string($password) || strlen($password) < 8) {
                throw new InvalidArgumentException('Set ADMIN_NAME and an ADMIN_PASSWORD of at least 8 characters before creating the admin user.');
            }

            $user->name = $name;
            $user->password = Hash::make($password);
        }

        $user->role = 'admin';
        $user->save();
    }
}
