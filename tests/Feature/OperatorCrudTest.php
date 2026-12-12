<?php

namespace Tests\Feature;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\Pembeli;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperatorCrudTest extends TestCase
{
    use RefreshDatabase;

    private function buatOperator(): User
    {
        return User::factory()->create([
            'peran' => 'operator',
            'status' => 'aktif',
        ]);
    }

    public function test_crud_pembeli_lengkap(): void
    {
        $operator = $this->buatOperator();

        // Create
        $this->actingAs($operator)
            ->post(route('pembeli.store'), [
                'nama' => 'PT Sawit Prima',
                'kontak' => '081200001111',
            ])
            ->assertRedirect(route('pembeli'));

        $pembeli = Pembeli::where('nama', 'PT Sawit Prima')->firstOrFail();

        // Read
        $this->actingAs($operator)
            ->get(route('pembeli'))
            ->assertOk()
            ->assertSee('PT Sawit Prima');

        // Update
        $this->actingAs($operator)
            ->put(route('pembeli.update', $pembeli), [
                'nama' => 'PT Sawit Prima Jaya',
                'kontak' => '081299998888',
            ])
            ->assertRedirect(route('pembeli'));

        $this->assertDatabaseHas('pembeli', [
            'id' => $pembeli->id,
            'nama' => 'PT Sawit Prima Jaya',
            'kontak' => '081299998888',
        ]);

        // Delete
        $this->actingAs($operator)
            ->delete(route('pembeli.destroy', $pembeli))
            ->assertRedirect(route('pembeli'));

        $this->assertDatabaseMissing('pembeli', ['id' => $pembeli->id]);
    }

    public function test_crud_limbah_harian_lengkap(): void
    {
        $operator = $this->buatOperator();
        $jenis = JenisLimbah::create([
            'nama' => 'Cangkang',
            'satuan' => 'ton',
            'persen_acuan' => 6.5,
            'kapasitas' => 200,
            'harga_default' => 600000,
            'aktif' => true,
        ]);

        // Create
        $this->actingAs($operator)
            ->post(route('catat-limbah.limbah'), [
                'tgl_limbah' => '2026-12-10',
                'jenis_limbah_id' => $jenis->id,
                'jumlah' => 15,
            ])
            ->assertRedirect(route('catat-limbah'));

        $catatan = LimbahHarian::firstOrFail();

        // Read
        $this->actingAs($operator)
            ->get(route('catat-limbah'))
            ->assertOk()
            ->assertSee('Riwayat catatan limbah')
            ->assertSee('Cangkang');

        // Update
        $this->actingAs($operator)
            ->put(route('catat-limbah.limbah.update', $catatan), [
                'tgl_limbah' => '2026-12-11',
                'jenis_limbah_id' => $jenis->id,
                'jumlah' => 25,
            ])
            ->assertRedirect(route('catat-limbah'));

        $this->assertDatabaseHas('limbah_harian', [
            'id' => $catatan->id,
            'jumlah' => 25,
        ]);

        // Delete
        $this->actingAs($operator)
            ->delete(route('catat-limbah.limbah.destroy', $catatan))
            ->assertRedirect(route('catat-limbah'));

        $this->assertDatabaseMissing('limbah_harian', ['id' => $catatan->id]);
    }

    public function test_crud_penjualan_keluar_lengkap(): void
    {
        $operator = $this->buatOperator();
        $jenis = JenisLimbah::create([
            'nama' => 'Serat (Fiber)',
            'satuan' => 'ton',
            'persen_acuan' => 13,
            'kapasitas' => 250,
            'harga_default' => 300000,
            'aktif' => true,
        ]);

        LimbahHarian::create([
            'tanggal' => '2026-12-10',
            'jenis_limbah_id' => $jenis->id,
            'jumlah' => 30,
        ]);

        $pembeli = Pembeli::create([
            'nama' => 'CV Mitra Abadi',
            'kontak' => '081300002222',
        ]);

        // Create
        $this->actingAs($operator)
            ->post(route('penjualan.store'), [
                'tanggal' => '2026-12-10',
                'jenis_limbah_id' => $jenis->id,
                'pembeli_id' => $pembeli->id,
                'jumlah' => 10,
                'harga_per_ton' => 300000,
            ])
            ->assertRedirect(route('penjualan-keluar'));

        $penjualan = Penjualan::firstOrFail();

        // Update (stok 30 - 10 = 20, ditambah jumlah lama 10 => boleh sampai 30)
        $this->actingAs($operator)
            ->put(route('penjualan.update', $penjualan), [
                'tanggal' => '2026-12-11',
                'jenis_limbah_id' => $jenis->id,
                'pembeli_id' => $pembeli->id,
                'jumlah' => 18,
                'harga_per_ton' => 320000,
            ])
            ->assertRedirect(route('penjualan-keluar'));

        $this->assertDatabaseHas('penjualan', [
            'id' => $penjualan->id,
            'jumlah' => 18,
            'harga_per_ton' => 320000,
        ]);

        // Delete
        $this->actingAs($operator)
            ->delete(route('penjualan.destroy', $penjualan))
            ->assertRedirect(route('penjualan-keluar'));

        $this->assertDatabaseMissing('penjualan', ['id' => $penjualan->id]);
    }
}
