<?php

namespace Database\Factories;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Peminjaman>
 */
class PeminjamanFactory extends Factory
{
    protected $model = Peminjaman::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'laboratorium_id' => Laboratorium::factory(),
            'nama_peminjam' => fake()->name(),
            'tanggal' => now()->addDay()->toDateString(),
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'tujuan' => fake()->sentence(),
            'status' => Peminjaman::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ];
    }

    public function disetujui(): static
    {
        return $this->state(fn () => ['status' => Peminjaman::STATUS_DISETUJUI]);
    }

    public function ditolak(): static
    {
        return $this->state(fn () => [
            'status' => Peminjaman::STATUS_DITOLAK,
            'catatan_admin' => 'Jadwal bentrok.',
        ]);
    }
}
