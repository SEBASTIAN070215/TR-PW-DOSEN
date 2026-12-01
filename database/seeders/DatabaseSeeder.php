<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'dosen@example.com'],
            [
                'name' => 'Dosen Pengajar',
                'password' => Hash::make('dosen123'),
                'role' => 'dosen',
            ]
        );

        $this->call([
            LaboratoriumSeeder::class,
            PeminjamanSeeder::class,
        ]);
    }
}