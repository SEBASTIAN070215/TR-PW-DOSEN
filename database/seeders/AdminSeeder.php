<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew(['email' => 'admin@test.com']);

        $user->forceFill([
            'name' => 'Administrator',
            'password' => 'admin123',
            'role' => 'admin',
        ])->save();
    }
}