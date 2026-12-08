<?php

namespace App\Http\Controllers;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\Penjualan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        // Admin punya dashboard sendiri
        if (auth()->user()->peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }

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

        $stok = $jenisList->map(function (JenisLimbah $jenis) use ($masukPerJenis, $keluarPerJenis): array {
            $dihasilkan = round((float) ($masukPerJenis[$jenis->id] ?? 0), 2);
            $terjual = round((float) ($keluarPerJenis[$jenis->id]->total ?? 0), 2);
            $jumlah = max(0, round($dihasilkan - $terjual, 2));
            $kapasitas = (float) $jenis->kapasitas;
            $persen = $kapasitas > 0 ? (int) round(min(100, ($jumlah / $kapasitas) * 100)) : 0;
            $pendapatan = (float) ($keluarPerJenis[$jenis->id]->pendapatan ?? 0);

            $status = $persen >= 100 ? 'Penuh' : ($persen >= 80 ? 'Hampir penuh' : 'Aman');

            return [
                'nama' => $jenis->nama,
                'satuan' => $jenis->satuan,
                'dihasilkan' => $dihasilkan,
                'terjual' => $terjual,
                'jumlah' => $jumlah,
                'kapasitas' => $kapasitas,
                'persen' => $persen,
                'pendapatan' => $pendapatan,
                'status' => $status,
            ];
        });

        $ringkasan = [
            'dihasilkan' => round((float) LimbahHarian::sum('jumlah'), 2),
            'terjual' => round((float) Penjualan::sum('jumlah'), 2),
            'sisa' => round((float) $stok->sum('jumlah'), 2),
            'pendapatan' => (float) Penjualan::selectRaw('COALESCE(SUM(jumlah * harga_per_ton), 0) as total')->value('total'),
        ];

        // Peringatan muncul kalau stok >= 80% kapasitas
        $peringatan = $stok->filter(fn (array $s): bool => $s['persen'] >= 80)->values();

        // Tren 5 hari terakhir
        $awal = Carbon::today()->subDays(4);
        $masukHarian = LimbahHarian::whereDate('tanggal', '>=', $awal)
            ->get()
            ->groupBy(fn (LimbahHarian $r): string => $r->tanggal->toDateString())
            ->map(fn ($rows): float => round((float) $rows->sum('jumlah'), 2));

        $keluarHarian = Penjualan::whereDate('tanggal', '>=', $awal)
            ->get()
            ->groupBy(fn (Penjualan $r): string => $r->tanggal->toDateString())
            ->map(fn ($rows): float => round((float) $rows->sum('jumlah'), 2));

        $harian = collect(range(0, 4))->map(function (int $i) use ($awal, $masukHarian, $keluarHarian): array {
            $tgl = $awal->copy()->addDays($i);
            $key = $tgl->toDateString();

            return [
                'label' => $tgl->locale('id')->translatedFormat('d M'),
                'dihasilkan' => (float) ($masukHarian[$key] ?? 0),
                'terjual' => (float) ($keluarHarian[$key] ?? 0),
            ];
        });

        $grafik = [
            'label' => $harian->pluck('label')->values(),
            'dihasilkan' => $harian->pluck('dihasilkan')->values(),
            'terjual' => $harian->pluck('terjual')->values(),
        ];

        $penjualanTerbaru = Penjualan::with(['jenisLimbah', 'pembeli'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', compact('stok', 'ringkasan', 'peringatan', 'grafik', 'penjualanTerbaru'));
    }
}
