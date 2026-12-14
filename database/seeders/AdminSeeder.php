<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = strtolower(trim((string) config('admin_seed.email')));
        $password = config('admin_seed.password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($password) || strlen($password) < 12 || strlen($password) > 72) {
            throw new RuntimeException('Set ADMIN_EMAIL and a 12–72 byte ADMIN_PASSWORD in .env before seeding.');
        }

        $admin = User::unguarded(fn () => User::firstOrCreate(['email' => $email], [
            'name' => 'AAMAS 2027 Admin',
            'password' => $password,
            'staff_role' => 'admin',
        ]));

        if ($admin->staff_role !== 'admin') {
            throw new RuntimeException('ADMIN_EMAIL already belongs to a non-admin staff account. Choose a separate email.');
        }
    }
}
