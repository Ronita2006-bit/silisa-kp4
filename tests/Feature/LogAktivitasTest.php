<?php

namespace Tests\Feature;

use App\Models\JenisLimbah;
use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LogAktivitasTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $peran = 'admin', string $status = 'aktif'): User
    {
        return User::factory()->create([
            'peran' => $peran,
            'status' => $status,
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_admin_dapat_melihat_halaman_log_aktivitas_dan_filter(): void
    {
        $admin = $this->buatUser('admin');
        $operator = $this->buatUser('operator');

        LogAktivitas::create(['user_id' => $admin->id, 'aksi' => 'Menambahkan jenis limbah: Cangkang']);
        LogAktivitas::create(['user_id' => $operator->id, 'aksi' => 'Mencatat limbah Cangkang sebanyak 5 ton']);

        $this->actingAs($admin)
            ->get(route('admin.log-aktivitas.index'))
            ->assertOk()
            ->assertSee('WIB')
            ->assertSee('Menambahkan jenis limbah: Cangkang')
            ->assertSee('Mencatat limbah Cangkang sebanyak 5 ton');

        $this->actingAs($admin)
            ->get(route('admin.log-aktivitas.index', ['peran' => 'operator', 'q' => '5 ton']))
            ->assertOk()
            ->assertSee('Mencatat limbah Cangkang sebanyak 5 ton')
            ->assertDontSee('Menambahkan jenis limbah: Cangkang');
    }

    public function test_non_admin_tidak_dapat_mengakses_log_aktivitas(): void
    {
        $operator = $this->buatUser('operator');

        $this->actingAs($operator)
            ->get(route('admin.log-aktivitas.index'))
            ->assertForbidden();
    }

    public function test_login_dan_logout_tercatat_di_log_aktivitas(): void
    {
        $admin = $this->buatUser('admin');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Portal SiLiSa')
            ->assertSee('Masuk');

        $this->post('/login', [
            'peran' => 'admin',
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('admin.kelola-akun.index'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'Login ke sistem',
        ]);

        $this->post('/logout')->assertRedirect('/login');

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'Logout dari sistem',
        ]);
    }

    public function test_aksi_admin_kelola_akun_dan_jenis_limbah_tercatat(): void
    {
        $admin = $this->buatUser('admin');
        $target = $this->buatUser('operator');

        $this->actingAs($admin)
            ->get(route('admin.kelola-akun.index'))
            ->assertOk()
            ->assertSee('Kelola Akun')
            ->assertSee('Daftar Akun');

        $this->actingAs($admin)
            ->post(route('admin.kelola-akun.store'), [
                'name' => 'Budi Operator',
                'email' => 'budi@silisa.test',
                'peran' => 'operator',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'Menambahkan akun: budi@silisa.test (Operator)',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.kelola-akun.status', $target))
            ->assertRedirect();

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => "Menonaktifkan akun: {$target->email}",
        ]);

        $this->actingAs($admin)
            ->post(route('jenis-limbah.store'), [
                'nama' => 'Cangkang Sawit',
                'satuan' => 'ton',
                'persen_acuan' => 6.5,
                'kapasitas' => 300,
                'harga_default' => 800000,
                'aktif' => '1',
            ])
            ->assertRedirect(route('jenis-limbah.index'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'Menambahkan jenis limbah: Cangkang Sawit',
        ]);
    }

    public function test_aksi_operator_tercatat_di_log_aktivitas(): void
    {
        $operator = $this->buatUser('operator');
        $jenis = JenisLimbah::create([
            'nama' => 'Cangkang',
            'satuan' => 'ton',
            'persen_acuan' => 6.5,
            'kapasitas' => 300,
            'harga_default' => 800000,
            'aktif' => true,
        ]);

        $this->actingAs($operator)
            ->post(route('catat-limbah.limbah'), [
                'tgl_limbah' => now()->toDateString(),
                'jenis_limbah_id' => $jenis->id,
                'jumlah' => 10,
            ])
            ->assertRedirect(route('catat-limbah'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $operator->id,
            'aksi' => 'Mencatat limbah Cangkang sebanyak 10 ton',
        ]);

        $this->actingAs($operator)
            ->post(route('pembeli.store'), [
                'nama' => 'CV Sawit Jaya',
                'kontak' => '08123456789',
            ])
            ->assertRedirect('/pembeli');

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $operator->id,
            'aksi' => 'Menambahkan pembeli: CV Sawit Jaya',
        ]);

        $pembeli = Pembeli::where('nama', 'CV Sawit Jaya')->firstOrFail();

        $this->actingAs($operator)
            ->post(route('penjualan.store'), [
                'tanggal' => now()->toDateString(),
                'jenis_limbah_id' => $jenis->id,
                'pembeli_id' => $pembeli->id,
                'jumlah' => 4,
                'harga_per_ton' => 800000,
            ])
            ->assertRedirect(route('penjualan-keluar'));

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $operator->id,
            'aksi' => 'Mencatat penjualan Cangkang (4 ton) ke CV Sawit Jaya',
        ]);

        $this->actingAs($operator)
            ->get(route('pembeli'))
            ->assertOk()
            ->assertSee('CV Sawit Jaya')
            ->assertSee('Rp 3.200.000')
            ->assertSee('1 transaksi')
            ->assertSee('4 ton');
    }
}
