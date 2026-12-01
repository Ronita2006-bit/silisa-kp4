@extends('layouts.silisa')

@section('title', 'Kelola Akun · SiLiSa')
@section('trail', 'Kelola akun')

@section('content')
<style>
    .ka-card { border:1px solid rgba(150,110,70,.25); border-radius:20px; padding:24px; margin-top:20px; }
    .ka-card h2 { margin:0 0 16px; }
    .ka-form { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:14px; }
    .ka-form label { display:block; font-weight:600; }
    .ka-form input, .ka-form select { width:100%; box-sizing:border-box; margin-top:6px; padding:10px 12px; border:1px solid #c9ad8f; border-radius:10px; font:inherit; background:#fff; color:#2a1b15; }
    .ka-btn { padding:10px 18px; border:0; border-radius:999px; background:#3d2413; color:#fff; font:inherit; font-weight:600; cursor:pointer; }
    .ka-wrap { overflow-x:auto; }
    .ka-table { width:100%; border-collapse:collapse; }
    .ka-table th, .ka-table td { text-align:left; padding:12px 8px; border-bottom:1px solid rgba(150,110,70,.25); }
    .ka-msg { margin-top:16px; padding:12px 16px; border-radius:12px; color:#2a1b15; }
    .ka-ok { background:#dcefd8; }
    .ka-err { background:#f8d7d2; }
</style>

@if (session('sukses'))
    <div class="ka-msg ka-ok" role="status">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="ka-msg ka-err" role="alert">{{ session('gagal') }}</div>
@endif
@if ($errors->any())
    <div class="ka-msg ka-err" role="alert">
        @foreach ($errors->all() as $pesan)
            <div>{{ $pesan }}</div>
        @endforeach
    </div>
@endif

<section class="ka-card">
    <h2>Tambah akun</h2>
    <form method="POST" action="{{ route('admin.kelola-akun.store') }}">
        @csrf
        <div class="ka-form">
            <label>Nama
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="off" required>
            </label>
            <label>Peran
                <select name="peran" required>
                    @foreach (['operator', 'manajer', 'admin'] as $p)
                        <option value="{{ $p }}" @selected(old('peran') === $p)>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </label>
            <label>Password (minimal 8 karakter)
                <input type="password" name="password" autocomplete="new-password" required>
            </label>
            <label>Ulangi password
                <input type="password" name="password_confirmation" autocomplete="new-password" required>
            </label>
        </div>
        <p><button class="ka-btn" type="submit">Tambah akun</button></p>
    </form>
</section>

<section class="ka-card">
    <h2>Daftar akun</h2>
    <div class="ka-wrap">
        <table class="ka-table">
            <thead>
                <tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach ($akun as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ ucfirst($u->peran) }}</td>
                        <td>{{ ucfirst($u->status) }}</td>
                        <td>
                            @if ($u->id === auth()->id())
                                Akun kamu
                            @else
                                <form method="POST" action="{{ route('admin.kelola-akun.status', $u) }}"
                                      onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="ka-btn" type="submit">{{ $u->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
