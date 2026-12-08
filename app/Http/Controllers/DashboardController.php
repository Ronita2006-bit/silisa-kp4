<?php

namespace App\Http\Controllers;

use App\Support\StokSimulasi;

class DashboardController extends Controller
{
    public function index()
    {
        // Admin punya dashboard sendiri
        if (auth()->user()->peran === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // DATA SIMULASI, sama dengan halaman Laporan.
        // Nanti cukup ganti isi StokSimulasi dengan query database.
        $stok   = StokSimulasi::semua();
        $harian = StokSimulasi::harian();

        $ringkasan = [
            'dihasilkan' => $stok->sum('dihasilkan'),
            'terjual'    => $stok->sum('terjual'),
            'sisa'       => $stok->sum('jumlah'),
            'pendapatan' => $stok->sum('pendapatan'),
        ];

        // Peringatan muncul kalau stok >= 80% kapasitas
        $peringatan = $stok->filter(fn ($s) => $s['persen'] >= 80)->values();

        $grafik = [
            'label'      => $harian->pluck('label')->values(),
            'dihasilkan' => $harian->pluck('dihasilkan')->values(),
            'terjual'    => $harian->pluck('terjual')->values(),
        ];

        return view('dashboard', compact('stok', 'ringkasan', 'peringatan', 'grafik'));
    }
}