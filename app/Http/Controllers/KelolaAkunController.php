<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaAkunController extends Controller
{
    public function index()
    {
        return view('admin.kelola-akun', [
            'akun' => User::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'peran' => ['required', 'in:operator,manajer,admin'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'required' => 'Semua isian wajib diisi.',
            'email.email' => 'Format email tidak benar.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Ulangi password tidak sama.',
        ]);

        // forceFill: kolom peran dan status tetap tersimpan walau tidak ada di $fillable
        (new User)->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'peran' => $data['peran'],
            'password' => Hash::make($data['password']),
            'status' => 'aktif',
        ])->save();

        LogAktivitas::catat("Menambahkan akun: {$data['email']} (".ucfirst($data['peran']).')');

        return back()->with('sukses', 'Akun berhasil ditambahkan.');
    }

    public function ubahStatus(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('gagal', 'Kamu tidak bisa menonaktifkan akunmu sendiri.');
        }

        $baru = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->forceFill(['status' => $baru])->save();

        LogAktivitas::catat(($baru === 'aktif' ? 'Mengaktifkan' : 'Menonaktifkan')." akun: {$user->email}");

        return back()->with('sukses', "Status akun {$user->name} sekarang {$baru}.");
    }
}
