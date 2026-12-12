/* SiLiSa - tampilan Operator. JavaScript biasa, tanpa framework.
   Hapus atribut data-demo di <body> saat dipakai di server: form lalu terkirim normal. */

/* ---------- Pembantu ---------- */
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const R = matchMedia('(prefers-reduced-motion:reduce)').matches;
const DEMO = document.body.hasAttribute('data-demo');

const fmt = n => n.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
const num = s => parseFloat(String(s).replace(',', '.'));
const r1 = n => Math.round(n * 10) / 10;
const COL = { 'Tandan kosong': '#c48a52', 'Cangkang': '#e07b2a', 'Serat': '#e2b24f', 'Abu boiler': '#8c6a56' };

/* Angka naik dari nilai sebelumnya ke nilai baru */
function count(el, to) {
  const dec = el.dataset.dec !== '0';
  const from = +el.dataset.v || 0;
  const t0 = performance.now();
  const show = v => el.textContent = dec ? fmt(v) : Math.round(v);
  el.dataset.v = to;
  if (R) return show(to);
  (function f(t) {
    const p = Math.min(1, (t - t0) / 900);
    show(from + (to - from) * (1 - Math.pow(1 - p, 3)));
    if (p < 1) requestAnimationFrame(f);
  })(t0);
}

/* Pesan singkat di bawah layar (elemen #toast ada di layout) */
let tt;
function toast(m) {
  const t = $('#toast');
  t.textContent = m;
  t.classList.add('s');
  clearTimeout(tt);
  tt = setTimeout(() => t.classList.remove('s'), 2600);
}

/* Input goyang + fokus saat isiannya tidak valid */
function goyang(el) {
  el.classList.remove('bad');
  void el.offsetWidth;
  el.classList.add('bad');
  el.focus();
}

/* ---------- Dedaunan sawit: pelepah dengan anak daun ---------- */
function frond(W, H, n, c1, c2, sw) {
  const P = [[0, 0], [W * .5, H * .02], [W, H]];
  const B = t => [0, 1].map(k => (1 - t) * (1 - t) * P[0][k] + 2 * (1 - t) * t * P[1][k] + t * t * P[2][k]);
  const T = t => [0, 1].map(k => 2 * (1 - t) * (P[1][k] - P[0][k]) + 2 * t * (P[2][k] - P[1][k]));
  let s = `<svg class="fl" width="${W}" height="${H}" viewBox="-10 -10 ${W + 20} ${H + 20}" fill="none" stroke-linecap="round"><path d="M0 0Q${P[1]} ${P[2]}" stroke="${c2}" stroke-width="${sw + 1.5}"/>`;
  for (let i = 1; i <= n; i++) {
    const t = .06 + .9 * i / n;
    const [x, y] = B(t);
    const [dx, dy] = T(t);
    const a = Math.atan2(dy, dx);
    const L = (1 - t * .78) * W * .34;
    for (const d of [-1, 1]) {
      const g = a + d * (1.02 - t * .3);
      const ex = x + Math.cos(g) * L, ey = y + Math.sin(g) * L;
      const cx = x + Math.cos(g) * L * .5 + Math.cos(a) * L * .28;
      const cy = y + Math.sin(g) * L * .5 + Math.sin(a) * L * .28;
      s += `<path d="M${x.toFixed(1)} ${y.toFixed(1)}Q${cx.toFixed(1)} ${cy.toFixed(1)} ${ex.toFixed(1)} ${ey.toFixed(1)}" stroke="${i % 2 ? c1 : c2}" stroke-width="${sw}"/>`;
    }
  }
  return s + '</svg>';
}
$('#f1').innerHTML = frond(430, 340, 17, 'var(--leaf1)', 'var(--leaf2)', 3.2);
$('#f2').innerHTML = frond(300, 240, 13, '#f1c79a', '#e3a46b', 2.6);
$('#sf').innerHTML = frond(260, 230, 12, '#7a5532', '#5e3f23', 2.4);

/* Daun yang jatuh pelan di latar */
for (let i = 0; i < 9; i++) {
  const l = document.createElement('span');
  l.className = 'leaf';
  l.innerHTML = '<svg width="22" height="22"><use href="#lf"/></svg>';
  l.style.cssText = `left:${8 + Math.random() * 88}%;animation-duration:${16 + Math.random() * 14}s;animation-delay:-${Math.random() * 28}s;scale:${.6 + Math.random() * .9}`;
  document.body.append(l);
}

/* ---------- Logo: tetes minyak, daun sawit, panah daur ulang ---------- */
(function () {
  let s = '<svg viewBox="0 0 100 100" width="58" height="58" role="img" aria-label="Logo SiLiSa"><defs>'
    + '<linearGradient id="gA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f08e36"/><stop offset="1" stop-color="#a24a1c"/></linearGradient>'
    + '<linearGradient id="gD" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffc16e"/><stop offset="1" stop-color="#d4570f"/></linearGradient></defs>';
  s += '<g class="lg-a">'
    + '<path d="M56 16A36 36 0 0 1 84 64" fill="none" stroke="url(#gA)" stroke-width="9"/>'
    + '<polygon points="80.4,73.7 92.3,67.4 75.3,61.2" fill="#d0692a"/>'
    + '<path d="M70.6 81.5A36 36 0 0 1 34.8 84.6" fill="none" stroke="url(#gA)" stroke-width="9"/>'
    + '<polygon points="25.7,80.4 31,92.8 38.6,76.4" fill="#b4551f"/></g><g class="lg-l">';
  const g = ['#4f8f2f', '#7db047', '#386f27'];
  for (let i = 0; i < 9; i++) {
    const t = i / 8;
    const a = (105 + t * 165) * Math.PI / 180;
    const bx = 50 + 21 * Math.cos(a), by = 52 + 21 * Math.sin(a);
    const dir = 105 + t * 165 + 30;
    const L = 22 + 10 * Math.sin(Math.PI * t) + (i === 0 ? 6 : 0);
    const w = i === 0 ? 9 : 7;
    s += `<path d="M0 0Q${L / 2} -${w} ${L} 0Q${L / 2} ${w} 0 0Z" fill="${g[i % 3]}" transform="translate(${bx.toFixed(1)} ${by.toFixed(1)}) rotate(${dir.toFixed(1)})"/>`;
  }
  s += '</g><g class="lg-d">'
    + '<path d="M50 30C58 42 66 50 66 60a16 16 0 0 1-32 0C34 50 42 42 50 30z" fill="url(#gD)"/>'
    + '<ellipse cx="43.500" cy="57" rx="3" ry="6.500" fill="#fff" opacity=".45" transform="rotate(15 43.5 57)"/></g></svg>';
  $('#logo').innerHTML = s;
})();

/* ---------- Mode gelap ---------- */
const root = document.documentElement, tb = $('#theme');
function setTheme(t) {
  root.dataset.theme = t;
  tb.setAttribute('aria-pressed', t === 'dark');
  $('#themeState').textContent = t === 'dark' ? 'ON' : 'OFF';
}
setTheme(root.dataset.theme || (matchMedia('(prefers-color-scheme:dark)').matches ? 'dark' : 'light'));
tb.onclick = () => {
  const t = root.dataset.theme === 'dark' ? 'light' : 'dark';
  setTheme(t);
  try { localStorage.setItem('silisa-theme', t); } catch (e) {}
};

/* ---------- Tanggal hari ini ---------- */
const iso = new Date(Date.now() - new Date().getTimezoneOffset() * 6e4).toISOString().slice(0, 10);
$$('input[type=date]').forEach(i => { if (!i.value) i.value = iso; });
$('#today').textContent = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });

/* ---------- Angka ringkasan naik dari nol ---------- */
$$('[data-count]').forEach(el => count(el, +el.dataset.count));

/* ---------- Chip jenis limbah, tersambung ke <select name="jenis_limbah"> ---------- */
const sel = $('#jenis'), box = $('#chips');
if (sel && box) {
  box.innerHTML = [...sel.options].map(o => `<button type="button" class="chip${o.selected ? ' on' : ''}" data-v="${o.value}">${o.text}</button>`).join('');
  box.hidden = false;
  sel.classList.add('sr');
  sel.tabIndex = -1;
  sel.setAttribute('aria-hidden', 'true');
  box.onclick = e => {
    const c = e.target.closest('.chip');
    if (!c) return;
    sel.value = c.dataset.v;
    sel.dispatchEvent(new Event('change'));
  };
  sel.onchange = () => $$('.chip', box).forEach(x => x.classList.toggle('on', x.dataset.v === sel.value));
}

/* ---------- Perkiraan TKKS saat TBS diisi (rasio ada di data-ratio) ---------- */
const est = $('.est'), tbs = $('#tbs');
if (est && tbs) {
  tbs.addEventListener('input', () => {
    const v = num(tbs.value);
    if (v > 0) count($('#est'), r1(v * (+est.dataset.ratio || .22)));
  });
}

/* ---------- Validasi jumlah; angka dikirim dengan titik desimal ---------- */
function bind(id, field, done) {
  const f = $(id);
  if (!f) return;
  f.addEventListener('submit', e => {
    const q = f.elements[field], v = num(q.value);
    if (!(v > 0)) {
      e.preventDefault();
      goyang(q);
      toast('Isi jumlah dalam ton, misalnya 2,5');
      return;
    }
    q.value = v;
    if (DEMO) {
      e.preventDefault();
      done(v);
      q.value = '';
    }
  });
}
bind('#fWaste', 'jumlah', v => {
  const n = sel.value, d = new Date(), li = document.createElement('li');
  li.className = 'new';
  li.innerHTML = `<span class="dot" style="background:${COL[n] || '#c48a52'}"></span><div class="n"><b>${n}</b><small>${String(d.getHours()).padStart(2, '0')}.${String(d.getMinutes()).padStart(2, '0')}</small></div><span class="q">${fmt(v)} ton</span>`;
  $('#hl').prepend(li);
  count($('#sL'), r1((+$('#sL').dataset.v || 0) + v));
  toast(n + ' ' + fmt(v) + ' ton tersimpan (contoh)');
});
bind('#fTbs', 'tbs', v => {
  count($('#sT'), v);
  toast('TBS ' + fmt(v) + ' ton tersimpan (contoh)');
});

/* ---------- Modal: <button data-modal-buka="idModal"> membuka <dialog id="idModal" class="op-modal"> ---------- */
$$('[data-modal-buka]').forEach(b => b.addEventListener('click', () => {
  const m = $('#' + b.dataset.modalBuka);
  if (!m) return;

  const form = $('form', m);
  if (form && b.dataset.action) {
    form.action = b.dataset.action;
    Object.entries(b.dataset).forEach(([key, val]) => {
      if (key === 'modalBuka' || key === 'action') return;
      const input = form.querySelector(`[data-field="${key}"]`);
      if (input) input.value = val;
    });
    const editTotal = $('#edit-total-jual', m);
    if (editTotal) {
      const jml = parseFloat($('[data-field="jumlah"]', form)?.value) || 0;
      const hrg = parseInt($('[data-field="harga"]', form)?.value, 10) || 0;
      editTotal.textContent = 'Rp ' + Math.round(jml * hrg).toLocaleString('id-ID');
    }
  }

  m.showModal();
  const f = $('input:not([type="hidden"]), select, textarea', m);
  if (f) f.focus();
}));
$$('dialog.op-modal').forEach(m => {
  /* Klik area gelap menutup. Dihitung hanya jika tekan dan lepas sama-sama di area gelap,
     supaya menyeret teks di dalam input lalu melepas di luar tidak menutup modal. */
  let tekan = null;
  m.addEventListener('mousedown', e => { tekan = e.target; });
  m.addEventListener('click', e => {
    if (e.target.closest('[data-modal-tutup]') || (e.target === m && tekan === m)) m.close();
  });
  /* Form dikosongkan setiap modal tertutup */
  m.addEventListener('close', () => $$('form', m).forEach(f => f.reset()));
  /* Dibuka otomatis bila server mengembalikan galat validasi (atribut data-buka) */
  if (m.hasAttribute('data-buka')) m.showModal();
});

/* Form tambah pembeli */
const fPembeli = $('#fPembeli');
if (fPembeli) {
  fPembeli.addEventListener('submit', e => {
    const nama = fPembeli.elements.nama, v = nama.value.trim();
    if (!v) {
      e.preventDefault();
      goyang(nama);
      toast('Isi nama pembeli');
      return;
    }
    if (DEMO) {
      e.preventDefault();
      fPembeli.closest('dialog').close();
      toast('Pembeli ' + v + ' tersimpan (contoh)');
    }
  });
}

/* ---------- Tampilan contoh: tautan ke halaman yang belum ada ---------- */
if (DEMO) {
  $$('[data-t]').forEach(a => a.addEventListener('click', e => {
    e.preventDefault();
    toast('Halaman ' + a.dataset.t + ' belum ada di tampilan contoh');
  }));
}

/* ---------- Dropdown menu sidebar (Data Master) ---------- */
document.querySelectorAll('nav a[data-toggle]').forEach(function (btn) {
  btn.addEventListener('click', function (e) {
    e.preventDefault();
    var sub = document.getElementById(btn.dataset.toggle);
    if (!sub) return;
    var open = btn.getAttribute('aria-expanded') === 'true';
    btn.setAttribute('aria-expanded', open ? 'false' : 'true');
    sub.hidden = open;
  });
});

/* ---------- Halaman Penjualan keluar ---------- */
(function () {
  const jenis = $('#jenis-jual');
  const harga = $('#harga-jual');
  const jumlah = $('#jumlah-jual');
  const info = $('#info-stok');
  const total = $('#total-jual');
  if (!jenis || !harga || !jumlah || !info || !total) return;

  const rupiah = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');

  function hitung() {
    total.textContent = rupiah((parseFloat(jumlah.value) || 0) * (parseInt(harga.value, 10) || 0));
  }

  function gantiJenis(isiHarga) {
    const opt = jenis.options[jenis.selectedIndex];
    if (!opt) return;
    info.textContent = 'Stok tersedia: ' + (parseFloat(opt.dataset.stok) || 0).toLocaleString('id-ID') + ' ton';
    if (isiHarga) harga.value = opt.dataset.harga;
    hitung();
  }

  jenis.addEventListener('change', () => gantiJenis(true));
  jumlah.addEventListener('input', hitung);
  harga.addEventListener('input', hitung);

  gantiJenis(!harga.value);
})();

/* ---------- Hitung total modal edit penjualan ---------- */
(function () {
  const modal = $('#modalEditPenjualan');
  if (!modal) return;
  const jumlah = $('#edit-jumlah-jual', modal);
  const harga = $('#edit-harga-jual', modal);
  const total = $('#edit-total-jual', modal);
  if (!jumlah || !harga || !total) return;

  const hitung = () => {
    total.textContent = 'Rp ' + Math.round((parseFloat(jumlah.value) || 0) * (parseInt(harga.value, 10) || 0)).toLocaleString('id-ID');
  };

  jumlah.addEventListener('input', hitung);
  harga.addEventListener('input', hitung);
})();
