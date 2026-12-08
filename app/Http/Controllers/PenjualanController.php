<?php

namespace App\Http\Controllers;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index()
    {
        $jenisList = JenisLimbah::orderBy('nama')->get();
        $pembeliList = Pembeli::orderBy('nama')->get();
        $riwayat = Penjualan::with(['jenisLimbah', 'pembeli'])
            ->orderByDesc('tanggal')->orderByDesc('id')->take(10)->get();

        // Stok tersedia per jenis = total dihasilkan - total terjual
        $stokPerJenis = $jenisList->mapWithKeys(fn ($j) => [
            $j->id => $this->stokTersedia($j->id),
        ]);

        return view('operator.penjualan-keluar', compact('jenisList', 'pembeliList', 'riwayat', 'stokPerJenis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_limbah_id' => ['required', 'exists:jenis_limbah,id'],
            'pembeli_id' => ['required', 'exists:pembeli,id'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'harga_per_ton' => ['required', 'integer', 'min:0'],
        ]);

        $stok = $this->stokTersedia($data['jenis_limbah_id']);

        if ($data['jumlah'] > $stok) {
            return back()
                ->withErrors(['jumlah' => 'Stok tidak cukup. Tersedia '.$stok.' ton.'])
                ->withInput();
        }

        Penjualan::create($data);

        $namaJenis = JenisLimbah::find($data['jenis_limbah_id'])?->nama ?? 'Limbah';
        $namaPembeli = Pembeli::find($data['pembeli_id'])?->nama ?? 'Pembeli';
        LogAktivitas::catat("Mencatat penjualan {$namaJenis} ({$data['jumlah']} ton) ke {$namaPembeli}");

        return redirect()->route('penjualan-keluar')->with('sukses', 'Penjualan berhasil disimpan.');
    }

    private function stokTersedia(int $jenisId): float
    {
        $masuk = LimbahHarian::where('jenis_limbah_id', $jenisId)->sum('jumlah');
        $keluar = Penjualan::where('jenis_limbah_id', $jenisId)->sum('jumlah');

        return round($masuk - $keluar, 2);
    }
}
