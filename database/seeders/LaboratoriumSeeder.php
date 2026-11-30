<?php

namespace Database\Seeders;

use App\Models\Laboratorium;
use Illuminate\Database\Seeder;

class LaboratoriumSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'kode_lab' => 'LAB-RPL-01',
                'nama_lab' => 'Lab Rekayasa Perangkat Lunak 1',
                'kapasitas' => 40,
                'lokasi' => 'Gedung FTIK Lt. 2',
                'keterangan' => 'PC desktop, proyektor, dan papan tulis.',
            ],
            [
                'kode_lab' => 'LAB-JAR-02',
                'nama_lab' => 'Lab Jaringan & Keamanan Sistem',
                'kapasitas' => 36,
                'lokasi' => 'Gedung FTIK Lt. 3',
                'keterangan' => 'Perangkat switch, router, dan simulasi jaringan.',
            ],
            [
                'kode_lab' => 'LAB-MM-03',
                'nama_lab' => 'Lab Multimedia & Komputasi Visual',
                'kapasitas' => 32,
                'lokasi' => 'Gedung FTIK Lt. 2',
                'keterangan' => 'Workstation desain dan audio-visual.',
            ],
        ];

        foreach ($data as $item) {
            Laboratorium::updateOrCreate(
                ['kode_lab' => $item['kode_lab']],
                $item
            );
        }
    }
}