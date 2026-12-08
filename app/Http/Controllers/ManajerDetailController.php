<?php

namespace App\Http\Controllers;

use App\Support\StokSimulasi;
use Illuminate\Support\Carbon;

class ManajerDetailController extends Controller
{
    public function index()
    {
        // DATA SIMULASI, sama dengan dashboard dan Laporan.
        $stok   = StokSimulasi::semua();
        $harian = StokSimulasi::harian();

        $ringkasan = [
            'dihasilkan' => $stok->sum('dihasilkan'),
            'terjual'    => $stok->sum('terjual'),
            'sisa'       => $stok->sum('jumlah'),
            'pendapatan' => $stok->sum('pendapatan'),
            'persen_terjual' => $stok->sum('dihasilkan') > 0
                ? round($stok->sum('terjual') / $stok->sum('dihasilkan') * 100)
                : 0,
        ];

        $perhatian  = $stok->filter(fn ($s) => $s['persen'] >= 80)->values();
        $harianMaks = max(1, $harian->max('dihasilkan'));

        $akhir   = Carbon::today()->locale('id');
        $awal    = $akhir->copy()->subDays(4);
        $periode = $awal->translatedFormat('d M') . ' sampai ' . $akhir->translatedFormat('d M Y');

        return view('manajer.detail', compact('stok', 'harian', 'ringkasan', 'perhatian', 'harianMaks', 'periode'));
    }
}