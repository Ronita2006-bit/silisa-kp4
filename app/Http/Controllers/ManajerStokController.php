<?php

namespace App\Http\Controllers;

use App\Support\StokLimbah;
use Illuminate\View\View;

class ManajerStokController extends Controller
{
    public function index(): View
    {
        $stok = StokLimbah::stokSekarang();

        return view('manajer.stok', [
            'stok' => $stok,
            'totalStok' => round((float) $stok->sum('jumlah'), 2),
            'totalTerjual' => round((float) $stok->sum('terjual'), 2),
            'totalRuang' => round((float) $stok->sum('ruang'), 2),
            'totalNilaiStok' => (float) $stok->sum('nilai_stok'),
            'perhatian' => $stok->filter(fn (array $s): bool => $s['persen'] >= 75)->values(),
        ]);
    }
}
