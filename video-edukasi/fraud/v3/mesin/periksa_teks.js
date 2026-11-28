// ═══════════════════════════════════════════════════════════════════════════
// PEMERIKSA TEKS (bukan bagian film; dimuat rakit.cjs mode "periksa").
//
// Untuk satu waktu t, setiap teks yang tampil diperiksa terhadap:
//  - wadah   : bentuk berisi warna yang tepat di bawahnya (digambar sebelum
//              teks, menutupi >= 35% kotak teks). Teks yang melewati tepi
//              wadahnya dilaporkan, berikut jaraknya dalam piksel layar.
//  - layar   : teks yang sebagian terpotong tepi layar 1920x1080.
//  - tertutup: bentuk buram yang digambar SESUDAH teks dan menutupi sebagian
//              kotaknya (teks tertimpa awan, kertas, tokoh).
//  - kontras : warna teks terlalu mirip warna wadahnya.
// Hasilnya daftar temuan; rakit.cjs menggabungkannya per teks dan rentang
// waktu, lalu menulis uji/periksa_teks.json.
// ═══════════════════════════════════════════════════════════════════════════
window.periksaTeks = function () {
  const LW = 1920, LH = 1080;
  const svg = document.getElementById('layar');
  const kotakSvg = svg.getBoundingClientRect();
  const sx = LW / kotakSvg.width, sy = LH / kotakSvg.height;
  const opa = new Map();
  const opasitas = (n) => {
    if (!n || n === svg || n.nodeType !== 1) return 1;
    if (opa.has(n)) return opa.get(n);
    let o = 1;
    if (n.style && n.style.display === 'none') o = 0;
    else {
      const a = n.getAttribute('opacity');
      if (a != null) o *= +a;
      if (n.style && n.style.opacity !== '') o *= +n.style.opacity;
      if (o > 0) o *= opasitas(n.parentNode);
    }
    opa.set(n, o);
    return o;
  };
  const rgb = (w) => {
    if (!w) return null;
    w = w.trim();
    let m = /^#([0-9a-f]{6})$/i.exec(w);
    if (m) { const v = parseInt(m[1], 16); return [(v >> 16) & 255, (v >> 8) & 255, v & 255]; }
    m = /^#([0-9a-f]{3})$/i.exec(w);
    if (m) return [...m[1]].map((c) => parseInt(c + c, 16));
    m = /^rgba?\(([^)]+)\)$/i.exec(w);
    if (m) return m[1].split(',').slice(0, 3).map((x) => +x);
    return null;
  };
  const luma = (c) => { const f = (v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }; return 0.2126 * f(c[0]) + 0.7152 * f(c[1]) + 0.0722 * f(c[2]); };
  const kontras = (a, b) => { const x = luma(a), y = luma(b); return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05); };
  const kotak = (n) => { const r = n.getBoundingClientRect(); return { l: (r.left - kotakSvg.left) * sx, t: (r.top - kotakSvg.top) * sy, r: (r.right - kotakSvg.left) * sx, b: (r.bottom - kotakSvg.top) * sy }; };
  const luas = (k) => Math.max(0, k.r - k.l) * Math.max(0, k.b - k.t);
  const iris = (a, b) => luas({ l: Math.max(a.l, b.l), t: Math.max(a.t, b.t), r: Math.min(a.r, b.r), b: Math.min(a.b, b.b) });

  const semua = svg.querySelectorAll('path,rect,circle,ellipse,polygon,image,text');
  const bentuk = [];   // bentuk berisi yang tampil, urut gambar
  const teksL = [];
  let urut = 0;
  for (const n of semua) {
    urut++;
    if (n.closest('defs,clipPath,mask,pattern,filter')) continue;
    const o = opasitas(n);
    if (o < 0.5) continue;
    const k = kotak(n);
    if (k.r - k.l < 1 || k.b - k.t < 1) continue;
    if (n.tagName === 'text') {
      if (!n.textContent.trim()) continue;
      teksL.push({ n, k, urut, o });
      continue;
    }
    const isi = n.tagName === 'image' ? 'foto' : (n.getAttribute('fill') ?? (n.style && n.style.fill) ?? '#000');
    if (!isi || isi === 'none' || isi === 'transparent') continue;
    const fo = n.getAttribute('fill-opacity');
    if (fo != null && +fo < 0.5) continue;
    if (k.r - k.l < 10 || k.b - k.t < 10) continue;
    bentuk.push({ n, k, urut, isi, o });
  }
  const temuan = [];
  const bayangan = new Set();
  for (const T of teksL) {
    // teks bayangan judulKertas (saudara teks lain yang isinya sama) dilewati
    const sdr = T.n.parentNode && [...T.n.parentNode.children].filter((c) => c.tagName === 'text' && c.textContent === T.n.textContent);
    if (sdr && sdr.length > 1 && sdr[0] === T.n) { bayangan.add(T.n); continue; }
    const uk = +(T.n.getAttribute('font-size') || 28);
    const sk = (T.k.b - T.k.t) / (uk * 1.3);            // skala layar kira-kira
    const id = T.n.dataset.pid || (T.n.dataset.pid = 'x' + Math.random().toString(36).slice(2, 9));
    const isi = T.n.textContent.trim().slice(0, 60);
    const la = luas(T.k);
    // layar
    const dalam = iris(T.k, { l: 0, t: 0, r: LW, b: LH }) / la;
    if (dalam > 0.04 && dalam < 0.97) temuan.push({ id, isi, jenis: 'layar', nilai: Math.round((1 - dalam) * 100) });
    if (dalam <= 0.04) continue;
    // wadah: bentuk berisi teratas di bawah teks
    let wadah = null;
    for (let i = bentuk.length - 1; i >= 0; i--) {
      const B = bentuk[i];
      if (B.urut > T.urut) continue;
      if (luas(B.k) > 0.45 * LW * LH) break;
      if (iris(B.k, T.k) >= 0.35 * la) { wadah = B; break; }
    }
    const garis = T.n.getAttribute('stroke') && T.n.getAttribute('stroke') !== 'none';
    if (wadah) {
      const tolH = 4, tolV = uk * 0.22 * sk;
      const lewat = Math.max(wadah.k.l - T.k.l - tolH, T.k.r - wadah.k.r - tolH, wadah.k.t - T.k.t - tolV, T.k.b - wadah.k.b - tolV);
      if (lewat > 3) temuan.push({ id, isi, jenis: 'wadah', nilai: Math.round(lewat) });
      const a = rgb(T.n.getAttribute('fill')), b = rgb(wadah.isi);
      if (!garis && a && b && kontras(a, b) < 2.2) temuan.push({ id, isi, jenis: 'kontras', nilai: +kontras(a, b).toFixed(2) });
    }
    // tertutup: bentuk buram sesudah teks yang menimpa kotaknya
    let tutup = 0;
    for (const B of bentuk) {
      if (B.urut <= T.urut || B.o < 0.6) continue;
      if (B.n.closest('g') === T.n.closest('g')) continue;
      const x = iris(B.k, T.k);
      if (x > 0.12 * la && luas(B.k) < 0.6 * LW * LH) tutup = Math.max(tutup, x / la);
    }
    if (tutup > 0.12) temuan.push({ id, isi, jenis: 'tertutup', nilai: Math.round(tutup * 100) });
  }
  return temuan;
};
