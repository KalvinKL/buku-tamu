<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = (string) config('guestbook.admin.username');
        $password = (string) config('guestbook.admin.password');

        if (! preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username) || $password === '') {
            throw new RuntimeException('Set a valid ADMIN_USERNAME (3-50 characters) and a non-empty ADMIN_PASSWORD before seeding.');
        }

        User::updateOrCreate(
            ['username' => $username],
            [
                'name' => 'Administrator',
                'email' => $username.'@guestbook.local',
                'password' => Hash::make($password),
            ],
        );
    }
}
