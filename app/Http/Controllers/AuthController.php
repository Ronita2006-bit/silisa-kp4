<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'peran' => ['required', 'in:operator,manajer,admin'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $berhasil = Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
            'peran' => $data['peran'],
            'status' => 'aktif',
        ], $request->boolean('remember'));

        if (! $berhasil) {
            return back()
                ->withErrors(['email' => 'Email, password, atau peran tidak cocok, atau akun nonaktif.'])
                ->onlyInput('email', 'peran');
        }

        $request->session()->regenerate();
        LogAktivitas::catat('Login ke sistem');

        // Admin selalu diarahkan ke halaman Kelola akun
        if (Auth::user()->peran === 'admin') {
            return redirect()->route('admin.kelola-akun.index');
        }

        $tujuan = Auth::user()->peran === 'operator'
            ? route('catat-limbah')
            : '/';

        return redirect()->intended($tujuan);
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            LogAktivitas::catat('Logout dari sistem');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
