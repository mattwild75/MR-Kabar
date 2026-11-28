// ═══════════════════════════════════════════════════════════════════════════
// SET KECURANGAN (v3): lonceng kapal, palka (lambung dari dalam), lubang bor
// dan semburan air, tambalan, ponsel berisi tangkapan layar halaman Lapor,
// tiket laporan, peti bukti, perisai pelapor, jalur status.
// ═══════════════════════════════════════════════════════════════════════════

/** Lonceng kapal kuningan; asal = titik gantung. .perbarui(tq, kuat 0..1). */
function loncengKapal(induk, x, y, s = 1, o = {}) {
  const g = el('g', {}, induk);
  if (o.gantungan !== false) {
    // tiang berdiri di lantai (o.lantai) dengan lengan ke titik gantung
    const gt = el('g', { filter: 'url(#b2)' }, g);
    const px = x + 120 * s, lantai = o.lantai ?? y + 300 * s;
    kertas(kotak(px - 11 * s, y - 40 * s, 22 * s, lantai - y + 40 * s), '#6b4226', gt, { amp: 0.5 });
    kertas(kotak(x - 20 * s, y - 40 * s, px - x + 40 * s, 20 * s, 4 * s), '#8a5a2b', gt, { amp: 0.5 });
    kertas([[px - 11 * s, y - 20 * s], [px - 60 * s, y - 20 * s], [px - 11 * s, y + 30 * s]], '#8a5a2b', gt, { amp: 0.3 });
    kertas(kotak(x - 6 * s, y - 22 * s, 12 * s, 24 * s), '#5b4630', gt, { amp: 0.2 });
    kertas(oval(x, y - 4 * s, 10 * s, 10 * s, 14), '#c9a04a', gt, { amp: 0.2 });
  }
  const ayun = el('g', {}, g);
  const gelombang = el('g', {}, g);
  const arc = [];
  for (const sx of [-1, 1]) for (let k = 0; k < 3; k++) {
    const r = (80 + k * 26) * s;
    arc.push(el('path', { d: `M${f1(x + sx * r * 0.55)} ${f1(y + 40 * s - r * 0.55)} Q${f1(x + sx * r * 1.05)} ${f1(y + 70 * s)} ${f1(x + sx * r * 0.55)} ${f1(y + 100 * s + r * 0.45)}`,
      stroke: '#f2b45a', 'stroke-width': 7 * s, fill: 'none', 'stroke-linecap': 'round' }, gelombang));
  }
  const badan = el('g', { filter: 'url(#b3)' }, ayun);
  kertas(kotak(x - 13 * s, y, 26 * s, 24 * s, 5 * s), '#9a7420', badan, { amp: 0.3 });
  const bentuk = [[x - 30 * s, y + 22 * s], [x + 30 * s, y + 22 * s], [x + 44 * s, y + 50 * s], [x + 50 * s, y + 92 * s], [x + 70 * s, y + 122 * s],
    [x - 70 * s, y + 122 * s], [x - 50 * s, y + 92 * s], [x - 44 * s, y + 50 * s]];
  kertas(bentuk, '#d6a23c', badan, { amp: 0.8 });
  kertas([[x - 24 * s, y + 30 * s], [x - 10 * s, y + 30 * s], [x - 22 * s, y + 112 * s], [x - 44 * s, y + 112 * s]], '#f2cf73', badan, { amp: 0.4 });
  kertas(kotak(x - 72 * s, y + 112 * s, 144 * s, 14 * s, 5 * s), '#a87618', badan, { amp: 0.4 });
  kertas(kotak(x - 46 * s, y + 66 * s, 92 * s, 7 * s), '#a87618', badan, { amp: 0.2 });
  const anak = el('g', {}, ayun);
  el('path', { d: `M${x} ${y + 24 * s} L${x} ${y + 128 * s}`, stroke: '#5b4630', 'stroke-width': 4 * s }, anak);
  kertas(oval(x, y + 134 * s, 12 * s, 12 * s, 16), '#7a5a20', anak, { amp: 0.3, attr: { filter: 'url(#bt)' } });
  const tali = el('path', { d: '', stroke: '#e9dcc0', 'stroke-width': 7 * s, fill: 'none', 'stroke-linecap': 'round' }, ayun);
  g.tali = tali;
  g._x = x; g._y = y + 70 * s;
  g.perbarui = (tq, kuat = 0) => {
    const a = kuat * 16 * Math.sin(tq * 7.5);
    atur(ayun, `rotate(${f2(a)} ${x} ${y})`);
    atur(anak, `rotate(${f2(-a * 1.4)} ${x} ${y + 24 * s})`);
    const pj = (o.tali ?? 250) * s;
    tali.setAttribute('d', `M${x} ${y + 140 * s} Q${f1(x + 10 * s + a * 2)} ${f1(y + 140 * s + (pj - 140 * s) * 0.5)} ${f1(x - 30 * s + a * 3)} ${f1(y + pj)}`);
    const v = kuat * (0.55 + 0.45 * Math.abs(Math.sin(tq * 7.5)));
    gelombang.setAttribute('opacity', f2(v));
    arc.forEach((p, i) => atur(p, `translate(${f1(((i < 3 ? -1 : 1) * ((tq * 40 + (i % 3) * 14) % 30)) * s)} 0)`));
  };
  g.perbarui(0, 0);
  return g;
}

/**
 * Palka: lambung kapal dilihat dari dalam pada malam hari. Lapisan parallax,
 * lentera berpendar, tong & peti, air di dasar (tinggi diatur adegan),
 * lubang bor pada dinding kanan.
 */
function panggungPalka(akar, o = {}) {
  const lp = [lapisan(akar, 0.5), lapisan(akar, 0.8), lapisan(akar, 1), lapisan(akar, 1.12)];
  const [dinding, tengah, depan, paling] = lp;
  el('rect', { x: -900, y: -600, width: 3800, height: 2000, fill: 'url(#papanKayu)' }, dinding);
  el('rect', { x: -900, y: -600, width: 3800, height: 2000, fill: '#1a0f08', opacity: o.gelap ?? 0.42 }, dinding);
  // rusuk lambung melengkung
  for (const x of [-180, 260, 700, 1140, 1580, 2020]) {
    kertas([[x - 26, -400], [x + 26, -400], [x + 40, 600], [x + 10, 920], [x - 30, 920], [x - 14, 600]], '#4a2c16', dinding, { amp: 1.2, attr: { filter: 'url(#b1)' } });
  }
  // balok atas & lentera
  kertas(kotak(-900, 40, 3800, 46), '#3b2312', tengah, { amp: 1, attr: { filter: 'url(#b2)' } });
  const lentera = el('g', {}, tengah);
  const lx = o.lenteraX ?? 960;
  const pendar = el('circle', { cx: lx, cy: 250, r: 420, fill: 'url(#cahayaLampu)', opacity: 0.75 }, lentera);
  el('path', { d: `M${lx} 86 L${lx} 180`, stroke: '#2b2b2b', 'stroke-width': 4 }, lentera);
  const ln = el('g', { filter: 'url(#b2)' }, lentera);
  kertas(kotak(lx - 26, 176, 52, 12, 3), '#2b2b2b', ln, { amp: 0.2 });
  kertas(kotak(lx - 22, 188, 44, 58, 4), '#ffe08a', ln, { amp: 0.3 });
  for (const dx of [-22, 18]) kertas(kotak(lx + dx, 188, 4, 58), '#2b2b2b', ln, { amp: 0.1 });
  kertas(kotak(lx - 26, 246, 52, 12, 3), '#2b2b2b', ln, { amp: 0.2 });
  // tong & peti
  const barang = el('g', { filter: 'url(#b2)' }, depan);
  const lantaiDepan = barang;
  for (const [x, w] of [[o.tongX ?? 120, 150], [(o.tongX ?? 120) + 170, 130]]) {
    kertas(kotak(x, 600, w, 220, 30), '#8c5a33', barang, { amp: 1 });
    for (const yy of [640, 770]) kertas(kotak(x - 4, yy, w + 8, 16), '#3a3a3a', barang, { amp: 0.4 });
  }
  kertas(kotak(o.petiX ?? 1560, 640, 220, 180, 4), '#a0703f', barang, { amp: 1 });
  kertas([[o.petiX ?? 1560, 640], [(o.petiX ?? 1560) + 220, 820]], '#7a5230', barang, { amp: 0.2 });
  el('path', { d: `M${o.petiX ?? 1560} 640 L${(o.petiX ?? 1560) + 220} 820 M${(o.petiX ?? 1560) + 220} 640 L${o.petiX ?? 1560} 820`, stroke: '#6b4226', 'stroke-width': 10 }, barang);
  // lantai papan
  kertas(kotak(-900, 816, 3800, 400), '#5e3a1f', depan, { amp: 1 });
  for (let x = -900; x < 2900; x += 150) kertas(kotak(x, 820, 4, 300), '#3b2312', depan, { amp: 0.3 });
  // lubang bor di dinding (x,y lokal lapisan depan)
  const hx = o.lubangX ?? 1260, hy = o.lubangY ?? 700;
  const lubang = el('g', {}, depan);
  kertas(oval(hx, hy, 30, 30, 26), '#0b0604', lubang, { amp: 1.4, langkah: 5 });
  for (let k = 0; k < 7; k++) { const a = (k / 7) * Math.PI * 2; kertas([[hx + Math.cos(a) * 26, hy + Math.sin(a) * 26], [hx + Math.cos(a + 0.2) * 46, hy + Math.sin(a + 0.2) * 46], [hx + Math.cos(a + 0.35) * 28, hy + Math.sin(a + 0.35) * 28]], '#c08a50', lubang, { amp: 0.3 }); }
  const semburan = el('g', {}, depan);
  const jet = el('path', { fill: '#9ad7f2', opacity: 0.92, filter: 'url(#b1)' }, semburan);
  const titik = Array.from({ length: 16 }, () => kertas(oval(0, 0, 6, 8, 10), '#bfe8fa', semburan, { amp: 0.4 }));
  // air di dasar
  const air = el('path', { fill: '#2a6f9e', opacity: 0.82, filter: 'url(#b1)' }, paling);
  const buih = el('path', { fill: 'none', stroke: '#bfe4f6', 'stroke-width': 5, opacity: 0.9 }, paling);
  const p = { lp, dinding, tengah, depan, paling, lentera, pendar, lubang, semburan, barang, hx, hy, ln };
  p.perbarui = (t, k, level = 0, deras = 0) => {
    const tq = tStop(t);
    kamera(lp, k);
    pendar.setAttribute('opacity', f2(0.62 + 0.12 * Math.sin(tq * 5.3) + 0.05 * Math.sin(tq * 13)));
    atur(ln, `rotate(${f2(Math.sin(tq * 0.9) * 3)} ${lx} 86)`);
    tampil(air, level > 0.01); tampil(buih, level > 0.01);
    const yAir = 872 - level * 400;
    const f = (x) => yAir + 8 * Math.sin(x * 0.012 + tq * 2.4) + 4 * Math.sin(x * 0.031 - tq * 1.7);
    air.setAttribute('d', gunting(pitaGelombang(-900, 2900, f, 1300, 24), 0.8, 9, 61));
    buih.setAttribute('d', 'M' + Array.from({ length: 160 }, (_, i) => { const x = -900 + i * 24; return `${x} ${f1(f(x))}`; }).join(' L'));
    tampil(semburan, deras > 0.01);
    // pancaran air dari lubang jatuh melengkung ke lantai, berkilau tiap langkah
    const Lj = 250 * deras, Dj = Math.max(60, yAir - hy - 10), goy = Math.sin(tq * 9) * 4;
    const jalur = (u) => [hx - 16 - u * Lj, hy + 4 + u * u * Dj + goy * u];
    const atas = [], bawah = [];
    for (let i = 0; i <= 16; i++) { const u = i / 16, [jx, jy] = jalur(u), w = 10 * (1 - 0.45 * u) * (0.5 + 0.5 * deras); atas.push([jx, jy - w]); bawah.push([jx, jy + w]); }
    jet.setAttribute('d', gunting([...atas, ...bawah.reverse()], 1.1, 9, 62 + (langkahDari(t) % 3)));
    titik.forEach((c, i) => {
      const u = ((tq * 1.4 + i / titik.length) % 1);
      const [jx, jy] = jalur(Math.min(1, u * 1.08));
      atur(c, `translate(${f1(jx + Math.sin(i * 7.1) * 10)} ${f1(jy + Math.cos(i * 3.3) * 8)}) scale(${f2(0.5 + 0.7 * u)})`);
    });
  };
  return p;
}

/** Ponsel kertas berisi tangkapan layar halaman Lapor (lebar CSS 393, data posisi dari aset/layar/p-*.json). */
const LAYAR_DATA = window.LAYAR || {};
function ponselLapor(induk, x, y, w, daftar = [], o = {}) {
  const g = el('g', {}, induk);
  const k = (w - 28) / 393;
  const tinggiLayar = o.tinggi ?? 600;
  const hgt = tinggiLayar + 28 + 70;
  const badan = el('g', { filter: 'url(#b3)' }, g);
  kertas(kotak(x, y, w, hgt, 34), '#1e293b', badan, { amp: 0.8 });
  kertas(kotak(x + w / 2 - 44, y + 12, 88, 14, 7), '#0f172a', badan, { amp: 0.2 });
  const sx = x + 14, sy = y + 44;
  // bilah alamat
  kertas(kotak(sx, sy, w - 28, 42, 6), '#f1f5f9', badan, { amp: 0.3 });
  ikonL(badan, 'lock', sx + 22, sy + 21, 16, '#475569', 2.2);
  teks(badan, sx + 36, sy + 27, 'mrkabar.acehbaratkab.go.id', { ukuran: 15, tebal: 600, warna: '#334155', muat: w - 80 });
  const id = 'pl' + fotoId++;
  const cp = el('clipPath', { id }, g);
  el('rect', { x: sx, y: sy + 44, width: w - 28, height: tinggiLayar - 18, rx: 4 }, cp);
  const layar = el('g', { 'clip-path': `url(#${id})` }, g);
  el('rect', { x: sx, y: sy + 44, width: w - 28, height: tinggiLayar, fill: '#f8fafc' }, layar);
  const gambar = {};
  for (const nama of daftar) {
    const d = LAYAR_DATA[nama] || { tinggi: 2000 };
    const im = el('image', { href: `aset/layar/${nama}.png`, x: sx, y: sy + 44, width: w - 28, height: f1(d.tinggi * k), preserveAspectRatio: 'xMidYMin meet' }, layar);
    tampil(im, false);
    gambar[nama] = im;
  }
  // tampilan kamera pemindai QR
  const kamera = el('g', {}, layar);
  el('rect', { x: sx, y: sy + 44, width: w - 28, height: tinggiLayar, fill: '#111827' }, kamera);
  const qx = sx + (w - 28) / 2 - 90, qy = sy + 44 + tinggiLayar * 0.3;
  kodeQR(kamera, qx, qy, 180, 77);
  const siku = el('g', {}, kamera);
  for (const [ax, ay, dx, dy] of [[qx - 26, qy - 26, 1, 1], [qx + 206, qy - 26, -1, 1], [qx - 26, qy + 206, 1, -1], [qx + 206, qy + 206, -1, -1]])
    el('path', { d: `M${ax} ${ay + dy * 40} L${ax} ${ay} L${ax + dx * 40} ${ay}`, stroke: '#fde047', 'stroke-width': 7, fill: 'none', 'stroke-linecap': 'round' }, siku);
  const garisPindai = el('rect', { x: qx - 16, y: qy, width: 212, height: 5, fill: '#ef4444', opacity: 0.85 }, kamera);
  teks(kamera, sx + (w - 28) / 2, qy + 270, 'Arahkan ke kode QR Lapor', { ukuran: 18, tebal: 700, warna: '#f8fafc', jangkar: 'middle' });
  tampil(kamera, false);
  // sorotan elemen & ketukan jari
  const sorotan = el('rect', { fill: 'none', stroke: '#e63946', 'stroke-width': 5, rx: 10 }, g);
  const ketuk = el('circle', { r: 20, fill: 'rgba(29,53,87,.28)', stroke: '#1d3557', 'stroke-width': 3 }, g);
  tampil(sorotan, false); tampil(ketuk, false);
  g._x = x + w / 2; g._y = y + hgt / 2; g._k = k; g._sx = sx; g._sy = sy + 44; g._tl = tinggiLayar;
  /** a: {layar: nama | 'kamera', gulir: px CSS, sorot: kunci elemen | null, ketuk: {kunci, u 0..1}, pindai: 0..1} */
  g.atur = (a) => {
    for (const [n, im] of Object.entries(gambar)) {
      tampil(im, n === a.layar);
      if (n === a.layar) im.setAttribute('y', f1(sy + 44 - (a.gulir || 0) * k));
    }
    tampil(kamera, a.layar === 'kamera');
    if (a.layar === 'kamera') garisPindai.setAttribute('y', f1(qy + 180 * (0.5 + 0.5 * Math.sin((a.pindai || 0) * Math.PI * 2))));
    const d = LAYAR_DATA[a.layar] || {};
    const kotakEl = (kunci) => { const b = d[kunci]; return b ? { x: sx + b.x * k, y: sy + 44 + (b.y - (a.gulir || 0)) * k, w: b.w * k, h: b.h * k } : null; };
    const so = a.sorot ? kotakEl(a.sorot) : null;
    tampil(sorotan, !!so);
    if (so) { sorotan.setAttribute('x', f1(so.x - 6)); sorotan.setAttribute('y', f1(so.y - 6)); sorotan.setAttribute('width', f1(so.w + 12)); sorotan.setAttribute('height', f1(so.h + 12)); }
    const kt = a.ketuk ? kotakEl(a.ketuk.kunci) : null;
    tampil(ketuk, !!kt && a.ketuk.u > 0 && a.ketuk.u < 1);
    if (kt) { const u = a.ketuk.u; ketuk.setAttribute('cx', f1(kt.x + kt.w / 2)); ketuk.setAttribute('cy', f1(kt.y + kt.h / 2)); ketuk.setAttribute('r', f1(14 + 18 * Math.sin(Math.PI * clamp(u)))); }
  };
  /** Posisi layar (px CSS -> layar) agar adegan bisa menggulir ke elemen tertentu. */
  g.gulirKe = (nama, kunci, pusat = 0.4) => { const b = (LAYAR_DATA[nama] || {})[kunci]; if (!b) throw new Error(`elemen ${nama}.${kunci} tidak ada`); return Math.max(0, b.y + b.h / 2 - (tinggiLayar / k) * pusat); };
  return g;
}

/** Kartu tiket laporan kecurangan: nomor tiket + kode akses. */
function kartuTiket(induk, x, y, o = {}) {
  const g = el('g', {}, induk);
  const tk = el('g', { filter: 'url(#b3)' }, g);
  const w = o.lebar ?? 560, hgt = 250;
  kertas(kotak(x, y, w, hgt, 14), '#fde68a', tk, { amp: 1 });
  for (let k = 0; k < 8; k++) kertas(oval(x, y + 22 + k * 30, 8, 8, 10), '#d6a46c', tk, { amp: 0.1 });
  teks(tk, x + w / 2, y + 56, 'NOMOR TIKET', { bebas: true, ukuran: 40, warna: '#1d3557', jangkar: 'middle', spasi: 2 });
  teks(tk, x + w / 2, y + 108, o.tiket ?? 'FRA-2026-0001', { mono: true, ukuran: 44, tebal: 800, warna: '#9d0208', jangkar: 'middle', muat: w - 60 });
  teks(tk, x + w / 2, y + 164, 'KODE AKSES', { bebas: true, ukuran: 40, warna: '#1d3557', jangkar: 'middle', spasi: 2 });
  teks(tk, x + w / 2, y + 216, o.kode ?? 'GVI7AXKY', { mono: true, ukuran: 44, tebal: 800, warna: '#9d0208', jangkar: 'middle', spasi: 4, muat: w - 60 });
  g.tk = tk; g._x = x + w / 2; g._y = y + hgt / 2;
  return g;
}

/** Peti besi tempat bukti (penyimpanan tertutup), bergembok. */
function petiBukti(induk, x, y, s = 1) {
  const g = el('g', { filter: 'url(#b3)' }, induk);
  kertas(kotak(x - 150 * s, y - 70 * s, 300 * s, 160 * s, 10 * s), '#7a5230', g, { amp: 1 });
  kertas(kotak(x - 160 * s, y - 120 * s, 320 * s, 60 * s, 24 * s), '#8c5a33', g, { amp: 1 });
  for (const dx of [-110, 110]) kertas(kotak(x + (dx - 14) * s, y - 120 * s, 28 * s, 210 * s), '#475569', g, { amp: 0.3 });
  kertas(kotak(x - 160 * s, y - 64 * s, 320 * s, 14 * s), '#475569', g, { amp: 0.3 });
  const gembok = el('g', {}, g);
  kertas(kotak(x - 30 * s, y - 40 * s, 60 * s, 50 * s, 8 * s), '#e9b949', gembok, { amp: 0.4 });
  el('path', { d: `M${x - 18 * s} ${y - 40 * s} L${x - 18 * s} ${y - 58 * s} Q${x} ${y - 82 * s} ${x + 18 * s} ${y - 58 * s} L${x + 18 * s} ${y - 40 * s}`, stroke: '#9a7420', 'stroke-width': 8 * s, fill: 'none' }, gembok);
  kertas(oval(x, y - 18 * s, 6 * s, 8 * s, 10), '#5b4630', gembok, { amp: 0.1 });
  g.gembok = gembok; g._x = x; g._y = y;
  return g;
}

/** Perisai pelapor (UU 31/2014 Pasal 10). */
function perisai(induk, x, y, s = 1, warna = '#1f4ea3') {
  const g = el('g', { filter: 'url(#b3)' }, induk);
  const pts = [[x, y - 150 * s], [x + 120 * s, y - 108 * s], [x + 110 * s, y + 20 * s], [x, y + 150 * s], [x - 110 * s, y + 20 * s], [x - 120 * s, y - 108 * s]];
  kertas(pts, '#fffdf5', g, { amp: 1 });
  kertas(pts.map(([px, py]) => [x + (px - x) * 0.84, y + (py - y) * 0.84]), warna, g, { amp: 0.8 });
  ikonL(g, 'shield-check', x, y - 6 * s, 130 * s, '#fdf6e3', 4);
  g._x = x; g._y = y;
  return g;
}

/** Jalur status laporan: pelampung bernama di sepanjang garis. */
function jalurStatus(induk, x0, x1, y, nama, warna) {
  const g = el('g', {}, induk);
  const n = nama.length;
  const garis = garisTumbuh(g, `M${x0} ${y} L${x1} ${y}`, { warna: '#8fb3dd', tebal: 8, attr: { 'stroke-dasharray': '2 18' } });
  garis.tumbuh(1);
  garis.setAttribute('stroke-dasharray', '2 18');
  const titik = nama.map((isi, i) => {
    const x = lerp(x0, x1, i / (n - 1));
    const t = el('g', { filter: 'url(#b2)' }, g);
    kertas(oval(x, y, 34, 34, 28), warna[i], t, { amp: 0.6 });
    teks(t, x, y + 12, String(i + 1), { bebas: true, ukuran: 36, warna: teksDi(warna[i]), jangkar: 'middle' });
    const lb = labelPapan(t, x - 125, y + 52, isi.toUpperCase(), '', { lebar: 250, aksen: warna[i], ukuran: 34 });
    t._x = x; t._y = y;
    return t;
  });
  g.titik = titik;
  return g;
}

/** Jendela bulat (tingkap) kuningan berisi langit cerah; .isi = grup yang terpotong lingkaran. */
function tingkap(induk, x, y, r = 120) {
  const g = el('g', {}, induk);
  const id = 'tk' + fotoId++;
  const cp = el('clipPath', { id }, g);
  el('circle', { cx: x, cy: y, r: r - 14 }, cp);
  const isi = el('g', { 'clip-path': `url(#${id})` }, g);
  el('rect', { x: x - r, y: y - r, width: 2 * r, height: 2 * r, fill: 'url(#langitSiang)' }, isi);
  kertas(pitaGelombang(x - r, x + r, (xx) => y + r * 0.45 + 6 * Math.sin(xx * 0.05), y + r, 10), '#4cc9f0', isi, { amp: 0.5 });
  const bingkai = el('g', { filter: 'url(#b2)' }, g);
  kertas([...oval(x, y, r, r, 48), ...oval(x, y, r - 16, r - 16, 48).reverse()], '#c9a04a', bingkai, { amp: 0.6 });
  for (let k = 0; k < 8; k++) { const a = (k / 8) * Math.PI * 2; kertas(oval(x + Math.cos(a) * (r - 8), y + Math.sin(a) * (r - 8), 4, 4, 8), '#7a5a20', bingkai, { amp: 0.1 }); }
  el('path', { d: `M${x - r * 0.5} ${y - r * 0.45} Q${x - r * 0.1} ${y - r * 0.75} ${x + r * 0.3} ${y - r * 0.6}`, stroke: 'rgba(255,255,255,.55)', 'stroke-width': 8, fill: 'none', 'stroke-linecap': 'round' }, g);
  g.isi = isi; g._x = x; g._y = y;
  return g;
}

/** Gambar penampang lambung berlubang (kartu kecil di papan): air masuk lewat lubang bor. */
function gambarLambungBor(induk, x, y, w, hgt) {
  const g = el('g', { filter: 'url(#b2)' }, induk);
  kertas(kotak(x, y, w, hgt, 3), '#fffdf7', g, { amp: 0.8 });
  el('rect', { x: x + 10, y: y + 10, width: w - 20, height: hgt * 0.42, fill: '#cdeefa' }, g);
  kertas(pitaGelombang(x + 10, x + w - 10, (xx) => y + hgt * 0.52 + 4 * Math.sin(xx * 0.08), y + hgt - 10, 8), '#4cc9f0', g, { amp: 0.3 });
  const kx = x + w / 2, ky = y + hgt * 0.5;
  kertas([[kx - w * 0.34, ky - 10], [kx + w * 0.34, ky - 10], [kx + w * 0.26, ky + 34], [kx - w * 0.26, ky + 34]], '#1d4f8f', g, { amp: 0.5 });
  kertas(kotak(kx - w * 0.35, ky - 16, w * 0.7, 7), '#e63946', g, { amp: 0.3 });
  kertas(oval(kx + 20, ky + 16, 7, 7, 12), '#0b0604', g, { amp: 0.3 });
  for (let k = 0; k < 4; k++) kertas(oval(kx + 6 - k * 9, ky + 26 + k * 6, 3.5, 4.5, 8), '#7fc4ea', g, { amp: 0.2 });
  kertas([[kx + 40, ky + 4], [kx + 70, ky - 2], [kx + 72, ky + 4], [kx + 42, ky + 9]], '#a7b0ba', g, { amp: 0.2 });
  g._x = x + w / 2; g._y = y + hgt / 2; g._kx = kx + 20; g._ky = ky + 16;
  return g;
}

/** Gelembung bicara kertas (isi dibungkus agar muat); asal = ujung ekor. */
function gelembung(induk, x, y, isi, o = {}) {
  const g = el('g', { filter: 'url(#b2)' }, induk);
  const uk = o.ukuran ?? 30, w = o.lebar ?? 420, opsi = { ukuran: uk, tebal: 800 };
  const baris = bungkus(isi, w - 44, opsi), jarak = uk * 1.18;
  const hgt = baris.length * jarak + 34;
  const bx = x + (o.dx ?? -w / 2), by = y - (o.tinggiEkor ?? 46) - hgt;
  kertas(kotak(bx, by, w, hgt, 26), o.warna ?? '#fffdf5', g, { amp: 0.9 });
  kertas([[x - 16, by + hgt - 4], [x + 18, by + hgt - 4], [x + (o.ekorX ?? 4), y]], o.warna ?? '#fffdf5', g, { amp: 0.5 });
  baris.forEach((b, i) => teks(g, bx + w / 2, by + 22 + uk * 0.82 + i * jarak, b, { ...opsi, warna: o.warnaTeks ?? teksDi(o.warna ?? '#fffdf5'), jangkar: 'middle', muat: w - 30, attr: o.miring ? { 'font-style': 'italic' } : {} }));
  g._x = bx + w / 2; g._y = by + hgt / 2;
  return g;
}

/**
 * Ruang kantor syahbandar untuk video kecurangan: papan gabus besar DI LAPISAN
 * UTAMA (laju 1, sama dengan tokoh) supaya kamera mudah membidiknya.
 * o: {foto, jx (x jendela), px, py, pw, ph (papan), malam}
 */
function panggungRuang(akar, o = {}) {
  const lp = [lapisan(akar, 0.7), lapisan(akar, 1), lapisan(akar, 1.1)];
  const [dinding, utama, depan] = lp;
  el('rect', { x: -900, y: -600, width: 3800, height: 1460, fill: 'url(#papanKayu)' }, dinding);
  if (o.malam) el('rect', { x: -900, y: -600, width: 3800, height: 1460, fill: '#10203a', opacity: 0.35 }, dinding);
  const jx = o.jx ?? 60;
  const jendela = el('g', { filter: 'url(#b2)' }, dinding);
  kertas(kotak(jx, 120, 520, 380, 6), '#6b4226', jendela, { amp: 0.8 });
  const idj = 'jr' + fotoId++;
  const cp = el('clipPath', { id: idj }, jendela);
  el('rect', { x: jx + 22, y: 142, width: 476, height: 336 }, cp);
  const isiJendela = el('g', { 'clip-path': `url(#${idj})` }, jendela);
  el('image', { href: 'aset/foto/' + (o.foto ?? 'pantai_meulaboh') + '.jpg', x: jx + 22, y: 142, width: 476, height: 336, preserveAspectRatio: 'xMidYMid slice' }, isiJendela);
  const kaca = el('g', {}, jendela);
  kertas(kotak(jx + 252, 142, 16, 336), '#6b4226', kaca, { amp: 0.4 });
  kertas(kotak(jx + 22, 300, 476, 14), '#6b4226', kaca, { amp: 0.4 });
  kertas(kotak(jx - 20, 492, 560, 22, 4), '#8c5a33', jendela, { amp: 0.6 });
  el('rect', { x: -900, y: 780, width: 3800, height: 500, fill: '#6b4226' }, utama);
  for (let x = -900; x < 2900; x += 160) kertas(kotak(x, 782, 4, 300), '#5e3a1f', utama, { amp: 0.4 });
  kertas(kotak(-900, 776, 3800, 14), '#4a2c16', utama, { amp: 0.6 });
  const px = o.px ?? 860, py = o.py ?? 100, pw = o.pw ?? 1000, ph = o.ph ?? 560;
  const papan = el('g', { filter: 'url(#b3)' }, utama);
  kertas(kotak(px, py, pw, ph, 8), '#7a5230', papan, { amp: 1 });
  kertas(kotak(px + 14, py + 14, pw - 28, ph - 28, 4), 'url(#gabus)', papan, { amp: 0.8 });
  kertas(kotak(px + 60, py + ph - 10, 22, 790 - py - ph + 10), '#5e3a1f', papan, { amp: 0.4 });
  kertas(kotak(px + pw - 82, py + ph - 10, 22, 790 - py - ph + 10), '#5e3a1f', papan, { amp: 0.4 });
  const isi = el('g', {}, utama);
  return { lp, dinding, utama, depan, isi, isiJendela, kaca, papan: { x: px + 14, y: py + 14, w: pw - 28, h: ph - 28 }, perbarui: (t, k) => kamera(lp, k) };
}
/** Bidikan kamera agar titik (x, y) lapisan laju-1 berada di tengah layar pada zum z. */
const bidik = (x, y, z = 1) => ({ x: x - 960, y: y - 540, z });
