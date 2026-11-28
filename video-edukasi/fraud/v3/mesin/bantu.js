// ═══════════════════════════════════════════════════════════════════════════
// BANTU: pembantu kecil yang di v7 tersebar di berkas adegan (perahuNelayan,
// teksSorot, awakKecil, labelPapan, garisTumbuh, kotakKata, pitaKata,
// kartuAlur, kodeQR), dikumpulkan di satu tempat untuk video kecurangan v3,
// ditambah ikon garis Lucide (aset/ikon.json, lisensi ISC).
// ═══════════════════════════════════════════════════════════════════════════

function perahuNelayan(induk, s = 1, warna = '#c8553d') {
  const g = el('g', { filter: 'url(#b1)' }, induk);
  kertas([[-70 * s, -14 * s], [74 * s, -14 * s], [52 * s, 10 * s], [-54 * s, 10 * s]], warna, g, { amp: 0.6 });
  kertas(kotak(-70 * s, -18 * s, 144 * s, 6 * s), '#fefcf3', g, { amp: 0.3 });
  kertas([[-4 * s, -110 * s], [44 * s, -24 * s], [-4 * s, -22 * s]], '#fefcf3', g, { amp: 0.6 });
  kertas(kotak(-7 * s, -112 * s, 4 * s, 96 * s), '#6b4226', g, { amp: 0.2 });
  for (const x of [-40, -22]) { kertas(oval(x * s, -34 * s, 7 * s, 7 * s, 12), '#3a2418', g, { amp: 0.2 }); kertas(kotak((x - 7) * s, -27 * s, 14 * s, 12 * s, 3 * s), '#2b4a6b', g, { amp: 0.2 }); }
  return g;
}

/** Teks berpotongan; potongan berkunci bisa disorot (merah + garis bawah). */
function teksSorot(induk, x, y, bagian, o = {}) {
  const t = el('text', { x, y, 'font-size': o.ukuran ?? 30, 'font-weight': 700, fill: o.warna ?? '#1d3557', 'text-anchor': o.jangkar ?? 'start' }, induk);
  const kunci = {};
  for (const [isi, k] of bagian) {
    const s = el('tspan', {}, t);
    s.textContent = isi;
    if (k) kunci[k] = s;
  }
  t.kunci = kunci;
  return t;
}
function sorot(tspan, nyala) {
  tspan.setAttribute('fill', nyala ? '#c1121f' : 'inherit');
  tspan.setAttribute('font-weight', nyala ? 800 : 700);
  tspan.style.textDecoration = nyala ? 'underline' : '';
}

function awakKecil(induk, x, y, warna, s = 1) {
  const g = el('g', { filter: 'url(#bt)' }, induk);
  kertas([[x - 13 * s, y], [x - 10 * s, y - 34 * s], [x + 10 * s, y - 34 * s], [x + 13 * s, y]], warna, g, { amp: 0.3 });
  kertas(oval(x, y - 44 * s, 10 * s, 10 * s, 14), '#d39a6a', g, { amp: 0.2 });
  return g;
}

/** Kartu label berpaku: judul Bebas + keterangan yang dibungkus (teks wajib muat di kartunya). */
function labelPapan(induk, x, y, judul, sub, o = {}) {
  const g = el('g', { filter: 'url(#b2)' }, induk);
  const ukJ = o.ukuran ?? 36, ukS = o.ukuranSub ?? 21, optSub = { ukuran: ukS, tebal: 600 };
  let w = o.lebar ?? 330;
  if (sub) { const ws = lebarTeks(sub, optSub) + 46; if (ws > w && ws <= w * 1.12) w = ws; }
  const baris = sub ? bungkus(sub, w - 42, optSub) : [];
  const jarak = o.jarakSub ?? ukS * 1.15;
  const hgt = sub ? (o.tinggiDasar ?? 92) + (baris.length - 1) * jarak : (o.tinggi ?? 58);
  kertas(kotak(x, y, w, hgt, 6), o.warna ?? '#fffdf5', g, { amp: 0.8 });
  kertas(kotak(x, y, 12, hgt), o.aksen ?? '#e63946', g, { amp: 0.3 });
  teks(g, x + 26, y + (o.yJudul ?? (sub ? 40 : hgt / 2 + ukJ * 0.36)), judul, { bebas: true, ukuran: ukJ, warna: o.warnaJudul ?? '#1d3557', spasi: 1, muat: w - 40 });
  baris.forEach((b, i) => teks(g, x + 26, y + (o.ySub ?? 74) + i * jarak, b, { ...optSub, warna: '#475569', muat: w - 40 }));
  g._x = x + w / 2; g._y = y + hgt / 2; g._w = w; g._h = hgt;
  return g;
}

/** Garis yang bisa "digambar" sedikit demi sedikit (u = 0..1). */
function garisTumbuh(induk, d, o = {}) {
  const p = el('path', { d, stroke: o.warna ?? '#1d3557', 'stroke-width': o.tebal ?? 7, fill: 'none', 'stroke-linecap': 'round', 'stroke-linejoin': 'round', ...(o.attr || {}) }, induk);
  const pj = p.getTotalLength();
  p.setAttribute('stroke-dasharray', `${pj} ${pj}`);
  p.tumbuh = (u) => p.setAttribute('stroke-dashoffset', f1(pj * (1 - clamp(u))));
  p.tumbuh(0);
  return p;
}
const gelombangD = (x0, x1, y, amp, n, step = 8) => {
  let d = `M${x0} ${y}`;
  for (let x = x0 + step; x <= x1; x += step) d += ` L${x} ${f1(y - amp * Math.sin(((x - x0) / (x1 - x0)) * Math.PI * n))}`;
  return d;
};

function kotakKata(induk, x, y, w, hgt, judul, warna) {
  const g = el('g', { filter: 'url(#b3)' }, induk);
  kertas(kotak(x, y, w, hgt, 10), '#fffdf5', g, { amp: 1 });
  kertas(kotak(x, y, w, 56, 10), warna, g, { amp: 0.8 });
  teks(g, x + w / 2, y + 42, judul, { bebas: true, ukuran: 44, warna: teksDi(warna), jangkar: 'middle', spasi: 2, muat: w - 20 });
  g._x = x + w / 2; g._y = y + hgt / 2; g._cy = y + 56 + (hgt - 56) / 2;
  return g;
}
/** Pita kertas kuning berisi kalimat yang dibungkus; asal di tengah. */
function pitaKata(induk, isi, o = {}) {
  const g = el('g', { filter: 'url(#b2)' }, induk);
  const w = o.lebar ?? 300, uk = o.ukuran ?? 24, opsi = { ukuran: uk, tebal: 800 };
  const jarak = uk * 1.1;
  const baris = bungkus(isi, w - 28, opsi), hgt = Math.max(o.tinggi ?? 68, baris.length * jarak + 26);
  kertas(kotak(-w / 2, -hgt / 2, w, hgt, 6), o.warna ?? '#fde68a', g, { amp: 0.9 });
  baris.forEach((b, i) => teks(g, 0, (i - (baris.length - 1) / 2) * jarak + uk * 0.34, b, { ...opsi, warna: o.warnaTeks ?? teksDi(o.warna ?? '#fde68a'), jangkar: 'middle', muat: w - 20 }));
  g._w = w; g._h = hgt;
  return g;
}
/** Kartu berjudul berwarna dengan baris isi (tiap baris dikecilkan bila tak muat). */
function kartuAlur(induk, x, y, w, judul, baris, warna, o = {}) {
  const g = el('g', { filter: 'url(#b2)' }, induk);
  const uk = o.ukuran ?? 22, jarak = o.jarak ?? 30;
  const hgt = 58 + baris.length * jarak;
  kertas(kotak(x, y, w, hgt, 8), '#fffdf5', g, { amp: 0.8 });
  kertas(kotak(x, y, w, 44, 8), warna, g, { amp: 0.5 });
  teks(g, x + w / 2, y + 32, judul, { bebas: true, ukuran: 32, warna: teksDi(warna), jangkar: 'middle', spasi: 1, muat: w - 24 });
  baris.forEach((b, i) => teks(g, x + 18, y + 74 + i * jarak, b, { ukuran: uk, tebal: 800, warna: '#1d3557', muat: w - 30 }));
  g._x = x + w / 2; g._y = y + hgt / 2;
  return g;
}

function kodeQR(induk, x, y, ukuran, seed = 2026) {
  const g = el('g', {}, induk);
  const n = 21, s = ukuran / n, r = acak(seed);
  el('rect', { x: x - 10, y: y - 10, width: ukuran + 20, height: ukuran + 20, fill: '#fff' }, g);
  for (let i = 0; i < n; i++) for (let j = 0; j < n; j++) {
    const sudut = (i < 7 && j < 7) || (i > 13 && j < 7) || (i < 7 && j > 13);
    let isi = r() < 0.48;
    if (sudut) { const a = i > 13 ? i - 14 : i, b = j > 13 ? j - 14 : j; isi = a === 0 || a === 6 || b === 0 || b === 6 || (a >= 2 && a <= 4 && b >= 2 && b <= 4); }
    if (isi) el('rect', { x: x + i * s, y: y + j * s, width: s + 0.4, height: s + 0.4, fill: '#111827' }, g);
  }
  return g;
}

/** Ikon garis Lucide (aset/ikon.json) dengan titik tengah (x, y), sisi `uk` px, garis `tebal` px. */
function ikonL(induk, nama, x, y, uk = 64, warna = '#1d3557', tebal = 3.2) {
  const isi = (window.IKON || {})[nama];
  if (!isi) throw new Error('ikon tidak ada: ' + nama);
  const k = uk / 24;
  const g = el('g', { transform: `translate(${f1(x - uk / 2)} ${f1(y - uk / 2)}) scale(${k.toFixed(4)})`, fill: 'none', stroke: warna,
    'stroke-width': f2(tebal / k), 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }, induk);
  g.innerHTML = isi;
  return g;
}
/** Cakram kertas berikon (pengganti ikonKertas untuk ikon apa saja). */
function cakramIkon(induk, x, y, nama, warna = '#1d3557', r = 56, o = {}) {
  const g = el('g', { filter: 'url(#b2)' }, induk);
  kertas(oval(x, y, r, r, 36), warna, g, { amp: 0.8 });
  ikonL(g, nama, x, y, r * 1.1, o.garis ?? teksDi(warna), o.tebal ?? 3.4);
  g._x = x; g._y = y;
  return g;
}
/** Kartu bernomor dengan ikon di atas dan judul dua baris di bawah (dipakai tujuh wajah korupsi). */
function kartuIkon(induk, x, y, w, hgt, no, nama, judul, warna) {
  const g = el('g', {}, induk);
  const k = el('g', { filter: 'url(#b3)' }, g);
  kertas(kotak(x, y, w, hgt, 10), '#fffdf5', k, { amp: 1 });
  kertas(kotak(x, y, w, 12, 4), warna, k, { amp: 0.4 });
  kertas(oval(x + 34, y + 40, 22, 22, 20), warna, k, { amp: 0.4 });
  teks(k, x + 34, y + 51, String(no), { bebas: true, ukuran: 32, warna: teksDi(warna), jangkar: 'middle' });
  ikonL(k, nama, x + w / 2, y + 96, 74, warna, 3.6);
  const opsi = { bebas: true, ukuran: 34, spasi: 1 };
  let baris = bungkus(judul.toUpperCase(), w - 26, opsi), uk = 34;
  while (baris.length > 3 && uk > 22) { uk -= 2; baris = bungkus(judul.toUpperCase(), w - 26, { ...opsi, ukuran: uk }); }
  baris.forEach((b, i) => teks(k, x + w / 2, y + 168 + i * uk * 0.98, b, { ...opsi, ukuran: uk, warna: '#1d3557', jangkar: 'middle', muat: w - 20 }));
  g._x = x + w / 2; g._y = y + hgt / 2;
  return g;
}

/** Pindahkan grup ber-asal-(0,0) ke (x, y) di dalam pembungkus, supaya lenting()/hidup() tetap berporos di (x, y). */
function taruh(g, x, y) {
  const w = el('g', {}, g.parentNode);
  g.parentNode.insertBefore(w, g);
  w.appendChild(g);
  atur(g, `translate(${f1(x)} ${f1(y)})`);
  w._x = x; w._y = y;
  return w;
}
