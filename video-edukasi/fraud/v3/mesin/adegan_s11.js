// ═══════════════════════════════════════════════════════════════════════════
// PENUTUP · Tiga pelajaran
// A. geladak fajar: lonceng berdentang, Si Tikus kabur terjun ke laut
// B. dermaga pagi: tiga pelajaran + Perbup Aceh Barat 6/2025 toleransi nol
// C. pulang: logo resmi, slogan, hak cipta, kredit foto
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s11 = (akar, info) => {
  const L = {
    huh: B('Huh! Kalau lonceng'), bawa: B('Jadi, apa yang kita bawa'), p1: B('Pertama. Kecurangan'), p2: B('Kedua. Diam'), p3: B('Ketiga. Laporkan'),
    perbup: B('Aceh Barat telah memiliki'), nol: B('Tapi toleransi nol'), disusun: B('Video ini disusun'), laut: B('Laut tidak selalu tenang'),
    slogan: B('MR Kabar. // Risiko'.replace(' // ', ' ')), hak: B('Copyright ©'),
  };
  const tB = L.bawa.start - 0.7, tC = L.disusun.start - 0.5;

  // ══ A. GELADAK FAJAR ══════════════════════════════════════════════════
  const gA = el('g', {}, akar);
  const pa = panggungGeladak(gA, { langit: 'Sore', papan: false, tiangX: -200, kuat: 0.05 });
  const a4 = pa.lp[4];
  const lonceng = loncengKapal(a4, 520, 330, 1.15, { tali: 330, lantai: 760 });
  const syahA = boneka('syahbandar', a4, { x: 180, y: 930 });
  const ardiA = boneka('ardi', a4, { x: 340, y: 930 });
  const gadisA = boneka('gadis', a4, { x: 610, y: 930 });
  const tikus = siTikus(a4);
  const karung = el('g', { filter: 'url(#bt)' }, a4);
  kertas([[-30, 0], [30, 0], [36, -50], [16, -70], [-16, -70], [-36, -50]], '#b08c5a', karung, { amp: 0.6 });
  kertas(kotak(-14, -76, 28, 10, 3), '#6b4226', karung, { amp: 0.2 });
  const percik = Array.from({ length: 10 }, () => kertas(oval(0, 0, 8, 12, 10), '#bfe8fa', a4, { amp: 0.3 }));

  // ══ B. TIGA PELAJARAN ═════════════════════════════════════════════════
  const gB = el('g', {}, akar);
  const pb = panggungDermaga(gB, { langit: 'Pagi', kapalX: 2350, kantorX: -360, mx: 1700, my: 200 });
  const b5 = pb.lp[5];
  const syah = boneka('syahbandar', b5, { x: 150, y: 742 });
  const ardi = boneka('ardi', b5, { x: 320, y: 742 });
  const gadis = boneka('gadis', b5, { x: 490, y: 742 });
  const mercu = boneka('mercusuar', b5, { x: 660, y: 742 });
  const PEL = [['PELAJARAN 1', 'KESEMPATAN DITUTUP', 'Pengawasan dan keberanian bicara menutup kesempatan.', '#c1121f'],
    ['PELAJARAN 2', 'DIAM TIDAK NETRAL', 'Diam adalah kesempatan terbesar bagi kecurangan.', '#2a9d8f'],
    ['PELAJARAN 3', 'FAKTA, BUKAN PRASANGKA', 'Dengan iktikad baik, dan dengan hati-hati.', '#1f4ea3']];
  el('path', { d: 'M790 116 Q1330 170 1870 116', stroke: '#7a5230', 'stroke-width': 4, fill: 'none' }, b5);
  const kartuP = PEL.map(([no, kata, isi, w], i) => {
    const g = el('g', {}, b5);
    const x = 800 + i * 355, y = 150 + (i === 1 ? 12 : 0);
    const kk = el('g', { filter: 'url(#b3)' }, g);
    kertas(kotak(x, y, 330, 400, 8), '#fffdf5', kk, { amp: 1 });
    kertas(kotak(x, y, 330, 72, 8), w, kk, { amp: 0.6 });
    teks(kk, x + 165, y + 50, no, { bebas: true, ukuran: 42, warna: '#fdf6e3', jangkar: 'middle', spasi: 2 });
    teksBaris(kk, x + 165, y + 150, kata, { bebas: true, ukuran: 58, warna: w, jangkar: 'middle', lebar: 290, jarak: 56 });
    teksBaris(kk, x + 165, y + 285, isi, { ukuran: 28, tebal: 700, warna: '#1d3557', jangkar: 'middle', lebar: 286, jarak: 34 });
    el('rect', { x: x + 157, y: y - 20, width: 16, height: 36, rx: 4, fill: '#c9a46c' }, g);
    g._x = x + 165; g._y = y;
    return g;
  });
  const perbup = el('g', {}, b5);
  const pk = el('g', { filter: 'url(#b3)' }, perbup);
  kertas(kotak(840, 150, 560, 420, 8), '#fffdf7', pk, { amp: 1 });
  kertas(kotak(840, 150, 560, 16), '#1d3557', pk, { amp: 0.3 });
  teksBaris(pk, 1120, 232, 'PERATURAN BUPATI ACEH BARAT NOMOR 6 TAHUN 2025', { bebas: true, ukuran: 48, warna: '#1d3557', jangkar: 'middle', lebar: 500, jarak: 48 });
  teks(pk, 1120, 350, 'tentang Pengendalian Kecurangan', { ukuran: 30, tebal: 800, warna: '#475569', jangkar: 'middle', muat: 500 });
  perbup._x = 1120; perbup._y = 360;
  const stNol = stempel(b5, 1120, 470, 'TOLERANSI NOL', { ukuran: 70 });
  const LINGKUP = ['Perangkat daerah', 'BUMD', 'BLUD', 'Pemerintahan gampong'];
  const lingkup = LINGKUP.map((isi, i) => { const g = taruh(pitaKata(b5, isi, { lebar: 260, ukuran: 28, warna: '#d8f3dc' }), 1600, 200 + i * 100); return g; });
  const mata = el('g', {}, b5);
  cakramIkon(mata, 1120, 330, 'bell-ring', '#c1121f', 110);
  taruh(pitaKata(mata, 'Bermakna bila yang melihat tidak memilih diam', { lebar: 520, ukuran: 34, warna: '#fde68a' }), 1120, 520);
  mata._x = 1120; mata._y = 400;

  // ══ C. PULANG ══════════════════════════════════════════════════════════
  const gC = el('g', {}, akar);
  const lc = [0, 0.1, 0.4, 0.8, 1].map((v) => lapisan(gC, v));
  langit(lc[0], 'Senja');
  const mtC = matahari(lc[1], 960, 620, { warna: '#f97316', dalam: '#fb923c', sinar: '#fdba74' });
  const ltC = laut(gC, { lapis: [lc[2], lc[3], lc[4]], warna: ['#5b6fa8', '#43578f', '#2c3e70'], buih: ['#f6c49a', '#e8a678'], y: [660, 740, 990] });
  const kapalC = kapalAwak(lc[3], { s: 0.42, nama: 'ACEH BARAT' });
  const ui = lapisan(gC, 0);
  const logo = el('g', { filter: 'url(#b3)' }, ui);
  kertas(oval(960, 280, 180, 180, 60), '#fffdf5', logo, { amp: 1.6 });
  el('image', { href: 'aset/img/MRKabar-lengkap.png', x: 810, y: 140, width: 300, height: 279 }, logo);
  logo._x = 960; logo._y = 280;
  const pita = el('g', { filter: 'url(#b3)' }, ui);
  kertas([[480, 520], [430, 552], [480, 584], [520, 584], [520, 520]], '#7f0f17', pita, { amp: 0.8 });
  kertas([[1440, 520], [1490, 552], [1440, 584], [1400, 584], [1400, 520]], '#7f0f17', pita, { amp: 0.8 });
  kertas(kotak(500, 506, 920, 72, 4), '#c1121f', pita, { amp: 1 });
  teks(pita, 960, 558, 'RISIKO TERKABAR, DAERAH TERJAGA', { bebas: true, ukuran: 54, warna: '#fdf6e3', jangkar: 'middle', spasi: 3, muat: 880 });
  pita._x = 960; pita._y = 542;
  const lembaga = el('g', {}, ui);
  teks(lembaga, 960, 660, 'Disusun Inspektorat Kabupaten Aceh Barat', { ukuran: 36, tebal: 800, warna: '#fdf6e3', jangkar: 'middle', attr: { stroke: '#1d3557', 'stroke-width': 5, 'paint-order': 'stroke' } });
  teks(lembaga, 960, 710, 'bahan edukasi pencegahan kecurangan', { ukuran: 28, tebal: 700, warna: '#fdf6e3', jangkar: 'middle', attr: { stroke: '#1d3557', 'stroke-width': 4, 'paint-order': 'stroke' } });
  const hak = el('g', { filter: 'url(#b2)' }, ui);
  kertas(kotak(240, 790, 1440, 70, 8), '#0b2a3f', hak, { amp: 1 });
  teks(hak, 960, 836, 'Copyright © 2026, System Architecture & Development by Nurhikmat Muhammad, Inspektorat Aceh Barat.', { ukuran: 26, tebal: 700, warna: '#fdf6e3', jangkar: 'middle', muat: 1390 });
  hak._x = 960; hak._y = 825;
  const kredit = el('g', {}, ui);
  el('rect', { x: 0, y: 0, width: 1920, height: 1080, fill: '#0b2a3f', opacity: 0.96 }, kredit);
  teks(kredit, 960, 150, 'KREDIT', { bebas: true, ukuran: 74, warna: '#f2b45a', jangkar: 'middle', spasi: 6 });
  teks(kredit, 960, 214, 'Foto asli dari Wikimedia Commons, dipakai sesuai lisensinya:', { ukuran: 28, tebal: 700, warna: '#fdf6e3', jangkar: 'middle' });
  const DIPAKAI = ['badai_laut', 'pantai_meulaboh', 'perahu_usaid', 'perahu_aceh'];
  const K = window.KREDIT || {};
  DIPAKAI.forEach((k, i) => {
    const c = K[k] || {};
    const y = 300 + i * 84;
    teks(kredit, 960, y, (c.judul || k).replace(/\.jpg$/i, ''), { ukuran: 26, tebal: 800, warna: '#fdf6e3', jangkar: 'middle', muat: 1500 });
    teks(kredit, 960, y + 32, `${c.pembuat || ''} · ${c.lisensi || ''}`, { ukuran: 22, tebal: 600, warna: '#9fb6cc', jangkar: 'middle', muat: 1500 });
  });
  teks(kredit, 960, 700, 'Ikon garis Lucide (lisensi ISC) · huruf Bebas Neue, Plus Jakarta Sans, JetBrains Mono (SIL OFL)', { ukuran: 24, tebal: 700, warna: '#fdf6e3', jangkar: 'middle', muat: 1600 });
  teks(kredit, 960, 744, 'Animasi paper cut, musik, dan efek suara orisinal · suara tokoh sintetis', { ukuran: 24, tebal: 700, warna: '#fdf6e3', jangkar: 'middle', muat: 1600 });
  teks(kredit, 960, 830, 'MR Kabar · Manajemen Risiko Kabupaten Aceh Barat', { bebas: true, ukuran: 48, warna: '#f2b45a', jangkar: 'middle', spasi: 2 });

  // ── waktu
  const tLompat = L.huh.end + 0.25;
  const tP = [L.p1.start, L.p2.start, L.p3.start], tPerbup = L.perbup.start + 0.2, tNol = W(L.perbup, 'toleransi'), tLingkup = W(L.perbup, 'Berlaku');
  const tMata = L.nol.start + 0.1, tLogo = L.disusun.start + 0.2, tPita = W(L.slogan, 'Risiko'), tHak = L.hak.start, tKredit = L.hak.end + 0.8;
  for (let k = 0; k < 3; k++) bunyi(info.isi - 0.9 + k * 0.85, 'lonceng_besar', 0.45);
  bunyi(L.huh.start - 0.1, 'cicit', 0.6); bunyi(tLompat + 0.2, 'whoosh', 0.4); bunyi(tLompat + 0.9, 'percik', 0.8);
  bunyi(tB, 'whoosh', 0.6); tP.forEach((x) => bunyi(x, 'kertas', 0.5));
  bunyi(tPerbup, 'kertas', 0.6); bunyi(tNol, 'stempel', 0.85); [0, 1, 2, 3].forEach((i) => bunyi(tLingkup + 0.3 + i * 0.7, 'pop', 0.4));
  bunyi(tMata, 'lonceng_besar', 0.5);
  bunyi(tC, 'whoosh', 0.6); bunyi(tLogo, 'stempel', 0.6); bunyi(tPita, 'kibar', 0.5); bunyi(tHak, 'pop', 0.4); bunyi(tKredit, 'kertas', 0.5);
  bunyi(W(L.laut, 'lonceng'), 'lonceng_besar', 0.4);
  suasana(info.start, { ombak: 0.4, camar: 0.5, angin: 0.15 });
  suasana(info.end, { ombak: 0.3, camar: 0.3, angin: 0.1 });
  musik(info.isi - 1.0, 'kemenangan');
  musik(tB + 1.5, 'cerita', { lanjut: true });
  musik(tC, 'kemenangan');
  musik(tKredit - 0.5, 'kredit', { lanjut: true });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const gB0 = E.inout(P(t, tB, 0.6)), gC0 = E.inout(P(t, tC, 0.6));
    tampil(gA, t < tB + 0.7); tampil(gB, t >= tB && t < tC + 0.7); tampil(gC, t >= tC);
    atur(gA, `translate(${f1(-gB0 * 1920)} 0)`); atur(gB, `translate(${f1((1 - gB0) * 1920 - gC0 * 1920)} 0)`); atur(gC, `translate(${f1((1 - gC0) * 1920)} 0)`);
    if (t < tB + 0.7) {
      pa.perbarui(t, kunciKamera(t, [[info.start, bidik(960, 560, 1.0)], [L.huh.start, bidik(1100, 560, 1.06)], [tB, bidik(1200, 560, 1.06)]]));
      lonceng.perbarui(tq, clamp(1 - P(tq, info.isi + 1.2, 1.2)) * 0.9);
      // Si Tikus di pagar kanan, lalu terjun
      const u = P(tq, tLompat, 0.9);
      const x = lerp(1380, 2050, u), y = 812 - Math.sin(Math.PI * u) * 260 + u * u * 300;
      tampil(tikus.akar, tq < tLompat + 1.0);
      tampil(karung, tq < tLompat + 1.0);
      gerakTikus(tikus, t, { x, y, s: 1.0, hadap: tq < tLompat ? -1 : 1, rasa: tq < tLompat ? undefined : 'kaget', takut: tq >= tLompat ? 0.6 : 0, tanpaBor: false });
      atur(karung, `translate(${f1(x + (tq < tLompat ? 60 : -60))} ${f1(y - 10)}) rotate(${f1(u * 90)})`);
      percik.forEach((g, i) => { const v = P(tq, tLompat + 0.9, 0.8); tampil(g, v > 0 && v < 1); atur(g, `translate(${f1(2050 + (i - 4.5) * 18 + v * (i - 4.5) * 20)} ${f1(900 - Math.sin(Math.PI * v) * (80 + (i % 3) * 30))})`); });
      gerakBoneka(syahA, t, { lihat: 1400 });
      gerakBoneka(ardiA, t, { lihat: 1400, kanan: tq > L.huh.start && tq < tLompat + 1 ? -110 : undefined });
      gerakBoneka(gadisA, t, { x: 640, lihat: 1400, kanan: tq < L.huh.start ? -150 + Math.sin(tq * 7.5) * 14 : undefined });
    }
    if (t >= tB && t < tC + 0.7) {
      pb.perbarui(t, kunciKamera(t, [[tB, bidik(1060, 470, 1.0)], [L.bawa.end, bidik(1060, 470, 1.0)], [tP[0] - 0.2, bidik(1330, 400, 1.12)], [L.p3.end, bidik(1330, 400, 1.12)], [tPerbup, bidik(1300, 400, 1.12)], [tC, bidik(1300, 400, 1.12)]]));
      const h1 = tPerbup - 0.3;
      kartuP.forEach((g, i) => { if (tq < h1) { tampil(g, tq >= tP[i]); ayunLabel(g, tq, tP[i], l, i); } else tampil(g, false); });
      lenting(perbup, tq, tPerbup, tMata - 0.3, l, 1);
      aturStempel(stNol, tq, tNol, -6); tampil(stNol, tq >= tNol && tq < tMata - 0.3);
      lingkup.forEach((g, i) => lenting(g, tq, tLingkup + 0.3 + i * 0.7, tMata - 0.3, l, 2 + i));
      lenting(mata, tq, tMata, 1e9, l, 8);
      const lihat = tq > tP[0] - 0.2 ? 1330 : undefined;
      gerakBoneka(syah, t, { lihat });
      gerakBoneka(ardi, t, { lihat });
      gerakBoneka(gadis, t, { lihat: tq < L.bawa.end ? 150 : lihat });
      gerakBoneka(mercu, t, { lihat, kiri: 40 });
    }
    if (t >= tC) {
      kamera(lc, { x: 0, y: 0, z: 1 });
      mtC.perbarui(tq, l);
      ltC.perbarui(tq, 0.05);
      const kx = 260 + (tq - tC) * 24;
      atur(kapalC, `translate(${f1(kx)} ${f1(ltC.fTengah(kx, tq, 0.05) + 14)}) rotate(${f2(Math.sin(tq * 1.4) * 1.5)})`);
      atur(kapalC.bendera, kibar(tq, -2, 0, 3, 12));
      lenting(logo, tq, tLogo, 1e9, l, 50);
      lenting(pita, tq, tPita, 1e9, l, 51);
      tampil(lembaga, tq >= L.disusun.start + 0.3);
      lenting(hak, tq, tHak, 1e9, l, 52);
      const uK = P(tq, tKredit, 0.6);
      tampil(kredit, uK > 0);
      kredit.setAttribute('opacity', f2(uK));
    }
  };
};
