<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::orderBy('name')->paginate(10);

        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'peran' => ['required', Rule::in(['admin', 'manajer', 'operator'])],
        ]);

        $data['status'] = 'aktif';
        User::create($data);

        LogAktivitas::catat("Menambahkan akun: {$data['email']} (".ucfirst($data['peran']).')');

        return redirect()->route('pengguna.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'peran' => ['required', Rule::in(['admin', 'manajer', 'operator'])],
        ]);

        // kata sandi hanya diganti kalau diisi
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);

        LogAktivitas::catat("Memperbarui akun: {$pengguna->email}");

        return redirect()->route('pengguna.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function toggleStatus(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $statusBaru = $pengguna->status === 'aktif' ? 'nonaktif' : 'aktif';

        $pengguna->update([
            'status' => $statusBaru,
        ]);

        LogAktivitas::catat(($statusBaru === 'aktif' ? 'Mengaktifkan' : 'Menonaktifkan')." akun: {$pengguna->email}");

        return back()->with('success', 'Status akun berhasil diubah.');
    }
}
