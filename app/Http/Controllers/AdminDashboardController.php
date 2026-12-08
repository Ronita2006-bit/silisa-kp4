<?php

namespace App\Http\Controllers;

use App\Models\JenisLimbah;
use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalAkun = User::count();
        $akunAktif = User::where('status', 'aktif')->count();
        $akunNonaktif = $totalAkun - $akunAktif;

        $jenisAktif = JenisLimbah::where('aktif', true)->orderBy('nama')->get();

        return view('admin.dashboard', [
            'totalAkun' => $totalAkun,
            'akunAktif' => $akunAktif,
            'akunNonaktif' => $akunNonaktif,
            'jenisAktif' => $jenisAktif,
            'jenisLimbah' => JenisLimbah::orderByDesc('aktif')->orderBy('nama')->take(8)->get(),
            'totalPembeli' => Pembeli::count(),
            'aktivitasHari' => LogAktivitas::whereDate('created_at', today())->count(),
            'logTerbaru' => LogAktivitas::with('user')->latest()->take(5)->get(),
        ]);
    }

    public function log(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $peran = (string) $request->query('peran', '');
        $tanggal = (string) $request->query('tanggal', '');

        $query = LogAktivitas::with('user')->latest();

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('aksi', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            });
        }

        if (in_array($peran, ['admin', 'manajer', 'operator'], true)) {
            $query->whereHas('user', fn ($u) => $u->where('peran', $peran));
        }

        if ($tanggal !== '') {
            $query->whereDate('created_at', $tanggal);
        }

        return view('admin.log-aktivitas', [
            'log' => $query->paginate(20)->withQueryString(),
            'q' => $q,
            'peran' => $peran,
            'tanggal' => $tanggal,
        ]);
    }

    public function pembeli()
    {
        return view('admin.pembeli', [
            'pembeli' => Pembeli::orderBy('nama')->paginate(20),
        ]);
    }
}
