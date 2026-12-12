<?php

namespace Tests\Feature;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\Pembeli;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManajerStokLaporanTest extends TestCase
{
    use RefreshDatabase;

    private function buatManajer(): User
    {
        return User::factory()->create([
            'peran' => 'manajer',
            'status' => 'aktif',
        ]);
    }

    public function test_manajer_melihat_stok_dari_database(): void
    {
        $manajer = $this->buatManajer();

        $cangkang = JenisLimbah::create([
            'nama' => 'Cangkang',
            'satuan' => 'ton',
            'persen_acuan' => 6.5,
            'kapasitas' => 100,
            'harga_default' => 600000,
            'aktif' => true,
        ]);

        LimbahHarian::create([
            'tanggal' => now()->toDateString(),
            'jenis_limbah_id' => $cangkang->id,
            'jumlah' => 85,
        ]);

        $pembeli = Pembeli::create([
            'nama' => 'PT Sawit Makmur',
            'kontak' => '081234567890',
        ]);

        Penjualan::create([
            'tanggal' => now()->toDateString(),
            'jenis_limbah_id' => $cangkang->id,
            'pembeli_id' => $pembeli->id,
            'jumlah' => 5,
            'harga_per_ton' => 600000,
        ]);

        // Sisa stok = 80 ton (80% kapasitas 100 ton => Hampir penuh, estimasi nilai 80 * 600.000 = 48.000.000)
        $this->actingAs($manajer)
            ->get(route('manajer.stok'))
            ->assertOk()
            ->assertSee('Cangkang')
            ->assertSee('80')
            ->assertSee('Rp 48.000.000')
            ->assertSee('Hampir penuh');
    }

    public function test_manajer_melihat_laporan_filter_tanggal_dan_ekspor_csv(): void
    {
        $manajer = $this->buatManajer();

        $tkks = JenisLimbah::create([
            'nama' => 'Tandan Kosong (TKKS)',
            'satuan' => 'ton',
            'persen_acuan' => 23,
            'kapasitas' => 500,
            'harga_default' => 150000,
            'aktif' => true,
        ]);

        $pembeli = Pembeli::create(['nama' => 'CV Karya', 'kontak' => '081111']);

        LimbahHarian::create([
            'tanggal' => '2026-12-01',
            'jenis_limbah_id' => $tkks->id,
            'jumlah' => 50,
        ]);

        LimbahHarian::create([
            'tanggal' => '2026-12-10',
            'jenis_limbah_id' => $tkks->id,
            'jumlah' => 30,
        ]);

        Penjualan::create([
            'tanggal' => '2026-12-10',
            'jenis_limbah_id' => $tkks->id,
            'pembeli_id' => $pembeli->id,
            'jumlah' => 10,
            'harga_per_ton' => 200000,
        ]);

        $this->actingAs($manajer)
            ->get(route('laporan', ['dari' => '2026-12-09', 'sampai' => '2026-12-12']))
            ->assertOk()
            ->assertSee('Tandan Kosong (TKKS)')
            ->assertSee('CV Karya')
            ->assertSee('Rp 2.000.000');

        $response = $this->actingAs($manajer)
            ->get(route('laporan.excel', ['dari' => '2026-12-09', 'sampai' => '2026-12-12']))
            ->assertOk();

        $this->assertStringContainsString('Tandan Kosong (TKKS)', $response->streamedContent());
        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $manajer->id,
        ]);
    }

    public function test_manajer_dapat_melihat_halaman_detail(): void
    {
        $manajer = $this->buatManajer();

        $this->actingAs($manajer)
            ->get(route('manajer.detail'))
            ->assertOk()
            ->assertSee('Detail Pengelolaan Limbah')
            ->assertSee('Dihasilkan vs Terjual');
    }

    public function test_non_manajer_ditolak_di_halaman_manajer(): void
    {
        $operator = User::factory()->create(['peran' => 'operator', 'status' => 'aktif']);

        $this->actingAs($operator)->get(route('manajer.stok'))->assertForbidden();
        $this->actingAs($operator)->get(route('laporan'))->assertForbidden();
        $this->actingAs($operator)->get(route('manajer.detail'))->assertForbidden();
    }
}
