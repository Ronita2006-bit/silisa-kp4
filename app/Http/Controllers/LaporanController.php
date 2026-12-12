<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Penjualan;
use App\Support\StokLimbah;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        [$dari, $sampai] = $this->rentangTanggal($request);

        $laporan = StokLimbah::rekapPeriode($dari, $sampai);

        $total = [
            'dihasilkan' => round((float) $laporan->sum('dihasilkan'), 2),
            'terjual' => round((float) $laporan->sum('terjual'), 2),
            'jumlah' => round((float) $laporan->sum('jumlah'), 2),
            'pendapatan' => (float) $laporan->sum('pendapatan'),
        ];

        $transaksiQuery = Penjualan::with(['jenisLimbah', 'pembeli'])
            ->when($dari, fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai, fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        $semuaPenjualan = (clone $transaksiQuery)->get();
        $transaksi = $transaksiQuery->take(15)->get();

        $ringkasanPembeli = $semuaPenjualan
            ->groupBy('pembeli_id')
            ->map(function ($rows): array {
                $pertama = $rows->first();

                return [
                    'nama' => $pertama->pembeli->nama ?? '-',
                    'transaksi' => $rows->count(),
                    'ton' => round((float) $rows->sum('jumlah'), 2),
                    'pendapatan' => (float) $rows->sum(fn (Penjualan $p): float => (float) $p->jumlah * (int) $p->harga_per_ton),
                ];
            })
            ->sortByDesc('pendapatan')
            ->values();

        $periode = $this->labelPeriode($dari, $sampai);

        return view('manajer.laporan', compact(
            'laporan',
            'total',
            'periode',
            'dari',
            'sampai',
            'transaksi',
            'ringkasanPembeli'
        ));
    }

    /**
     * Ekspor sederhana: file CSV yang bisa dibuka di Excel.
     * Pemisah memakai titik koma (;) supaya rapi di Excel versi Indonesia.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->rentangTanggal($request);
        $laporan = StokLimbah::rekapPeriode($dari, $sampai);
        $periode = $this->labelPeriode($dari, $sampai);
        $namaFile = 'laporan-limbah-'.now()->format('Ymd').'.csv';

        LogAktivitas::catat("Mengekspor laporan limbah (CSV) · {$periode}");

        return response()->streamDownload(function () use ($laporan) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['Jenis', 'Dihasilkan (ton)', 'Terjual (ton)', 'Stok Saat Ini (ton)', 'Rata-rata Harga/Ton (Rp)', 'Pendapatan (Rp)'], ';');

            foreach ($laporan as $s) {
                fputcsv($out, [$s['nama'], $s['dihasilkan'], $s['terjual'], $s['jumlah'], $s['rata_harga'], $s['pendapatan']], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function rentangTanggal(Request $request): array
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ]);

        $dari = $validated['dari'] ?? null;
        $sampai = $validated['sampai'] ?? null;

        if ($dari && $sampai && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        return [$dari, $sampai];
    }

    private function labelPeriode(?string $dari, ?string $sampai): string
    {
        if ($dari && $sampai) {
            $a = Carbon::parse($dari)->locale('id');
            $b = Carbon::parse($sampai)->locale('id');

            return $a->translatedFormat('d M Y').' – '.$b->translatedFormat('d M Y');
        }

        if ($dari) {
            return 'Mulai '.Carbon::parse($dari)->locale('id')->translatedFormat('d M Y');
        }

        if ($sampai) {
            return 'Sampai '.Carbon::parse($sampai)->locale('id')->translatedFormat('d M Y');
        }

        return 'Semua Periode';
    }
}
