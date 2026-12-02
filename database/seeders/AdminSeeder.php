<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@jbsd.local');
        $username = env('ADMIN_USERNAME', 'admin');
        $password = env('ADMIN_PASSWORD', 'admin');

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'JBSD Admin',
                'username' => $username,
                'password' => $password,
                'is_admin' => true,
            ],
        );

        if (! $user->is_admin) {
            $user->forceFill(['is_admin' => true])->save();
        }

        $this->command?->info("Admin account ready: {$username}");
    }
}
