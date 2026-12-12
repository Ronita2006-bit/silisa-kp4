<?php

namespace App\Http\Controllers;

use App\Support\StokLimbah;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class ManajerDetailController extends Controller
{
    public function index(): View
    {
        $stok = StokLimbah::stokSekarang();
        $harian = StokLimbah::harian(5);

        $dihasilkan = round((float) $stok->sum('dihasilkan'), 2);
        $terjual = round((float) $stok->sum('terjual'), 2);

        $ringkasan = [
            'dihasilkan' => $dihasilkan,
            'terjual' => $terjual,
            'sisa' => round((float) $stok->sum('jumlah'), 2),
            'pendapatan' => (float) $stok->sum('pendapatan'),
            'persen_terjual' => $dihasilkan > 0 ? round($terjual / $dihasilkan * 100) : 0,
        ];

        $perhatian = $stok->filter(fn (array $s): bool => $s['persen'] >= 75)->values();
        $harianMaks = max(1, (float) $harian->max('dihasilkan'), (float) $harian->max('terjual'));

        $akhir = Carbon::today()->locale('id');
        $awal = $akhir->copy()->subDays(4);
        $periode = $awal->translatedFormat('d M').' sampai '.$akhir->translatedFormat('d M Y');

        return view('manajer.detail', compact('stok', 'harian', 'ringkasan', 'perhatian', 'harianMaks', 'periode'));
    }
}
