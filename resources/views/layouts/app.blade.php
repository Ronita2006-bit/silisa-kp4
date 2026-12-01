@php
    $user  = auth()->user();
    $peran = $user->peran ?? null;
    $nama  = $user->name ?? 'Tamu';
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

    <div class="shell">

        {{-- ================= NAVBAR ATAS ================= --}}
        <header class="silisa-navbar">

            {{-- LOGO --}}
            <a class="silisa-brand" href="{{ url('/') }}">
                <img src="{{ asset('template/img/Logo.png') }}" alt="Logo SiLiSa">

                <div class="silisa-brand-text">
                    <strong>SiLiSa</strong>
                    <span>Sistem Informasi Limbah Sawit</span>
                </div>
            </a>

            {{-- MENU NAVIGASI --}}
            <nav class="silisa-menu" aria-label="Navigasi utama">

                {{-- DASHBOARD (selalu paling atas untuk semua peran) --}}
                <a href="{{ url('/') }}"
                    @if(request()->is('/') || request()->is('dashboard*') || request()->is('manajer/dashboard*')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <path d="M3 10.5L12 3l9 7.5V21H3z"/>
                        <path d="M9 21v-7h6v7"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- MENU OPERATOR --}}
                @if ($peran === 'operator')

                    <a href="{{ route('catat-limbah') }}"
                        @if(request()->is('catat-limbah*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>Catat Limbah</span>
                    </a>

                    <a href="{{ route('penjualan-keluar') }}"
                        @if(request()->is('penjualan-keluar*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="M7 17L17 7M8 7h9v9"/>
                        </svg>
                        <span>Penjualan Keluar</span>
                    </a>

                    <a href="{{ route('stok') }}"
                        @if(request()->is('stok*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="M3 7l9-4 9 4-9 4-9-4zM3 7v10l9 4 9-4V7"/>
                        </svg>
                        <span>Stok</span>
                    </a>

                    <a href="{{ route('pembeli') }}"
                        @if(request()->is('pembeli*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3.5"/>
                            <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/>
                        </svg>
                        <span>Pembeli</span>
                    </a>

                @endif

                {{-- MENU MANAJER --}}
                @if ($peran === 'manajer')

                    <a href="{{ route('manajer.stok') }}"
                        @if(request()->is('manajer/stok*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="M3 7l9-4 9 4-9 4-9-4zM3 7v10l9 4 9-4V7"/>
                        </svg>
                        <span>Stok</span>
                    </a>

                    <a href="{{ route('laporan') }}"
                        @if(request()->is('laporan*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path d="M6 3h9l4 4v14H6zM14 3v5h5M9 13h7M9 17h7"/>
                        </svg>
                        <span>Laporan</span>
                    </a>

                @endif

                {{-- MENU ADMIN --}}
                @if ($peran === 'admin')

                    <a href="{{ route('jenis-limbah.index') }}"
                        @if(request()->is('jenis-limbah*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                        </svg>
                        <span>Jenis Limbah</span>
                    </a>

                    <a href="{{ route('pengguna.index') }}"
                        @if(request()->is('pengguna*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <circle cx="9" cy="8" r="3.5"/>
                            <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M17 11a3 3 0 1 0 0-6M18.5 14.3c2 .6 3.5 2.3 3.5 5.7"/>
                        </svg>
                        <span>Pengguna</span>
                    </a>

                @endif

            </nav>

            {{-- BAGIAN KANAN --}}
            <div class="silisa-navbar-right">

                <button id="theme" type="button" aria-pressed="false"
                    title="Ganti tema">
                    ◐
                </button>

                <div class="silisa-user">

                    <span class="avatar" aria-label="{{ $nama }}">
                        {{ strtoupper(substr($nama, 0, 2)) }}
                    </span>

                    <div class="silisa-user-info">
                        <strong>{{ $nama }}</strong>
                        <small>{{ ucfirst($peran ?? '') }}</small>
                    </div>

                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="silisa-logout">
                        Keluar
                    </button>
                </form>

            </div>

        </header>

        {{-- ================= AREA KONTEN ================= --}}
        <div class="content">

            <header class="topbar">
                <span class="trail">
                    SiLiSa
                    <span aria-hidden="true">/</span>
                    @yield('trail', 'Dashboard')
                </span>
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
