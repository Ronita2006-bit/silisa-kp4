{{-- Layout SiLiSa. Menu otomatis menyesuaikan peran: admin, manajer, operator. --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'SiLiSa')</title>
<link rel="icon" href="{{ asset('template/favicon.ico') }}">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<link rel="stylesheet" href="{{ asset('template/css/operator.css') }}">
<style>
  /* Submenu dropdown (Data Master) */
  nav a.grp .chev{margin-left:auto;width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:2;transition:transform .2s}
  nav a.grp[aria-expanded="false"] .chev{transform:rotate(180deg)}
  nav .sub{margin:.15rem 0 .4rem 1.7rem;padding-left:.8rem;border-left:1px solid rgba(255,255,255,.16)}
  nav .sub[hidden]{display:none}
  nav .sub a{font-size:.88em;opacity:.85;padding:.45rem .7rem}
  nav .sub a.on{opacity:1}
</style>
<script>try{var t=localStorage.getItem('silisa-theme');if(t)document.documentElement.dataset.theme=t}catch(e){}</script>
<script src="{{ asset('template/js/operator.js') }}" defer></script>
</head>
<body>
<svg width="0" height="0" style="position:absolute"><defs>
<symbol id="plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
<symbol id="up" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
<symbol id="box" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9"/></symbol>
<symbol id="usr" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></symbol>
<symbol id="bar" viewBox="0 0 24 24"><path d="M4 20h16M7 20v-7M12 20V6M17 20v-10"/></symbol>
<symbol id="doc" viewBox="0 0 24 24"><path d="M7 3h7l5 5v13H7zM14 3v5h5M10 13h6M10 17h6"/></symbol>
<symbol id="drp" viewBox="0 0 24 24"><path d="M12 3c3 4 6 7 6 11a6 6 0 0 1-12 0c0-2 1-3.500 2-5 .5 1.500 1.500 2.500 2.500 3C11 10 11 6 12 3z"/></symbol>
<symbol id="hex" viewBox="0 0 24 24"><path d="m12 3 7.500 4.300v8.400L12 20l-7.500-4.300V7.300z"/></symbol>
<symbol id="al" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7.500v5.500M12 16.500v.01"/></symbol>
<symbol id="lf" viewBox="0 0 24 24"><path fill="currentColor" stroke="none" d="M3 21C3 11 9 4 21 3c0 11-6 17-16 17zM4 20 14 10" /></symbol>
{{-- ikon baru untuk menu admin --}}
<symbol id="home" viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V21H3zM9 21v-7h6v7"/></symbol>
<symbol id="db" viewBox="0 0 24 24"><ellipse cx="12" cy="5.5" rx="8" ry="3"/><path d="M4 5.5v6c0 1.700 3.600 3 8 3s8-1.300 8-3v-6M4 11.500v6c0 1.700 3.600 3 8 3s8-1.300 8-3v-6"/></symbol>
<symbol id="hist" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.700L3 8M3 3v5h5M12 7.500V12l3 2"/></symbol>
</defs></svg>

@php
    $peran = auth()->user()->peran ?? null;

    /*
     | Format item menu: [label, ikon, [nama route...], [anak menu (opsional)]]
     | Anak menu: [label, [nama route...]]
     | Nama route dicoba berurutan; pakai yang pertama yang ada.
     | Sesuaikan nama route di bawah dengan routes/web.php kamu.
     */
    if ($peran === 'admin') {
        $nav = [
            ['Dashboard Admin', 'home', ['admin.dashboard', 'admin.dashboard.index']],
            ['Kelola akun', 'usr', ['admin.kelola-akun.index']],
            ['Data Master', 'db', [], [
                ['Jenis Limbah & Harga', ['admin.jenis-limbah.index', 'jenis-limbah.index']],
                ['Data Pembeli', ['admin.pembeli.index', 'admin.data-pembeli.index']],
            ]],
            ['Log Aktivitas', 'hist', ['admin.log-aktivitas.index', 'admin.log-aktivitas']],
        ];
    } elseif ($peran === 'manajer') {
        $nav = [
            ['Dashboard', 'bar', ['dashboard']],
            ['Stok', 'box', ['manajer.stok']],
            ['Laporan', 'doc', ['laporan']],
        ];
    } else {
        $nav = [
            ['Dashboard', 'bar', ['dashboard']],
            ['Catat limbah', 'plus', ['catat-limbah.index', 'catat-limbah']],
            ['Penjualan keluar', 'up', ['penjualan-keluar.index', 'penjualan-keluar']],
            ['Stok', 'box', ['stok.index', 'stok']],
            ['Pembeli', 'usr', ['pembeli.index', 'pembeli']],
        ];
    }

    $href = function ($names) {
        foreach ($names as $n) { if (Route::has($n)) return route($n); }
        return '#';
    };

    $isActive = function ($names) {
        foreach ($names as $n) {
            if (request()->routeIs(\Illuminate\Support\Str::beforeLast($n, '.index') . '*')) return true;
        }
        return false;
    };
@endphp
<aside>
  <div class="brand"><span class="logo" id="logo"></span><div><b>SiLiSa</b><small>Sistem Informasi Limbah Sawit</small></div></div>
  <div class="mh">MENU</div>
  <nav>
    @foreach ($nav as $item)
      @php
          [$label, $icon, $names] = $item;
          $children = $item[3] ?? null;
      @endphp

      @if ($children)
        @php
            $open = collect($children)->contains(fn ($c) => $isActive($c[1]));
            $gid  = 'sub-' . \Illuminate\Support\Str::slug($label);
        @endphp
        <a href="#" class="grp" role="button" data-toggle="{{ $gid }}" aria-expanded="{{ $open ? 'true' : 'false' }}">
          <svg class="i"><use href="#{{ $icon }}"/></svg>{{ $label }}
          <svg class="chev" viewBox="0 0 24 24"><path d="m6 15 6-6 6 6"/></svg>
        </a>
        <div class="sub" id="{{ $gid }}" @unless($open) hidden @endunless>
          @foreach ($children as [$clabel, $cnames])
            @php $caktif = $isActive($cnames); @endphp
            <a href="{{ $href($cnames) }}" @class(['on' => $caktif]) @if ($caktif) aria-current="page" @endif>{{ $clabel }}</a>
          @endforeach
        </div>
      @else
        @php $aktif = $isActive([$names[0]]); @endphp
        <a href="{{ $href($names) }}" @class(['on' => $aktif]) @if ($aktif) aria-current="page" @endif><svg class="i"><use href="#{{ $icon }}"/></svg>{{ $label }}</a>
      @endif
    @endforeach
  </nav>
  <div class="me">
    <b>{{ auth()->user()->name ?? 'Pengguna' }}</b><span>{{ ucfirst($peran ?? 'Pengguna') }}</span><br>
    @if (Route::has('logout'))
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="out" type="submit">Keluar</button></form>
    @endif
  </div>
  <div class="sf" id="sf"></div>
</aside>

<main>
  <div class="deco"><div class="f" id="f1"></div><div class="f f2" id="f2"></div></div>
  <div class="top">
    <div class="bc">SiLiSa / <b>@yield('trail')</b></div>
    <div class="tags"><button class="theme" id="theme" type="button" aria-pressed="false">Dark mode <b id="themeState">OFF</b></button><span class="tag d" id="today"></span></div>
  </div>
  @yield('content')
</main>
<div id="toast" role="status"></div>

<script>
  // Buka/tutup dropdown menu (Data Master)
  document.querySelectorAll('nav a[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var sub = document.getElementById(btn.dataset.toggle);
      var open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', open ? 'false' : 'true');
      sub.hidden = open;
    });
  });
</script>
</body>
</html>