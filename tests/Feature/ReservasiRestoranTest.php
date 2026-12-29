<?php

namespace Tests\Feature;

use App\Models\Meja;
use App\Models\Reservasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservasiRestoranTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_restaurant_info_and_available_tables(): void
    {
        Meja::create(['nomor_meja' => 'M01', 'kapasitas' => 4, 'status' => 'tersedia']);
        Meja::create(['nomor_meja' => 'M02', 'kapasitas' => 2, 'status' => 'dipesan']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Restoran Rasa Nusantara');
        $response->assertSee('M01');
        $response->assertSee('Kapasitas maksimal');
        $response->assertDontSee('Meja M02');
    }

    public function test_table_crud_lifecycle(): void
    {
        // Index
        $this->get(route('meja.index'))->assertOk();

        // Create page
        $this->get(route('meja.create'))->assertOk();

        // Store
        $this->post(route('meja.store'), [
            'nomor_meja' => 'm09',
            'kapasitas' => 6,
            'status' => 'tersedia',
        ])->assertRedirect(route('meja.index'));

        $meja = Meja::where('nomor_meja', 'M09')->firstOrFail();
        $this->assertEquals(6, $meja->kapasitas);

        // Edit page
        $this->get(route('meja.edit', $meja->id))->assertOk()->assertSee('M09');

        // Update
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

    public function test_reservation_flow_from_form_to_confirmation_to_ticket(): void
    {
        $meja = Meja::create(['nomor_meja' => 'M03', 'kapasitas' => 4, 'status' => 'tersedia']);

        // Form page with pre-selected table
        $this->get(route('reservasi.create', ['meja_id' => $meja->id]))
            ->assertOk()
            ->assertSee('M03');

        // Submit to confirmation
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

        $this->post(route('reservasi.konfirmasi'), $payload)
            ->assertRedirect(route('reservasi.konfirmasi.show'));

        // Confirmation page shows review details
        $this->get(route('reservasi.konfirmasi.show'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('M03')
            ->assertSee('Dekat jendela')
            ->assertSee('Konfirmasi Pemesanan');

        // Not saved yet before confirming!
        $this->assertDatabaseCount('reservasi', 0);

        // Confirm and save
        $response = $this->post(route('reservasi.store'), $payload);
        $reservasi = Reservasi::firstOrFail();

        $response->assertRedirect(route('reservasi.sukses', $reservasi->id));

        // Ticket page
        $this->get(route('reservasi.sukses', $reservasi->id))
            ->assertOk()
            ->assertSee('Reservasi Berhasil!')
            ->assertSee($reservasi->kode_reservasi)
            ->assertSee('Budi Santoso')
            ->assertSee('M03');

        // LK 5 features: list, update status, delete
        $this->get(route('reservasi.index'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee($reservasi->kode_reservasi);

        $this->patch(route('reservasi.updateStatus', $reservasi->id), ['status' => 'dikonfirmasi'])
            ->assertRedirect(route('reservasi.index'));

        $this->assertEquals('dikonfirmasi', $reservasi->fresh()->status);

        $this->delete(route('reservasi.destroy', $reservasi->id))
            ->assertRedirect(route('reservasi.index'));

        $this->assertDatabaseMissing('reservasi', ['id' => $reservasi->id]);
    }

    public function test_reservation_rejects_guest_count_exceeding_table_capacity(): void
    {
        $meja = Meja::create(['nomor_meja' => 'M01', 'kapasitas' => 2, 'status' => 'tersedia']);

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
        $this->get(route('reservasi.konfirmasi.show'))
            ->assertRedirect(route('reservasi.create'));
    }
}
