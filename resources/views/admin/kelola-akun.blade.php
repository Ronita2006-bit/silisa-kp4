@extends('layouts.silisa')

@section('title', 'Kelola Akun · SiLiSa')
@section('trail', 'Kelola Akun')

@section('content')
<style>
    .ka-alert-bad { background:var(--bad); color:var(--badt); }
    .ka-act { display:inline-block; padding:4px 12px; border:1px solid var(--line); border-radius:8px; font-size:13px; font-weight:600; color:var(--ink); background:transparent; font-family:inherit; cursor:pointer; }
    .ka-act:hover { background:var(--soft); }
    .ka-act.off { border-color:rgba(192,65,44,.3); color:var(--badt); }
    .ka-act.off:hover { background:var(--bad); }
    .ka-act.on { border-color:rgba(47,90,28,.3); color:var(--okt); }
    .ka-act.on:hover { background:var(--ok); }
    .ka-modal-fields { display:grid; gap:16px; margin-bottom:22px; }
    .ka-modal-fields select { margin-bottom:0; }
    .ka-modal-fields .op-error { margin:6px 0 0; }
</style>

<div class="hd hd-aksi">
    <div class="teks">
        <span class="eb">Manajemen Pengguna</span>
        <h1>Kelola Akun</h1>
        <p>Tambah akun pengguna, atur peran, dan kelola status aktif akun di sistem.</p>
    </div>
    <button type="button" class="op-btn" data-modal-buka="modalAkun" aria-haspopup="dialog">
        <svg class="i" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg> Tambah akun
    </button>
</div>

@if (session('sukses'))
    <div class="op-alert ok" role="status">{{ session('sukses') }}</div>
@endif
@if (session('gagal'))
    <div class="op-alert ka-alert-bad" role="alert">{{ session('gagal') }}</div>
@endif

<div class="grid">
    <div class="op-card st" style="--d:0">
        <div class="l">Total Pengguna<span class="ic a"><svg class="i"><use href="#usr"/></svg></span></div>
        <div class="v"><span class="num">{{ $akun->count() }}</span><em>akun</em></div>
        <small>Terdaftar di sistem</small>
    </div>
    <div class="op-card st" style="--d:1">
        <div class="l">Akun Aktif<span class="ic g"><svg class="i"><use href="#hex"/></svg></span></div>
        <div class="v"><span class="num">{{ $akun->where('status', 'aktif')->count() }}</span><em>aktif</em></div>
        <small>Dapat masuk ke aplikasi</small>
    </div>
    <div class="op-card st" style="--d:2">
        <div class="l">Akun Nonaktif<span class="ic r"><svg class="i"><use href="#al"/></svg></span></div>
        <div class="v"><span class="num">{{ $akun->where('status', 'nonaktif')->count() }}</span><em>nonaktif</em></div>
        <small>Akses login dinonaktifkan</small>
    </div>

    <section class="op-card wd full" style="--d:3">
        <div class="hh">
            <h2>Daftar Akun</h2>
            <p class="sub" style="margin:0">Semua akun pengguna beserta peran dan status aksesnya.</p>
        </div>
        <div class="tw" tabindex="0" role="region" aria-label="Daftar akun pengguna">
            <table>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Peran</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akun as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->name }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ ucfirst($u->peran) }}</td>
                            <td><span class="pill {{ $u->status === 'aktif' ? 'ok' : 'bad' }}">{{ ucfirst($u->status) }}</span></td>
                            <td>
                                @if ($u->id === auth()->id())
                                    <span style="color:var(--mut);font-size:13px;font-weight:600">Akun kamu</span>
                                @else
                                    <form method="POST" action="{{ route('admin.kelola-akun.status', $u) }}" style="display:inline"
                                          onsubmit="return confirm('Yakin ingin mengubah status akun {{ $u->name }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button class="ka-act {{ $u->status === 'aktif' ? 'off' : 'on' }}" type="submit">
                                            {{ $u->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada akun pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<dialog id="modalAkun" class="op-card op-modal" aria-labelledby="judulAkun" @if ($errors->any()) data-buka @endif>
    <div class="op-modal-body">
        <button type="button" class="op-modal-x" data-modal-tutup aria-label="Tutup">
            <svg class="i" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <h2 id="judulAkun">Tambah akun</h2>
        <p class="sub">Isi data akun baru, lalu simpan.</p>

        <form method="POST" action="{{ route('admin.kelola-akun.store') }}">
            @csrf
            <div class="ka-modal-fields">
                <div>
                    <label for="ka-name">Nama</label>
                    <input type="text" id="ka-name" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required>
                    @error('name')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="ka-email">Email</label>
                    <input type="email" id="ka-email" name="email" value="{{ old('email') }}" placeholder="nama@silisa.test" autocomplete="off" required>
                    @error('email')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="ka-peran">Peran</label>
                    <select id="ka-peran" name="peran" required>
                        @foreach (['operator', 'manajer', 'admin'] as $p)
                            <option value="{{ $p }}" @selected(old('peran') === $p)>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                    @error('peran')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="ka-password">Password (minimal 8 karakter)</label>
                    <input type="password" id="ka-password" name="password" autocomplete="new-password" required>
                    @error('password')<p class="op-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="ka-password-confirm">Ulangi password</label>
                    <input type="password" id="ka-password-confirm" name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>
            <button class="op-btn" type="submit">
                Simpan akun <svg class="i"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>
    </div>
</dialog>
@endsection
