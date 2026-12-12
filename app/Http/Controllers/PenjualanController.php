<?php

namespace App\Http\Controllers;

use App\Models\JenisLimbah;
use App\Models\LimbahHarian;
use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\Penjualan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    public function index(): View
    {
        $jenisList = JenisLimbah::orderBy('nama')->get();
        $pembeliList = Pembeli::orderBy('nama')->get();
        $riwayat = Penjualan::with(['jenisLimbah', 'pembeli'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(15)
            ->get();

        // Stok tersedia per jenis = total dihasilkan - total terjual
        $stokPerJenis = $jenisList->mapWithKeys(fn (JenisLimbah $j) => [
            $j->id => $this->stokTersedia($j->id),
        ]);

        return view('operator.penjualan-keluar', compact('jenisList', 'pembeliList', 'riwayat', 'stokPerJenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_limbah_id' => ['required', 'exists:jenis_limbah,id'],
            'pembeli_id' => ['required', 'exists:pembeli,id'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'harga_per_ton' => ['required', 'integer', 'min:0'],
        ]);

        $stok = $this->stokTersedia((int) $data['jenis_limbah_id']);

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

    public function update(Request $request, Penjualan $penjualan): RedirectResponse
    {
        $data = $request->validateWithBag('editPenjualan', [
            'tanggal' => ['required', 'date'],
            'jenis_limbah_id' => ['required', 'exists:jenis_limbah,id'],
            'pembeli_id' => ['required', 'exists:pembeli,id'],
            'jumlah' => ['required', 'numeric', 'min:0.01'],
            'harga_per_ton' => ['required', 'integer', 'min:0'],
        ]);

        $jenisBaru = (int) $data['jenis_limbah_id'];
        $stokTersedia = $this->stokTersedia($jenisBaru);

        if ($jenisBaru === (int) $penjualan->jenis_limbah_id) {
            $stokTersedia = round($stokTersedia + (float) $penjualan->jumlah, 2);
        }

        if ($data['jumlah'] > $stokTersedia) {
            return redirect()->route('penjualan-keluar')
                ->with('gagal', "Stok tidak cukup untuk memperbarui transaksi. Tersedia {$stokTersedia} ton.");
        }

        $penjualan->update($data);

        $namaJenis = JenisLimbah::find($jenisBaru)?->nama ?? 'Limbah';
        $namaPembeli = Pembeli::find($data['pembeli_id'])?->nama ?? 'Pembeli';
        LogAktivitas::catat("Memperbarui penjualan {$namaJenis} ({$data['jumlah']} ton) ke {$namaPembeli}");

        return redirect()->route('penjualan-keluar')->with('sukses', 'Transaksi penjualan berhasil diperbarui.');
    }

    public function destroy(Penjualan $penjualan): RedirectResponse
    {
        $namaJenis = $penjualan->jenisLimbah->nama ?? 'Limbah';
        $namaPembeli = $penjualan->pembeli->nama ?? 'Pembeli';
        $jumlah = (float) $penjualan->jumlah;

        $penjualan->delete();

        LogAktivitas::catat("Menghapus penjualan {$namaJenis} ({$jumlah} ton) ke {$namaPembeli}");

        return redirect()->route('penjualan-keluar')->with('sukses', 'Transaksi penjualan berhasil dihapus.');
    }

    private function stokTersedia(int $jenisId): float
    {
        $masuk = (float) LimbahHarian::where('jenis_limbah_id', $jenisId)->sum('jumlah');
        $keluar = (float) Penjualan::where('jenis_limbah_id', $jenisId)->sum('jumlah');

        return round($masuk - $keluar, 2);
    }
}
