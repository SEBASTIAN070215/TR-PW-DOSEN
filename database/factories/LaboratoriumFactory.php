<?php

namespace Database\Factories;

use App\Models\Laboratorium;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Laboratorium>
 */
class LaboratoriumFactory extends Factory
{
    protected $model = Laboratorium::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_lab' => 'LAB-'.fake()->unique()->bothify('???-##'),
            'nama_lab' => 'Laboratorium '.fake()->words(2, true),
            'kapasitas' => fake()->numberBetween(10, 50),
            'lokasi' => 'Gedung '.fake()->randomLetter(),
            'keterangan' => null,
        ];
    }
}
