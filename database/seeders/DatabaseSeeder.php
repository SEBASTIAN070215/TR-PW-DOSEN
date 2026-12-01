<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dosens = [
            [
                'email' => 'budi.santoso@test.com',
                'name'  => 'Budi Santoso',
                'pass' => 'budi123'
            ],
            [
                'email' => 'andi.pratama@test.com',
                'name'  => 'Andi Pratama',
                'pass' => 'andi123'
            ],
            [
                'email' => 'siti.rahmawati@test.com',
                'name'  => 'Siti Rahmawati',
                'pass' => 'siti123'
            ],
        ];

        foreach ($dosens as $dosen) {
            User::updateOrCreate(
                ['email' => $dosen['email']],
                [
                    'name'     => $dosen['name'],
                    'password' => Hash::make($dosen['pass']),
                    'role'     => 'dosen',
                ]
            );
        }

        $this->call([
            LaboratoriumSeeder::class,
            PeminjamanSeeder::class,
        ]);
    }
}