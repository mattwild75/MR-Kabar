// ═══════════════════════════════════════════════════════════════════════════
// FILM: pengatur adegan, kartu babak, adegan sementara (animatik), lembar tokoh.
// Adegan didaftarkan di ADEGAN[id] = (akar, info) => (t) => { ... }.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN = window.ADEGAN || {};
const KILAT = document.getElementById('kilat');
window.kilat = (v) => { KILAT.style.opacity = clamp(v).toFixed(2); };

// ── adegan sementara: dermaga + tokoh yang bicara + pita kalimat ─────────
function adeganSementara(akar, info) {
  const lap = [lapisan(akar, 0), lapisan(akar, 0.1), lapisan(akar, 0.3), lapisan(akar, 0.6), lapisan(akar, 1), lapisan(akar, 1.12)];
  langit(lap[0], 'Siang');
  const mt = matahari(lap[1], 1500, 200);
  kotaMeulaboh(lap[2]);
  const lt = laut(akar, { lapis: [lap[2], lap[3], lap[5]] });
  dermaga(lap[4], -300, 2300);
  const awak = ['ardi', 'gadis', 'syahbandar'].map((n, i) => boneka(n, lap[4], { x: 560 + i * 230, y: 742 }));
  const tamu = {};
  for (const n of ['mercusuar', 'udin']) tamu[n] = boneka(n, lap[4], { x: 1360, y: 742 });
  const bdi = siBadai(lap[1]);
  const pita = el('g', { filter: 'url(#b3)' }, lap[5]);
  kertas(kotak(220, 900, 1480, 120, 6), '#fffdf5', pita, { amp: 1 });
  const baris = [0, 1].map((k) => teks(pita, 960, 950 + k * 44, '', { ukuran: 32, tebal: 700, jangkar: 'middle' }));
  const judul = el('g', { filter: 'url(#b2)' }, lap[5]);
  kertas(kotak(60, 50, 700, 70, 4), '#1d3557', judul, { amp: 1 });
  teks(judul, 90, 98, info.judul.toUpperCase(), { bebas: true, ukuran: 40, warna: '#f2c46b', spasi: 2 });
  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    kamera(lap, { x: 0, y: 0, z: 1 });
    mt.perbarui(tq, l);
    lt.perbarui(tq, 0);
    awak.forEach((b) => gerakBoneka(b, t));
    for (const [n, b] of Object.entries(tamu)) { const ada = kalimatPada(n, tq, 0.6); tampil(b.akar, !!ada); if (ada) gerakBoneka(b, t, { x: 1360 }); }
    const kb = kalimatPada('badai', tq, 0.6);
    tampil(bdi.akar, !!kb);
    if (kb) gerakBadai(bdi, t, { x: 1500, y: 240, s: 0.7 });
    const k = kalimatSiapaPun(tq);
    const isi = k ? `${GAYA_NAMA[k.tokoh]}: ${k.display}` : '';
    const kata = isi.split(' ');
    let a = '', b2 = '';
    for (const w of kata) { if ((a + ' ' + w).length < 78 && !b2) a = (a + ' ' + w).trim(); else b2 = (b2 + ' ' + w).trim(); }
    baris[0].textContent = a; baris[1].textContent = b2;
    tampil(pita, !!k);
  };
}
const GAYA_NAMA = { ardi: 'Ardi', gadis: 'Gadis', syahbandar: 'Pak Syahbandar', mercusuar: 'Penjaga Mercusuar', patroli: 'Petugas Patroli', udin: 'Pak Udin', badai: 'Si Badai', tikus: 'Si Tikus Bor' };

// ── kartu babak: lembar kertas laut malam dengan rute lonceng per babak ──
const UI = el('g', { id: 'ui' });
const KARTU = el('g', {}, UI);
const kartuLembar = el('g', { filter: 'url(#b3)' }, KARTU);
kertas(kotak(-40, -40, 2000, 1160, 0), '#0b2a3f', kartuLembar, { amp: 2.4, langkah: 16 });
kertas(kotak(70, 70, 1780, 940, 10), '#12395a', kartuLembar, { amp: 1.6, langkah: 14 });
const kNo = teks(KARTU, 160, 300, '', { bebas: true, ukuran: 76, warna: '#f2b45a', spasi: 6 });
const kJudul = teks(KARTU, 160, 470, '', { bebas: true, ukuran: 170, warna: '#fdf6e3', spasi: 2 });
const kJudul2 = teks(KARTU, 160, 600, '', { bebas: true, ukuran: 140, warna: '#fdf6e3', spasi: 2 });
const kSasaran = el('g', {}, KARTU);
const kSasaranBg = kertas(kotak(160, 520, 440, 58, 26), '#c1121f', kSasaran, { amp: 0.8 });
const kSasaranT = teks(kSasaran, 380, 560, '', { ukuran: 26, tebal: 800, warna: '#fdf6e3', jangkar: 'middle', spasi: 3 });
const NR = TL.scenes.length;
const RUTE = Array.from({ length: NR }, (_, i) => [220 + i * (1480 / (NR - 1)), 830 + Math.sin(i * 1.3) * 34]);
el('path', { d: 'M' + RUTE.map((p) => p.join(' ')).join(' L'), stroke: '#8fb3dd', 'stroke-width': 5, 'stroke-dasharray': '4 16', 'stroke-linecap': 'round', fill: 'none' }, KARTU);
const kPelampung = RUTE.map(([x, y], i) => {
  const g = el('g', { filter: 'url(#bt)' }, KARTU);
  const akhir = i === 0 || i === NR - 1;
  kertas(oval(x, y, akhir ? 26 : 22, akhir ? 26 : 22, 20), i === 0 ? '#2a9d8f' : i === NR - 1 ? '#f2b45a' : '#c1121f', g, { amp: 0.5 });
  if (akhir) ikonL(g, i === 0 ? 'anchor' : 'bell-ring', x, y, 28, '#fdf6e3', 3);
  else teks(g, x, y + 9, String(i), { bebas: true, ukuran: 26, warna: '#fdf6e3', jangkar: 'middle' });
  return g;
});
teks(KARTU, RUTE[0][0], RUTE[0][1] + 66, 'DERMAGA', { bebas: true, ukuran: 26, warna: '#8fb3dd', jangkar: 'middle', spasi: 2 });
teks(KARTU, RUTE[NR - 1][0], RUTE[NR - 1][1] + 66, 'PULANG', { bebas: true, ukuran: 26, warna: '#8fb3dd', jangkar: 'middle', spasi: 2 });
const kKapal = el('g', { filter: 'url(#b2)' }, KARTU);
kertas([[-46, -10], [50, -10], [36, 12], [-36, 12]], '#fdf6e3', kKapal, { amp: 0.5 });
kertas([[-2, -66], [34, -16], [-2, -14]], '#f2b45a', kKapal, { amp: 0.5 });
kertas(kotak(-4, -70, 4, 60), '#fdf6e3', kKapal, { amp: 0.2 });
const SASARAN = { Semua: 'BUNYIKAN LONCENG' };
function perbaruiKartu(t) {
  const s = TL.scenes.find((x) => x.kartu && t >= x.kartu.start && t <= x.kartu.end);
  tampil(KARTU, !!s);
  if (!s) return;
  const tq = tStop(t), l = langkahDari(t);
  const u = t - s.kartu.start, d = s.kartu.end - s.kartu.start;
  const masuk = E.out(P(u, 0, 0.45)), keluar = E.in(P(u, d - 0.42, 0.42));
  const x = (1 - masuk) * 2100 - keluar * 2100;
  atur(KARTU, `translate(${f1(x)} 0) rotate(${f2((1 - masuk) * 4 - keluar * 4)} 960 540)`);
  const [no, ...sisa] = s.judul.split(' · ');
  kNo.textContent = no.toUpperCase();
  // Judul wajib muat di kartu (lebar isi 1640): yang terlalu panjang dipecah dua baris.
  const judul = (sisa.join(' · ') || no).toUpperCase();
  let uk = 170, baris = [judul];
  if (lebarBebas(judul, uk, 2) > 1640) {
    uk = 140;
    baris = bungkus(judul, 1640, { bebas: true, ukuran: uk, spasi: 2 });
    while (baris.length > 2 && uk > 90) { uk -= 8; baris = bungkus(judul, 1640, { bebas: true, ukuran: uk, spasi: 2 }); }
  }
  const dua = baris.length > 1;
  kJudul.textContent = baris[0];
  kJudul2.textContent = dua ? baris.slice(1).join(' ') : '';
  for (const k of [kJudul, kJudul2]) k.setAttribute('font-size', uk);
  kJudul.setAttribute('y', dua ? 430 : 470);
  kJudul2.setAttribute('y', f1(430 + uk * 0.95));
  atur(kSasaran, `translate(0 ${dua ? f1(uk * 0.95 - 40) : 0})`);
  kSasaranT.textContent = SASARAN[s.sasaran] || '';
  const n = TL.scenes.indexOf(s);                 // s2 -> 1 ... s11 -> 10
  const a = RUTE[Math.max(0, n - 1)], b = RUTE[Math.min(NR - 1, n)];
  const v = E.inout(P(u, 0.6, 1.6));
  const kx = lerp(a[0], b[0], v), ky = lerp(a[1], b[1], v) - 18 + Math.sin(tq * 5) * 3;
  atur(kKapal, `translate(${f1(kx)} ${f1(ky)}) rotate(${f2(Math.sin(tq * 4) * 4)})`);
  kPelampung.forEach((g, i) => atur(g, i === n && v > 0.95 ? `translate(0 ${f1(-Math.abs(Math.sin(tq * 6)) * 6)})` : ''));
  for (const [g, i] of [[kNo, 0], [kJudul, 1], [kJudul2, 2]]) atur(g, getar(500 + i, l, 960, 400, 0.8));
}

// ── kartu ingat: catatan inti di akhir babak 1-10 ─────────────────────────
const KARTU_INGAT = {
  s2: 'Tanpa niat: Kejadian Risiko (wajib nama). Ada niat: Dugaan Kecurangan (boleh tanpa nama).',
  s3: 'Segitiga kecurangan: tekanan · kesempatan · rasionalisasi. Yang bisa ditutup: KESEMPATAN.',
  s4: 'Tujuh bentuk korupsi tersedia sebagai pilihan di formulir. Gratifikasi: lapor KPK paling lambat 30 hari kerja.',
  s5: 'Satu tanda belum tentu kecurangan. Tanda yang Anda saksikan sendiri, layak dilaporkan.',
  s6: 'Diam itu mahal: 43 persen kecurangan terungkap karena ada yang melapor (ACFE 2026).',
  s7: 'Fakta, bukan kesimpulan: apa · di mana · kapan · siapa · bagaimana. Jangan menyelidiki, memviralkan, atau mengarang.',
  s8: 'Pindai QR Lapor → Dugaan Kecurangan → pilih identitas → ceritakan → catat nomor tiket & kode akses.',
  s9: 'Nama anonim dibuang server · metadata foto dibersihkan, PDF tidak · kode akses tak bisa dipulihkan.',
  s10: 'Baru → Diverifikasi → Ditindaklanjuti → Selesai. Pantau dan jawab lewat Cek Status Laporan.',
};
const INGAT = el('g', { filter: 'url(#b3)' }, UI);
const ingatKertas = kertas(kotak(150, 812, 1620, 200, 10), '#fffdf5', INGAT, { amp: 1.4, langkah: 12 });
kertas(kotak(150, 812, 26, 200), '#c1121f', INGAT, { amp: 0.5 });
teks(INGAT, 210, 870, 'KARTU INGAT', { bebas: true, ukuran: 44, warna: '#e63946', spasi: 3 });
const ingatBaris = [0, 1].map((k) => teks(INGAT, 210, 930 + k * 50, '', { ukuran: 38, tebal: 800, warna: '#1d3557' }));
const ingatPaku = paku(INGAT, 960, 820);
for (const s of TL.scenes) if (s.ingat) bunyi(s.ingat.start, 'ping', 0.45);
function perbaruiIngat(t) {
  const s = TL.scenes.find((x) => x.ingat && t >= x.ingat.start && t <= x.ingat.end + 0.3);
  tampil(INGAT, !!s);
  if (!s) return;
  const l = langkahDari(t);
  const u = E.back(P(t, s.ingat.start, 0.35)) * (1 - E.in(P(t, s.ingat.end - 0.05, 0.3)));
  atur(INGAT, `translate(960 912) scale(${f2(u)}) rotate(${f2(-1.2 + Math.sin(l * 0.9) * 0.4)}) translate(-960 -912)`);
  // Isi wajib muat di kartu (lebar isi 1520, dua baris): huruf dikecilkan bila perlu.
  const isi = KARTU_INGAT[s.id] || '';
  let uk = 38, baris = bungkus(isi, 1520, { ukuran: uk, tebal: 800 });
  while (baris.length > 2 && uk > 26) { uk -= 2; baris = bungkus(isi, 1520, { ukuran: uk, tebal: 800 }); }
  ingatBaris.forEach((g, i) => { g.textContent = baris[i] || ''; g.setAttribute('font-size', uk); });
}

// ── lembar tokoh (pemeriksaan rupa) ────────────────────────────────────────
function lembarTokoh() {
  const g = el('g', {});
  el('rect', { x: 0, y: 0, width: 1920, height: 1080, fill: '#f3ecdc' }, g);
  teks(g, 60, 92, 'LEMBAR TOKOH', { bebas: true, ukuran: 74, warna: '#1d3557', spasi: 3 });
  teks(g, 60, 132, 'Bunyikan Lonceng · video edukasi lapor dugaan kecurangan MR Kabar v3 · gaya paper cut', { ukuran: 24, tebal: 600, warna: '#5b6474' });
  el('image', { href: 'aset/img/MRKabar-lengkap.png', x: 1700, y: 26, width: 160, height: 149 }, g);
  const daftar = [['ardi', 'Ardi', 'awak muda'], ['gadis', 'Gadis', 'awak muda · teliti'], ['syahbandar', 'Pak Syahbandar', 'pembimbing'],
    ['mercusuar', 'Penjaga Mercusuar', 'Inspektorat · penindaklanjut'], ['udin', 'Pak Udin', 'pelapor lewat QR']];
  const bon = daftar.map(([n, nama, peran], i) => {
    const x = 150 + i * 230;
    kertas(kotak(x - 105, 610, 210, 92, 6), '#fffdf5', g, { amp: 0.8, attr: { filter: 'url(#b2)' } });
    teks(g, x, 648, nama, { ukuran: 22, tebal: 800, jangkar: 'middle', muat: 196 });
    teks(g, x, 678, peran, { ukuran: 17, tebal: 600, warna: '#5b6474', jangkar: 'middle', muat: 196 });
    return boneka(n, g, { x, y: 596, s: 1.12 });
  });
  const tikus = siTikus(g);
  kertas(kotak(1300, 610, 230, 92, 6), '#fffdf5', g, { amp: 0.8, attr: { filter: 'url(#b2)' } });
  teks(g, 1415, 648, 'Si Tikus Bor', { ukuran: 22, tebal: 800, jangkar: 'middle' });
  teks(g, 1415, 678, 'kecurangan (simbol)', { ukuran: 17, tebal: 600, warna: '#5b6474', jangkar: 'middle' });
  const badai = siBadai(g);
  kertas(kotak(1610, 610, 230, 92, 6), '#fffdf5', g, { amp: 0.8, attr: { filter: 'url(#b2)' } });
  teks(g, 1725, 648, 'Si Badai', { ukuran: 22, tebal: 800, jangkar: 'middle' });
  teks(g, 1725, 678, 'risiko (tanpa niat)', { ukuran: 17, tebal: 600, warna: '#5b6474', jangkar: 'middle' });
  const lonceng = loncengKapal(g, 300, 790, 0.95);
  teks(g, 300, 1060, 'Lonceng kapal = laporan', { ukuran: 22, tebal: 800, jangkar: 'middle' });
  const tiket = kartuTiket(g, 620, 760, { lebar: 520 });
  const ponsel = ponselLapor(g, 1250, 735, 300, ['p-kecurangan'], { tinggi: 300 });
  return () => {
    const t = 3.3;
    bon.forEach((b, i) => gerakBoneka(b, t, { lihat: b.x + (i < 3 ? 200 : -200), senyum: 1, kiri: 12, kanan: -12, simak: false, gestur: false }));
    gerakTikus(tikus, 1.2, { x: 1380, y: 590, s: 1.25, bor: 1 });
    gerakBadai(badai, 0.4, { x: 1725, y: 400, s: 0.55 });
    lonceng.perbarui(0.2, 1);
    ponsel.atur({ layar: 'p-kecurangan', gulir: 120, sorot: 'tab_kecurangan' });
  };
}

// ═══════════════════════════════════════════════════════════════════════════
if (window.MODE === 'lembar') {
  const f = lembarTokoh();
  window.setVideoTime = () => f();
  tampil(KARTU, false);
  tampil(INGAT, false);
} else {
  const AKAR = el('g', { id: 'adegan' });
  SVG.insertBefore(AKAR, UI);
  const DAFTAR = TL.scenes.map((s) => {
    const g = el('g', { id: 'a_' + s.id }, AKAR);
    const f = (window.ADEGAN[s.id] || adeganSementara)(g, s);
    tampil(g, false);
    return { s, g, f };
  });
  window.setVideoTime = function (t) {
    let i = DAFTAR.findIndex((d) => t >= d.s.start && t < d.s.end);
    if (i < 0) i = DAFTAR.length - 1;
    let aktif = DAFTAR[i];
    if (aktif.s.kartu && t < aktif.s.kartu.start + 0.45 && i > 0) aktif = DAFTAR[i - 1];
    for (const d of DAFTAR) tampil(d.g, d === aktif);
    window.kilat(0);
    aktif.f(t);
    perbaruiKartu(t);
    perbaruiIngat(t);
  };
}

// ── butir kertas (tekstur serat, sekali saja) ─────────────────────────────
(() => {
  const c = document.getElementById('butir'), g = c.getContext('2d');
  const d = g.createImageData(960, 540), r = acak(4242);
  for (let i = 0; i < d.data.length; i += 4) {
    const v = 225 + r() * 30 - (r() < 0.02 ? 40 : 0);
    d.data[i] = v; d.data[i + 1] = v - 3; d.data[i + 2] = v - 10; d.data[i + 3] = 255;
  }
  g.putImageData(d, 0, 0);
  g.globalAlpha = 0.08; g.strokeStyle = '#7a5a3a';
  for (let k = 0; k < 900; k++) { const x = r() * 960, y = r() * 540, a = r() * Math.PI; g.beginPath(); g.moveTo(x, y); g.lineTo(x + Math.cos(a) * 10, y + Math.sin(a) * 10); g.stroke(); }
})();
window.setVideoTime(0);
