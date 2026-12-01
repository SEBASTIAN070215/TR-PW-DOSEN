<?php

namespace Tests\Feature;

use App\Models\Laboratorium;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAccessTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function dosen(): User
    {
        return User::factory()->create(['role' => 'dosen']);
    }

    private function lab(): Laboratorium
    {
        return Laboratorium::create([
            'kode_lab' => 'LAB-01',
            'nama_lab' => 'Lab Jaringan',
            'kapasitas' => 30,
            'lokasi' => 'Gedung A',
            'keterangan' => null,
        ]);
    }

    // ---------- Tamu ----------

    public function test_tamu_diarahkan_ke_login_dari_halaman_persetujuan(): void
    {
        $this->get('/persetujuan')->assertRedirect('/login');
        $this->get('/persetujuan/1')->assertRedirect('/login');
    }

    public function test_dosen_bisa_membuka_dashboard_tetapi_ditolak_dari_persetujuan(): void
    {
        $this->actingAs($this->dosen());

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Dosen')
            ->assertSee('Logout')
            ->assertDontSee('Persetujuan')
            ->assertDontSee(route('laboratoriums.index'));

        $this->get('/persetujuan')->assertForbidden();
    }

    public function test_admin_bisa_membuka_dashboard_dan_persetujuan(): void
    {
        $this->actingAs($this->admin());

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Logout')
            ->assertSee('Persetujuan')
            ->assertSee('Laboratorium');

        $this->get('/persetujuan')->assertOk();
    }

    public function test_tamu_bisa_melihat_halaman_login(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_root_mengarah_ke_dashboard_lalu_tamu_ke_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_halaman_manajemen(): void
    {
        $lab = $this->lab();

        $this->get('/laboratoriums')->assertRedirect('/login');
        $this->get('/laboratoriums/create')->assertRedirect('/login');
        $this->get("/laboratoriums/{$lab->id}/edit")->assertRedirect('/login');
    }

    public function test_tamu_tidak_bisa_menyimpan_atau_menghapus_data(): void
    {
        $lab = $this->lab();

        $this->post('/laboratoriums', [])->assertRedirect('/login');
        $this->delete("/laboratoriums/{$lab->id}")->assertRedirect('/login');

        $this->assertDatabaseHas('laboratoriums', ['id' => $lab->id]);
    }

    public function test_tamu_tidak_bisa_logout(): void
    {
        $this->post('/logout')->assertRedirect('/login');
    }

    // ---------- Login & logout ----------

    public function test_login_berhasil_dengan_kredensial_benar(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->create([
            'email' => 'admin@test.com',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'salah',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_memerlukan_email_dan_password(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_setelah_login_tamu_kembali_ke_halaman_yang_dituju(): void
    {
        User::factory()->create([
            'email' => 'admin@test.com',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->get('/laboratoriums/create')->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'rahasia123',
        ])->assertRedirect('/laboratoriums/create');
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $this->actingAs($this->admin())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/laboratoriums')->assertRedirect('/login');
    }

    public function test_pengguna_yang_sudah_login_tidak_bisa_membuka_halaman_login(): void
    {
        $this->actingAs($this->admin())->get('/login')->assertRedirect();
    }

    // ---------- Pengguna masuk ----------

    public function test_dosen_ditolak_dari_halaman_manajemen(): void
    {
        $lab = $this->lab();
        $this->actingAs($this->dosen());

        $this->get('/laboratoriums')->assertForbidden();
        $this->get('/laboratoriums/create')->assertForbidden();
        $this->delete("/laboratoriums/{$lab->id}")->assertForbidden();

        $this->assertDatabaseHas('laboratoriums', ['id' => $lab->id]);
    }

    public function test_admin_bisa_mengakses_halaman_manajemen(): void
    {
        $this->actingAs($this->admin());

        $this->get('/laboratoriums')->assertOk();
        $this->get('/laboratoriums/create')->assertOk();
    }

    public function test_admin_bisa_menambah_dan_menghapus_data(): void
    {
        $this->actingAs($this->admin());

        $this->post('/laboratoriums', [
            'kode_lab' => 'LAB-99',
            'nama_lab' => 'Lab Baru',
            'kapasitas' => 20,
            'lokasi' => 'Gedung B',
        ])->assertRedirect('/laboratoriums');

        $this->assertDatabaseHas('laboratoriums', ['kode_lab' => 'LAB-99']);

        $lab = Laboratorium::where('kode_lab', 'LAB-99')->first();
        $this->delete("/laboratoriums/{$lab->id}")->assertRedirect('/laboratoriums');
        $this->assertDatabaseMissing('laboratoriums', ['kode_lab' => 'LAB-99']);
    }
}