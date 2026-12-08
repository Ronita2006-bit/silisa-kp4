<?php

namespace Tests\Feature;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\Pembeli;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardOperatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_dapat_melihat_dashboard_dengan_data_database(): void
    {
        $operator = User::factory()->create(['peran' => 'operator', 'status' => 'aktif']);

        $jenis = JenisLimbah::create([
            'nama' => 'Cangkang',
            'satuan' => 'ton',
            'persen_acuan' => 6.5,
            'kapasitas' => 100,
            'harga_default' => 600000,
            'aktif' => true,
        ]);

        LimbahHarian::create([
            'tanggal' => now()->toDateString(),
            'jenis_limbah_id' => $jenis->id,
            'jumlah' => 90,
        ]);

        $pembeli = Pembeli::create([
            'nama' => 'PT Karya',
            'kontak' => '08123456789',
        ]);

        Penjualan::create([
            'tanggal' => now()->toDateString(),
            'jenis_limbah_id' => $jenis->id,
            'pembeli_id' => $pembeli->id,
            'jumlah' => 5,
            'harga_per_ton' => 600000,
        ]);

        $this->actingAs($operator)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($operator->name)
            ->assertSee('Cangkang')
            ->assertSee('PT Karya')
            ->assertSee('Rp 3.000.000')
            ->assertSee('Stok Cangkang hampir penuh');
    }

    public function test_dashboard_tetap_aman_saat_data_kosong(): void
    {
        $operator = User::factory()->create(['peran' => 'operator', 'status' => 'aktif']);

        $this->actingAs($operator)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Semua stok dalam kondisi aman')
            ->assertSee('Belum ada transaksi penjualan tercatat.');
    }

    public function test_admin_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->create(['peran' => 'admin', 'status' => 'aktif']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }
}
