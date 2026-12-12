document.addEventListener('DOMContentLoaded', () => {
    const svg = document.getElementById('slChart');
    const tip = document.getElementById('slTip');
    if (!svg || !svg.dataset.grafik) return;

    const G = JSON.parse(svg.dataset.grafik);
    const DATA = {
        dihasilkan: { l: G.label || [], v: G.dihasilkan || [] },
        terjual: { l: G.label || [], v: G.terjual || [] },
    };
    const W = 640;
    const H = 250;
    const P = { l: 44, r: 18, t: 20, b: 34 };

    function curve(pts) {
        if (!pts.length) return '';
        let d = `M${pts[0][0]},${pts[0][1]}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const [x0, y0] = pts[i];
            const [x1, y1] = pts[i + 1];
            const cx = (x0 + x1) / 2;
            d += ` C${cx},${y0} ${cx},${y1} ${x1},${y1}`;
        }
        return d;
    }

    function draw(range) {
        const { l, v } = DATA[range];
        if (!v.length) return;

        const maxVal = Math.max(...v, 0);
        const max = maxVal > 0 ? Math.ceil(maxVal / 20) * 20 : 40;
        const stepX = v.length > 1 ? (W - P.l - P.r) / (v.length - 1) : 0;
        const x = (i) => P.l + i * stepX;
        const y = (n) => H - P.b - (n / max) * (H - P.t - P.b);
        const pts = v.map((n, i) => [x(i), y(n)]);

        let h = '<defs><linearGradient id="slg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e07b2a" stop-opacity=".32"/><stop offset="1" stop-color="#e07b2a" stop-opacity="0"/></linearGradient></defs>';
        for (let g = 0; g <= 4; g++) {
            const val = (max / 4) * g;
            h += `<line x1="${P.l}" x2="${W - P.r}" y1="${y(val)}" y2="${y(val)}" stroke="var(--line)"/>
                  <text x="${P.l - 10}" y="${y(val) + 4}" text-anchor="end" font-size="11" fill="var(--mut)">${Math.round(val)}</text>`;
        }
        l.forEach((t, i) => {
            h += `<text x="${x(i)}" y="${H - 10}" text-anchor="middle" font-size="11" fill="var(--mut)">${t}</text>`;
        });

        const line = curve(pts);
        h += `<path d="${line} L${pts[pts.length - 1][0]},${y(0)} L${pts[0][0]},${y(0)} Z" fill="url(#slg)"/>
              <path d="${line}" fill="none" stroke="var(--acc)" stroke-width="2.75" stroke-linecap="round"/>`;
        pts.forEach((p, i) => {
            h += `<circle cx="${p[0]}" cy="${p[1]}" r="5.5" fill="var(--acc)" stroke="var(--card)" stroke-width="2.5" data-i="${i}" style="cursor:pointer"/>`;
        });
        svg.innerHTML = h;

        svg.querySelectorAll('circle').forEach((c) => {
            c.addEventListener('mouseenter', () => {
                if (!tip) return;
                const i = +c.dataset.i;
                const r = svg.getBoundingClientRect();
                const angka = Number(v[i]).toLocaleString('id-ID', { maximumFractionDigits: 2 });
                tip.textContent = `${l[i]}: ${angka} ton`;
                tip.style.left = `${(pts[i][0] / W) * r.width}px`;
                tip.style.top = `${(pts[i][1] / H) * r.height - 40}px`;
                tip.style.opacity = 1;
            });
            c.addEventListener('mouseleave', () => {
                if (tip) tip.style.opacity = 0;
            });
        });
    }

    document.querySelectorAll('#slTabs button').forEach((b) => {
        b.addEventListener('click', () => {
            document.querySelectorAll('#slTabs button').forEach((x) => x.classList.remove('active'));
            b.classList.add('active');
            draw(b.dataset.r);
        });
    });

    draw('dihasilkan');
});
