<?php

namespace App\Http\Controllers;

use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    public function index()
    {
        // Daftar pembeli dari database
        $pembeli = Pembeli::orderBy('nama')->get()->map(fn ($p) => [
            'nama'   => $p->nama,
            'kontak' => $p->kontak ?: '-',
        ])->all();

        return view('operator.pembeli', compact('pembeli'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'   => ['required', 'string', 'max:100'],
            'kontak' => ['nullable', 'string', 'max:30'],
        ]);

        Pembeli::create($data);

        return redirect('/pembeli')->with('sukses', 'Pembeli ' . $data['nama'] . ' berhasil ditambahkan.');
    }
}