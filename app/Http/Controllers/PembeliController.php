<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembeliController extends Controller
{
    public function index(): View
    {
        // Daftar pembeli dan riwayat penjualan dari database
        $pembeli = Pembeli::orderBy('nama')->get()->map(fn (Pembeli $p) => [
            'id' => $p->id,
            'nama' => $p->nama,
            'kontak' => $p->kontak ?: '-',
        ])->all();

        $penjualan = Penjualan::with(['pembeli', 'jenisLimbah'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Penjualan $x) => [
                'id' => $x->id,
                'pembeli_id' => $x->pembeli_id,
                'pembeli' => $x->pembeli->nama ?? '-',
                'jenis' => $x->jenisLimbah->nama ?? '-',
                'ton' => (float) $x->jumlah,
                'harga' => (int) $x->harga_per_ton,
                'tgl' => $x->tanggal?->toDateString(),
            ])->all();

        return view('operator.pembeli', compact('pembeli', 'penjualan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kontak' => ['nullable', 'string', 'max:30'],
        ]);

        Pembeli::create($data);

        LogAktivitas::catat("Menambahkan pembeli: {$data['nama']}");

        return redirect('/pembeli')->with('sukses', 'Pembeli '.$data['nama'].' berhasil ditambahkan.');
    }
}
