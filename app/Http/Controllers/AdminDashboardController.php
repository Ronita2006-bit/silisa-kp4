<?php

namespace App\Http\Controllers;

use App\Models\JenisLimbah;
use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAkun    = User::count();
        $akunAktif    = User::where('status', 'aktif')->count();
        $akunNonaktif = $totalAkun - $akunAktif;

        $jenisAktif = JenisLimbah::where('aktif', true)->orderBy('nama')->get();

        return view('admin.dashboard', [
            'totalAkun'     => $totalAkun,
            'akunAktif'     => $akunAktif,
            'akunNonaktif'  => $akunNonaktif,
            'jenisAktif'    => $jenisAktif,
            'jenisLimbah'   => JenisLimbah::orderByDesc('aktif')->orderBy('nama')->take(8)->get(),
            'totalPembeli'  => Pembeli::count(),
            'aktivitasHari' => LogAktivitas::whereDate('created_at', today())->count(),
            'logTerbaru'    => LogAktivitas::with('user')->latest()->take(5)->get(),
        ]);
    }

    public function log()
    {
        return view('admin.log-aktivitas', [
            'log' => LogAktivitas::with('user')->latest()->paginate(20),
        ]);
    }

    public function pembeli()
    {
        return view('admin.pembeli', [
            'pembeli' => Pembeli::orderBy('nama')->paginate(20),
        ]);
    }
}
