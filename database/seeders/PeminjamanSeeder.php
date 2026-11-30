<?php

namespace Database\Seeders;

use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;

class PeminjamanSeeder extends Seeder
{
    public function run(): void
    {
        $labRpl = Laboratorium::where('kode_lab', 'LAB-RPL-01')->first();
        $labJar = Laboratorium::where('kode_lab', 'LAB-JAR-02')->first();

        if ($labRpl) {
            Peminjaman::firstOrCreate(
                [
                    'laboratorium_id' => $labRpl->id,
                    'nama_peminjam' => 'Budi Santoso',
                    'tanggal' => now()->toDateString(),
                    'jam_mulai' => '09:00:00',
                ],
                [
                    'jam_selesai' => '11:00:00',
                    'tujuan' => 'Latihan tim lomba pengembangan aplikasi web',
                    'status' => 'disetujui',
                    'catatan_admin' => 'Disetujui, harap jaga kebersihan ruang.',
                ]
            );

            Peminjaman::firstOrCreate(
                [
                    'laboratorium_id' => $labRpl->id,
                    'nama_peminjam' => 'Siti Rahmawati',
                    'tanggal' => now()->addDay()->toDateString(),
                    'jam_mulai' => '13:00:00',
                ],
                [
                    'jam_selesai' => '15:00:00',
                    'tujuan' => 'Diskusi dan persiapan presentasi proyek kelompok',
                    'status' => 'menunggu',
                    'catatan_admin' => null,
                ]
            );
        }

        if ($labJar) {
            Peminjaman::firstOrCreate(
                [
                    'laboratorium_id' => $labJar->id,
                    'nama_peminjam' => 'Andi Pratama',
                    'tanggal' => now()->addDay()->toDateString(),
                    'jam_mulai' => '10:00:00',
                ],
                [
                    'jam_selesai' => '12:00:00',
                    'tujuan' => 'Praktikum mandiri konfigurasi topologi jaringan',
                    'status' => 'ditolak',
                    'catatan_admin' => 'Bentrok dengan jadwal pemeliharaan perangkat.',
                ]
            );
        }
    }
}