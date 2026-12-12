<?php

namespace App\Http\Controllers;

use App\Models\LimbahHarian;
use App\Models\Penjualan;
use App\Support\StokLimbah;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        // Admin punya dashboard sendiri
        if (auth()->user()->peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $stok = StokLimbah::stokSekarang();
        $harian = StokLimbah::harian(5);

        $ringkasan = [
            'dihasilkan' => round((float) LimbahHarian::sum('jumlah'), 2),
            'terjual' => round((float) Penjualan::sum('jumlah'), 2),
            'sisa' => round((float) $stok->sum('jumlah'), 2),
            'pendapatan' => (float) Penjualan::selectRaw('COALESCE(SUM(jumlah * harga_per_ton), 0) as total')->value('total'),
        ];

        // Peringatan muncul kalau stok >= 80% kapasitas
        $peringatan = $stok->filter(fn (array $s): bool => $s['persen'] >= 80)->values();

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
