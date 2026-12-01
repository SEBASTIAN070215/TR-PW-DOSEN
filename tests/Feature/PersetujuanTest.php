<?php

namespace Tests\Feature;

use App\Models\User;  
use App\Models\Laboratorium;
use App\Models\Peminjaman;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersetujuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void                   // <-- 2. tambahkan method ini
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_daftar_permohonan_tampil_dan_bisa_difilter_berdasarkan_status(): void
    {
        Peminjaman::factory()->create(['nama_peminjam' => 'Pemohon Menunggu']);
        Peminjaman::factory()->disetujui()->create(['nama_peminjam' => 'Pemohon Disetujui']);
        Peminjaman::factory()->ditolak()->create(['nama_peminjam' => 'Pemohon Ditolak']);

        $this->get(route('persetujuan.index'))
            ->assertOk()
            ->assertSee('Pemohon Menunggu')
            ->assertSee('Pemohon Disetujui')
            ->assertSee('Pemohon Ditolak');

        $this->get(route('persetujuan.index', ['status' => 'ditolak']))
            ->assertOk()
            ->assertSee('Pemohon Ditolak')
            ->assertDontSee('Pemohon Menunggu')
            ->assertDontSee('Pemohon Disetujui');
    }

    public function test_halaman_detail_permohonan_tampil(): void
    {
        $peminjaman = Peminjaman::factory()->create(['nama_peminjam' => 'Detail Pemohon']);

        $this->get(route('persetujuan.show', $peminjaman))
            ->assertOk()
            ->assertSee('Detail Pemohon');
    }

    public function test_admin_dapat_menyetujui_permohonan(): void
    {
        $peminjaman = Peminjaman::factory()->create();

        $this->patch(route('persetujuan.proses', $peminjaman), ['status' => 'disetujui'])
            ->assertRedirect(route('persetujuan.index'))
            ->assertSessionHas('success');

        $this->assertSame('disetujui', $peminjaman->fresh()->status);
    }

    public function test_admin_dapat_menolak_permohonan_dengan_alasan(): void
    {
        $peminjaman = Peminjaman::factory()->create();

        $this->patch(route('persetujuan.proses', $peminjaman), [
            'status' => 'ditolak',
            'catatan_admin' => 'Laboratorium sedang dipakai praktikum.',
        ])->assertSessionHas('success');

        $peminjaman->refresh();
        $this->assertSame('ditolak', $peminjaman->status);
        $this->assertSame('Laboratorium sedang dipakai praktikum.', $peminjaman->catatan_admin);
    }

    public function test_penolakan_wajib_menyertakan_alasan(): void
    {
        $peminjaman = Peminjaman::factory()->create();

        $this->patch(route('persetujuan.proses', $peminjaman), ['status' => 'ditolak'])
            ->assertSessionHasErrors('catatan_admin');

        $this->assertSame('menunggu', $peminjaman->fresh()->status);
    }

    public function test_status_tidak_valid_ditolak_validasi(): void
    {
        $peminjaman = Peminjaman::factory()->create();

        $this->patch(route('persetujuan.proses', $peminjaman), ['status' => 'selesai'])
            ->assertSessionHasErrors('status');
    }

    public function test_admin_dapat_mengembalikan_status_ke_menunggu(): void
    {
        $peminjaman = Peminjaman::factory()->ditolak()->create();

        $this->patch(route('persetujuan.proses', $peminjaman), ['status' => 'menunggu']);

        $peminjaman->refresh();
        $this->assertSame('menunggu', $peminjaman->status);
        $this->assertNull($peminjaman->catatan_admin);
    }

    public function test_tidak_dapat_menyetujui_jadwal_yang_bentrok(): void
    {
        $lab = Laboratorium::factory()->create();

        Peminjaman::factory()->disetujui()->create([
            'laboratorium_id' => $lab->id,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
        ]);

        $bentrok = Peminjaman::factory()->create([
            'laboratorium_id' => $lab->id,
            'jam_mulai' => '10:00:00',
            'jam_selesai' => '12:00:00',
        ]);

        $this->patch(route('persetujuan.proses', $bentrok), ['status' => 'disetujui'])
            ->assertSessionHas('error');

        $this->assertSame('menunggu', $bentrok->fresh()->status);
    }

    public function test_jadwal_bersebelahan_tidak_dianggap_bentrok(): void
    {
        $lab = Laboratorium::factory()->create();

        Peminjaman::factory()->disetujui()->create([
            'laboratorium_id' => $lab->id,
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
        ]);

        $berikutnya = Peminjaman::factory()->create([
            'laboratorium_id' => $lab->id,
            'jam_mulai' => '11:00:00',
            'jam_selesai' => '13:00:00',
        ]);

        $this->patch(route('persetujuan.proses', $berikutnya), ['status' => 'disetujui'])
            ->assertSessionHas('success');

        $this->assertSame('disetujui', $berikutnya->fresh()->status);
    }
}
