<?php

namespace App\Support;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\Penjualan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class StokLimbah
{
    /**
     * Hitung stok aktual seluruh jenis limbah aktif dari database.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function stokSekarang(): Collection
    {
        $jenisList = JenisLimbah::where('aktif', true)->orderBy('nama')->get();

        $masukPerJenis = LimbahHarian::query()
            ->selectRaw('jenis_limbah_id, SUM(jumlah) as total')
            ->groupBy('jenis_limbah_id')
            ->pluck('total', 'jenis_limbah_id');

        $keluarPerJenis = Penjualan::query()
            ->selectRaw('jenis_limbah_id, SUM(jumlah) as total, SUM(jumlah * harga_per_ton) as pendapatan')
            ->groupBy('jenis_limbah_id')
            ->get()
            ->keyBy('jenis_limbah_id');

        return $jenisList->map(function (JenisLimbah $jenis) use ($masukPerJenis, $keluarPerJenis): array {
            $dihasilkan = round((float) ($masukPerJenis[$jenis->id] ?? 0), 2);
            $terjual = round((float) ($keluarPerJenis[$jenis->id]->total ?? 0), 2);
            $jumlah = max(0, round($dihasilkan - $terjual, 2));
            $kapasitas = (float) $jenis->kapasitas;
            $ruang = max(0, round($kapasitas - $jumlah, 2));
            $persen = $kapasitas > 0 ? (int) round(min(100, ($jumlah / $kapasitas) * 100)) : 0;
            $pendapatan = (float) ($keluarPerJenis[$jenis->id]->pendapatan ?? 0);
            $hargaDefault = (float) ($jenis->harga_default ?? 0);
            $nilaiStok = round($jumlah * $hargaDefault);

            $level = $persen >= 85 ? 'danger' : ($persen >= 75 ? 'warn' : 'ok');
            $status = $persen >= 100 ? 'Penuh' : ($persen >= 75 ? 'Hampir penuh' : 'Aman');

            return [
                'id' => $jenis->id,
                'nama' => $jenis->nama,
                'satuan' => $jenis->satuan,
                'dihasilkan' => $dihasilkan,
                'terjual' => $terjual,
                'jumlah' => $jumlah,
                'kapasitas' => $kapasitas,
                'ruang' => $ruang,
                'persen' => $persen,
                'harga_default' => $hargaDefault,
                'nilai_stok' => $nilaiStok,
                'pendapatan' => $pendapatan,
                'level' => $level,
                'status' => $status,
            ];
        })->values();
    }

    /**
     * Rekap produksi, penjualan, pendapatan, dan stok untuk laporan (opsional filter tanggal).
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function rekapPeriode(?string $dari = null, ?string $sampai = null): Collection
    {
        $jenisList = JenisLimbah::where('aktif', true)->orderBy('nama')->get();

        $masukTotal = LimbahHarian::query()
            ->selectRaw('jenis_limbah_id, SUM(jumlah) as total')
            ->groupBy('jenis_limbah_id')
            ->pluck('total', 'jenis_limbah_id');

        $keluarTotal = Penjualan::query()
            ->selectRaw('jenis_limbah_id, SUM(jumlah) as total')
            ->groupBy('jenis_limbah_id')
            ->pluck('total', 'jenis_limbah_id');

        $masukPeriode = LimbahHarian::query()
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->selectRaw('jenis_limbah_id, SUM(jumlah) as total')
            ->groupBy('jenis_limbah_id')
            ->pluck('total', 'jenis_limbah_id');

        $keluarPeriode = Penjualan::query()
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->selectRaw('jenis_limbah_id, SUM(jumlah) as total, SUM(jumlah * harga_per_ton) as pendapatan')
            ->groupBy('jenis_limbah_id')
            ->get()
            ->keyBy('jenis_limbah_id');

        return $jenisList->map(function (JenisLimbah $jenis) use ($masukTotal, $keluarTotal, $masukPeriode, $keluarPeriode): array {
            $dihasilkan = round((float) ($masukPeriode[$jenis->id] ?? 0), 2);
            $terjual = round((float) ($keluarPeriode[$jenis->id]->total ?? 0), 2);
            $pendapatan = (float) ($keluarPeriode[$jenis->id]->pendapatan ?? 0);
            $stokSaatIni = max(0, round((float) ($masukTotal[$jenis->id] ?? 0) - (float) ($keluarTotal[$jenis->id] ?? 0), 2));
            $rataHarga = $terjual > 0 ? round($pendapatan / $terjual) : (float) ($jenis->harga_default ?? 0);

            return [
                'id' => $jenis->id,
                'nama' => $jenis->nama,
                'satuan' => $jenis->satuan,
                'dihasilkan' => $dihasilkan,
                'terjual' => $terjual,
                'jumlah' => $stokSaatIni,
                'rata_harga' => $rataHarga,
                'pendapatan' => $pendapatan,
            ];
        })->values();
    }

    /**
     * Tren harian limbah dihasilkan dan terjual selama N hari terakhir.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public static function harian(int $hari = 5): Collection
    {
        $awal = Carbon::today()->subDays(max(1, $hari) - 1);

        $masukHarian = LimbahHarian::whereDate('tanggal', '>=', $awal)
            ->get()
            ->groupBy(fn (LimbahHarian $r): string => $r->tanggal->toDateString())
            ->map(fn (Collection $rows): float => round((float) $rows->sum('jumlah'), 2));

        $keluarHarian = Penjualan::whereDate('tanggal', '>=', $awal)
            ->get()
            ->groupBy(fn (Penjualan $r): string => $r->tanggal->toDateString())
            ->map(fn (Collection $rows): float => round((float) $rows->sum('jumlah'), 2));

        return collect(range(0, max(1, $hari) - 1))->map(function (int $i) use ($awal, $masukHarian, $keluarHarian): array {
            $tgl = $awal->copy()->addDays($i);
            $key = $tgl->toDateString();

            return [
                'label' => $tgl->locale('id')->translatedFormat('d M'),
                'dihasilkan' => (float) ($masukHarian[$key] ?? 0),
                'terjual' => (float) ($keluarHarian[$key] ?? 0),
            ];
        });
    }
}
