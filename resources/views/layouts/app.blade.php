@php
    $user  = auth()->user();
    $peran = $user->peran ?? null;
    $nama  = $user->name ?? 'Tamu';

    // Route yang namanya belum pasti: pakai fallback agar tidak error
    $urlPembeliAdmin = \Illuminate\Support\Facades\Route::has('admin.pembeli') ? route('admin.pembeli') : url('/admin/pembeli');
    $urlLog          = \Illuminate\Support\Facades\Route::has('log.index') ? route('log.index') : url('/admin/log');
    $urlDashboard    = $peran === 'admin' ? url('/admin/dashboard') : url('/');
@endphp
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'SiLiSa')</title>
    <meta name="theme-color" content="#24160d">

    <link rel="icon" type="image/png" href="{{ asset('template/img/Logo.png') }}">

    <script>
        document.documentElement.classList.add('js');

        try {
            if (localStorage.getItem('aftercare-theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>

    <link rel="stylesheet" href="{{ asset('template/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/silisa.css') }}">
</head>

<body data-app="aftercare" data-name="SiLiSa" data-page="@yield('page', 'orders')">

    <a class="skip-link" href="#main">Lewati ke konten utama</a>

    <div class="shell silisa-layout">

        {{-- ================= SIDEBAR ================= --}}
        <aside class="silisa-sidebar" id="silisa-sidebar">

            <a class="sb-brand" href="{{ $urlDashboard }}">
                <img src="{{ asset('template/img/Logo.png') }}" alt="Logo SiLiSa">
                <div>
                    <strong>SiLiSa</strong>
                    <span>Sistem Informasi Limbah Sawit</span>
                </div>
            </a>

            <p class="sb-label">MENU</p>

            <nav class="sb-nav" aria-label="Navigasi utama">

                {{-- DASHBOARD (selalu paling atas untuk semua peran) --}}
                <a href="{{ $urlDashboard }}"
                    @if(request()->is('/') || request()->is('dashboard*') || request()->is('admin/dashboard*') || request()->is('manajer/dashboard*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10.5L12 3l9 7.5V21H3z"/>
                        <path d="M9 21v-7h6v7"/>
                    </svg>
                    <span>{{ $peran === 'admin' ? 'Dashboard Admin' : 'Dashboard' }}</span>
                </a>

                {{-- ===== MENU OPERATOR ===== --}}
                @if ($peran === 'operator')

                    <a href="{{ route('catat-limbah') }}"
                        @if(request()->is('catat-limbah*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Catat Limbah</span>
                    </a>

                    <a href="{{ route('penjualan-keluar') }}"
                        @if(request()->is('penjualan-keluar*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M7 17L17 7M8 7h9v9"/>
                        </svg>
                        <span>Penjualan Keluar</span>
                    </a>

                    <a href="{{ route('stok') }}"
                        @if(request()->is('stok*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 7l9-4 9 4-9 4-9-4zM3 7v10l9 4 9-4V7"/>
                        </svg>
                        <span>Stok</span>
                    </a>

                    <a href="{{ route('pembeli') }}"
                        @if(request()->is('pembeli*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3.5"/>
                            <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/>
                        </svg>
                        <span>Pembeli</span>
                    </a>

                @endif

                {{-- ===== MENU MANAJER ===== --}}
                @if ($peran === 'manajer')

                    <a href="{{ route('manajer.stok') }}"
                        @if(request()->is('manajer/stok*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 7l9-4 9 4-9 4-9-4zM3 7v10l9 4 9-4V7"/>
                        </svg>
                        <span>Stok</span>
                    </a>

                    <a href="{{ route('laporan') }}"
                        @if(request()->is('laporan*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h7"/>
                        </svg>
                        <span>Laporan</span>
                    </a>

                @endif

                {{-- ===== MENU ADMIN ===== --}}
                @if ($peran === 'admin')

                    <a href="{{ route('pengguna.index') }}"
                        @if(request()->is('pengguna*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>
                        </svg>
                        <span>Kelola akun</span>
                    </a>

                    {{-- Dropdown Data Master (terbuka otomatis di halaman terkait) --}}
                    @php $masterAktif = request()->is('jenis-limbah*') || request()->is('admin/pembeli*'); @endphp
                    <details class="sb-group" @if($masterAktif) open @endif>
                        <summary>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <ellipse cx="12" cy="5" rx="8" ry="3"/>
                                <path d="M4 5v6c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 11v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>
                            </svg>
                            <span>Data Master</span>
                            <svg class="sb-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M6 15l6-6 6 6"/>
                            </svg>
                        </summary>
                        <div class="sb-sub">
                            <a href="{{ route('jenis-limbah.index') }}"
                                @if(request()->is('jenis-limbah*')) aria-current="page" @endif>
                                Jenis Limbah &amp; Harga
                            </a>
                            <a href="{{ $urlPembeliAdmin }}"
                                @if(request()->is('admin/pembeli*')) aria-current="page" @endif>
                                Data Pembeli
                            </a>
                        </div>
                    </details>

                    <a href="{{ $urlLog }}"
                        @if(request()->is('admin/log*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5M12 7v5l3 2"/>
                        </svg>
                        <span>Log Aktivitas</span>
                    </a>

                @endif

            </nav>

            {{-- PROFIL + KELUAR (di bawah sidebar) --}}
            <div class="sb-user">
                <strong>{{ $nama }}</strong>
                <span>{{ ucfirst($peran ?? '') }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="silisa-logout">Keluar</button>
                </form>
            </div>

        </aside>

        {{-- ================= AREA KONTEN ================= --}}
        <div class="content">

            <header class="topbar">
                <button class="sb-toggle" type="button" aria-label="Buka menu"
                    onclick="document.getElementById('silisa-sidebar').classList.toggle('open')">☰</button>

                <span class="trail">
                    SiLiSa
                    <span aria-hidden="true">/</span>
                    <strong>@yield('trail', 'Dashboard')</strong>
                </span>

                <button id="theme" type="button" aria-pressed="false" title="Ganti tema">
                    ◐
                </button>
            </header>

            <main class="main" id="main">
                @yield('content')
            </main>

            <footer class="footer">
                <p>
                    SiLiSa &copy; {{ date('Y') }}
                    · Template by
                    <a href="https://uicookies.com/">uiCookies</a>
                </p>
            </footer>

        </div>

    </div>

    {{-- DIALOG DAN STATUS --}}
    <dialog id="dialog" aria-labelledby="dialog-title"></dialog>

    <div id="status" class="status" role="status"
        aria-live="polite"></div>

    {{-- JAVASCRIPT --}}
    <script src="{{ asset('template/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/js/main.js') }}"></script>

</body>
</html>