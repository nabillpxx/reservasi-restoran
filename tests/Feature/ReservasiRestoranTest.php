<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Reservasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian otomatis alur publik, autentikasi, pemisahan dashboard Admin/User,
 * CRUD meja (khusus admin), dan alur reservasi lengkap.
 */
class ReservasiRestoranTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Restoran',
            'email' => 'admin@test.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'no_hp' => '081200000001',
        ]);
    }

    private function createUser(string $email = 'user@test.id', string $name = 'Budi Santoso'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('user123'),
            'role' => 'user',
            'no_hp' => '081234567890',
        ]);
    }

    public function test_homepage_displays_restaurant_info_and_available_tables(): void
    {
        Meja::create(['nomor_meja' => 'M01', 'kapasitas' => 4, 'status' => 'tersedia']);
        Meja::create(['nomor_meja' => 'M02', 'kapasitas' => 2, 'status' => 'dipesan']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Restoran Rasa Nusantara');
        $response->assertSee('M01');
        $response->assertSee('Masuk ke Akun');
    }

    public function test_guests_are_redirected_to_login_for_protected_routes(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));
        $this->get(route('meja.index'))->assertRedirect(route('login'));
        $this->get(route('reservasi.index'))->assertRedirect(route('login'));
        $this->get(route('reservasi.create'))->assertRedirect(route('login'));
    }

    public function test_admin_and_user_login_redirect_to_separate_dashboards(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser();

        // Login sebagai admin -> diarahkan ke admin.dashboard
        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'admin123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Operasional');

        // Logout admin
        $this->post(route('logout'))->assertRedirect(route('home'));

        // Login sebagai user -> diarahkan ke user.dashboard
        $this->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'user123',
        ])->assertRedirect(route('user.dashboard'));

        $this->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Akun Pelanggan');

        // User tidak boleh mengakses area admin (403 Forbidden)
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('meja.index'))->assertForbidden();
        $this->get(route('reservasi.index'))->assertForbidden();
    }

    public function test_register_always_creates_user_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'baru@example.com',
            'no_hp' => '081299998888',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin', // Percobaan kirim role admin harus diabaikan
        ])->assertRedirect(route('user.dashboard'));

        $created = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertEquals('user', $created->role);
        $this->assertAuthenticatedAs($created);
    }

    public function test_admin_can_manage_table_crud_lifecycle(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        // Index & Create page
        $this->get(route('meja.index'))->assertOk();
        $this->get(route('meja.create'))->assertOk();

        // Store
        $this->post(route('meja.store'), [
            'nomor_meja' => 'm09',
            'kapasitas' => 6,
            'status' => 'tersedia',
        ])->assertRedirect(route('meja.index'));

        $meja = Meja::where('nomor_meja', 'M09')->firstOrFail();
        $this->assertEquals(6, $meja->kapasitas);

        // Edit page & Update
        $this->get(route('meja.edit', $meja->id))->assertOk()->assertSee('M09');
        $this->put(route('meja.update', $meja->id), [
            'nomor_meja' => 'VIP1',
            'kapasitas' => 8,
            'status' => 'tidak_tersedia',
        ])->assertRedirect(route('meja.index'));

        $meja->refresh();
        $this->assertEquals('VIP1', $meja->nomor_meja);
        $this->assertEquals(8, $meja->kapasitas);
        $this->assertEquals('tidak_tersedia', $meja->status);

        // Delete
        $this->delete(route('meja.destroy', $meja->id))
            ->assertRedirect(route('meja.index'));

        $this->assertDatabaseMissing('meja', ['id' => $meja->id]);
    }

    public function test_user_reservation_flow_ownership_and_admin_management(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createUser('budi@example.com', 'Budi Santoso');
        $otherUser = $this->createUser('lain@example.com', 'User Lain');
        $meja = Meja::create(['nomor_meja' => 'M03', 'kapasitas' => 4, 'status' => 'tersedia']);

        // User login & membuka form reservasi (prefill data akun)
        $this->actingAs($user);
        $this->get(route('reservasi.create', ['meja_id' => $meja->id]))
            ->assertOk()
            ->assertSee('M03')
            ->assertSee('Budi Santoso');

        $payload = [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'no_hp' => '081234567890',
            'meja_id' => $meja->id,
            'tanggal' => '2026-12-30',
            'jam' => '19:00',
            'jumlah_tamu' => 3,
            'catatan' => 'Dekat jendela',
        ];

        // Tahap konfirmasi (belum tersimpan di DB)
        $this->post(route('reservasi.konfirmasi'), $payload)
            ->assertRedirect(route('reservasi.konfirmasi.show'));

        $this->get(route('reservasi.konfirmasi.show'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Konfirmasi &amp; Simpan', false);

        $this->assertDatabaseCount('reservasi', 0);

        // Simpan reservasi -> terhubung dengan user_id Budi
        $response = $this->post(route('reservasi.store'), $payload);
        $reservasi = Reservasi::firstOrFail();
        $this->assertEquals($user->id, $reservasi->user_id);

        $response->assertRedirect(route('reservasi.sukses', $reservasi->id));

        // Budi dapat melihat tiket, mengunduh PDF, & melihat dashboard pribadinya
        $this->get(route('reservasi.sukses', $reservasi->id))
            ->assertOk()
            ->assertSee($reservasi->kode_reservasi);

        $this->get(route('reservasi.pdf', $reservasi->id))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee($reservasi->kode_reservasi);

        // User lain TIDAK boleh melihat atau mengunduh tiket PDF Budi
        $this->actingAs($otherUser);
        $this->get(route('reservasi.sukses', $reservasi->id))->assertForbidden();
        $this->get(route('reservasi.pdf', $reservasi->id))->assertForbidden();

        // User biasa TIDAK boleh mengekspor laporan PDF admin
        $this->get(route('reservasi.exportPdf'))->assertForbidden();

        // Admin dapat melihat, mengekspor laporan PDF, mengubah status, dan menghapus reservasi
        $this->actingAs($admin);
        $this->get(route('reservasi.index'))
            ->assertOk()
            ->assertSee('Budi Santoso');

        $this->get(route('reservasi.exportPdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->from(route('reservasi.index'))
            ->patch(route('reservasi.updateStatus', $reservasi->id), ['status' => 'dikonfirmasi'])
            ->assertRedirect(route('reservasi.index'));

        $this->assertEquals('dikonfirmasi', $reservasi->fresh()->status);

        $this->delete(route('reservasi.destroy', $reservasi->id))
            ->assertRedirect(route('reservasi.index'));

        $this->assertDatabaseMissing('reservasi', ['id' => $reservasi->id]);
    }

    public function test_user_can_cancel_own_pending_reservation(): void
    {
        $user = $this->createUser();
        $meja = Meja::create(['nomor_meja' => 'M04', 'kapasitas' => 4, 'status' => 'tersedia']);

        $this->actingAs($user);
        $this->post(route('reservasi.store'), [
            'nama' => $user->name,
            'email' => $user->email,
            'no_hp' => $user->no_hp,
            'meja_id' => $meja->id,
            'tanggal' => '2026-12-30',
            'jam' => '20:00',
            'jumlah_tamu' => 2,
        ]);

        $reservasi = Reservasi::firstOrFail();

        $this->patch(route('user.reservasi.batal', $reservasi->id))
            ->assertRedirect(route('user.dashboard'));

        $this->assertEquals('dibatalkan', $reservasi->fresh()->status);
    }

    public function test_reservation_rejects_guest_count_exceeding_table_capacity(): void
    {
        $user = $this->createUser();
        $meja = Meja::create(['nomor_meja' => 'M01', 'kapasitas' => 2, 'status' => 'tersedia']);

        $this->actingAs($user);
        $this->post(route('reservasi.konfirmasi'), [
            'nama' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'no_hp' => '081200001111',
            'meja_id' => $meja->id,
            'tanggal' => '2026-12-30',
            'jam' => '18:30',
            'jumlah_tamu' => 5,
        ])->assertSessionHasErrors('jumlah_tamu');

        $this->assertDatabaseCount('reservasi', 0);
    }

    public function test_direct_access_to_confirmation_without_draft_redirects_to_form(): void
    {
        $user = $this->createUser();
        $this->actingAs($user);

        $this->get(route('reservasi.konfirmasi.show'))
            ->assertRedirect(route('reservasi.create'));
    }
}
