<?php

namespace Tests\Feature;

use App\Models\User;  
use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void                   // <-- 2. tambahkan method ini
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_root_mengarah_ke_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_tampil_saat_data_kosong(): void
    {
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Permohonan')
            ->assertSee('Tidak ada permohonan yang menunggu.');
    }

    public function test_dashboard_menghitung_metrik_dengan_benar(): void
    {
        $lab = Laboratorium::factory()->create(['nama_lab' => 'Lab Favorit']);
        Laboratorium::factory()->create();

        Peminjaman::factory()->count(3)->create(['laboratorium_id' => $lab->id]);
        Peminjaman::factory()->disetujui()->create([
            'laboratorium_id' => $lab->id,
            'tanggal' => today()->toDateString(),
        ]);
        Peminjaman::factory()->disetujui()->create([
            'laboratorium_id' => $lab->id,
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:00:00',
        ]);
        Peminjaman::factory()->ditolak()->create(['laboratorium_id' => $lab->id]);

        $response = $this->get(route('dashboard'))->assertOk();

        $metrics = $response->viewData('metrics');
        $this->assertSame(6, $metrics['total_permohonan']);
        $this->assertSame(3, $metrics['menunggu']);
        $this->assertSame(2, $metrics['disetujui']);
        $this->assertSame(1, $metrics['ditolak']);
        $this->assertSame(2, $metrics['total_laboratorium']);
        $this->assertSame(1, $metrics['peminjaman_hari_ini']);
        $this->assertEquals(66.7, $metrics['tingkat_persetujuan']);

        $this->assertSame('Lab Favorit', $response->viewData('laboratoriumTerpopuler')->first()->nama_lab);
        $this->assertCount(3, $response->viewData('permohonanMenunggu'));
        $this->assertCount(1, $response->viewData('jadwalHariIni'));
    }
}
