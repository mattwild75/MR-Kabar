// ═══════════════════════════════════════════════════════════════════════════
// PEMBUKA · Laut tenang, kapal bocor
// A. laut tenang, kapal berlayar -> B. turun ke palka: air masuk, Si Badai
// mengintip lewat tingkap, lubang bor, Si Tikus di balik peti -> C. geladak:
// papan RISIKO vs KECURANGAN, awak yang diam, lonceng dibunyikan ->
// D. kartu judul "BUNYIKAN LONCENG" -> E. kembali ke geladak.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN = window.ADEGAN || {};

window.ADEGAN.s1 = (akar, info) => {
  const L = {
    laut: B('Laut setenang kaca'), basah: B('Ardi... kakiku'), badai: B('Hei, jangan lihat aku'), lubang: B('Lubangnya rapi'),
    sst: B('Sssst.'), karam: B('Kapal bisa karam'), tenang: B('Tapi kapal juga bisa'), diam: B('Dan yang lebih berbahaya'),
    nama: B('Di pemerintahan, lubang'), babak: B('Sembilan babak'),
  };
  const tB = L.basah.start - 0.3;                     // turun ke palka
  const tC = L.karam.start - 0.55;                    // naik ke geladak
  const tJudul = L.nama.end + 0.3, tJudulPergi = L.babak.start + 0.4;

  // ════ A. LAUT TENANG ═══════════════════════════════════════════════════
  const gA = el('g', {}, akar);
  const la = [0, 0.1, 0.3, 0.55, 0.8, 1.1].map((v) => lapisan(gA, v));
  langit(la[0], 'Siang');
  const mtA = matahari(la[1], 1540, 170);
  const awanA = [[220, 160, 0.9], [820, 110, 0.8], [1300, 220, 0.7], [2100, 140, 1]].map(([x, y, s]) => awanKertas(la[1], x, y, s));
  kotaMeulaboh(la[2], { y: 600, hijau: ['#a9d39a', '#7bb86f'], masjid: false });
  const ltA = laut(gA, { lapis: [la[3], la[4], la[5]], y: [612, 700, 960] });
  const kapalA = kapalAwak(la[4], { s: 0.95, nama: 'ACEH BARAT' });
  const ardiA = boneka('ardi', kapalA.awak, { x: 30, y: -52, s: 0.45 });
  const gadisA = boneka('gadis', kapalA.awak, { x: 170, y: -52, s: 0.45 });

  // ════ B. PALKA ═════════════════════════════════════════════════════════
  const gB = el('g', {}, akar);
  const pk = panggungPalka(gB, { lubangX: 1330, lubangY: 640, lenteraX: 820, petiX: 1560, gelap: 0.3 });
  const tk = tingkap(pk.dinding, 330, 330, 128);
  const badaiKecil = siBadai(tk.isi);
  const gadisB = boneka('gadis', pk.depan, { x: 700, y: 840 });
  const ardiB = boneka('ardi', pk.depan, { x: 470, y: 840 });
  const tikus = siTikus(pk.depan);
  pk.depan.insertBefore(tikus.akar, pk.barang);       // di balik peti
  const serutan = Array.from({ length: 9 }, (_, i) => { const g = kertas([[0, 0], [12, -3], [10, 4]], '#d9b47a', pk.depan, { amp: 0.3 }); g._i = i; return g; });
  const stDalam = stempel(pk.depan, 1330, 470, 'DIBOR DARI DALAM', { ukuran: 46 });
  const tanya = el('g', {}, pk.depan);
  teks(tanya, 1660, 560, '?', { bebas: true, ukuran: 90, warna: '#f2b45a', jangkar: 'middle', attr: { stroke: '#1d3557', 'stroke-width': 6, 'paint-order': 'stroke' } });
  tanya._x = 1660; tanya._y = 530;

  // ════ C. GELADAK BERLONCENG ════════════════════════════════════════════
  const gC = el('g', {}, akar);
  const lc = [0, 0.1, 0.35, 0.7, 1, 1.1].map((v) => lapisan(gC, v));
  langit(lc[0], 'Siang');
  const mtC = matahari(lc[1], 1650, 150);
  const awanC = [[260, 140, 0.9], [900, 100, 0.8], [1500, 190, 0.7]].map(([x, y, s]) => awanKertas(lc[1], x, y, s));
  const ltC = laut(gC, { lapis: [lc[2], lc[3], lc[3]], y: [560, 620, 700] });
  const dek = el('g', {}, lc[4]);
  kertas([[-900, 690], [2900, 690], [2900, 712], [-900, 712]], '#e9e2cf', dek, { amp: 0.6, attr: { filter: 'url(#b2)' } });
  for (let x = -880; x < 2900; x += 70) kertas(kotak(x, 712, 10, 92), '#e9e2cf', dek, { amp: 0.3 });
  el('rect', { x: -900, y: 800, width: 3800, height: 500, fill: 'url(#papanKayu)' }, dek);
  kertas([[-900, 796], [2900, 796], [2900, 812], [-900, 812]], '#5e3a1f', dek, { amp: 0.8 });
  papanGabus(lc[4], 90, 120, 700, 470);
  const fBadai = fotoCetak(lc[4], 'badai_laut', 120, 150, 300, 230, { ket: 'Badai = risiko', ukuranKet: 20 });
  const kLubang = gambarLambungBor(lc[4], 450, 150, 310, 230);
  const lbRisiko = labelPapan(lc[4], 120, 420, 'RISIKO', 'tanpa niat', { lebar: 290, aksen: '#2a9d8f', ukuran: 40 });
  const lbCurang = labelPapan(lc[4], 460, 420, 'KECURANGAN', 'ada niat', { lebar: 300, aksen: '#c1121f', ukuran: 40 });
  const stCurang = stempel(lc[4], 605, 260, 'KECURANGAN', { ukuran: 42 });
  const lonceng = loncengKapal(lc[4], 1500, 300, 1.25, { tali: 360, lantai: 760 });
  const syah = boneka('syahbandar', lc[4], { x: 930, y: 930 });
  const ardiC = boneka('ardi', lc[4], { x: 1110, y: 930 });
  const gadisC = boneka('gadis', lc[4], { x: 1300, y: 930 });
  // awak yang melihat lalu diam (tanpa wajah, membelakangi)
  const awakDiam = el('g', {}, lc[4]);
  const ad = el('g', { filter: 'url(#b2)' }, awakDiam);
  kertas([[1790, 930], [1798, 770], [1876, 770], [1884, 930]], '#6b7280', ad, { amp: 0.6 });
  kertas(oval(1837, 735, 34, 38, 24), '#9a6b4a', ad, { amp: 0.5 });
  kertas([[1803, 728], [1837, 690], [1871, 728], [1866, 708], [1837, 700], [1808, 708]], '#2a1d17', ad, { amp: 0.4 });
  const titik3 = gelembung(awakDiam, 1800, 680, '. . .', { lebar: 150, ukuran: 40 });
  const stDiam = stempel(awakDiam, 1837, 560, 'DIAM', { ukuran: 50 });

  // ════ D. KARTU JUDUL ═══════════════════════════════════════════════════
  const ui = lapisan(akar, 0);
  const judul = el('g', {}, ui);
  const tirai = el('rect', { x: 0, y: 0, width: 1920, height: 1080, fill: '#0b2a3f', opacity: 0 }, judul);
  const loncengKiri = loncengKapal(judul, 330, 360, 1.0, { gantungan: false });
  const loncengKanan = loncengKapal(judul, 1590, 360, 1.0, { gantungan: false });
  const hurufJudul = [
    ...hurufGuntingan(judul, 'BUNYIKAN', 960, 520, 190, { warna: '#f2b45a', bayang: '#06182a', geser: 8 }),
    ...hurufGuntingan(judul, 'LONCENG', 960, 740, 250, { warna: '#fdf6e3', bayang: '#06182a', geser: 9 }),
  ];
  const logoJ = el('g', { filter: 'url(#b3)' }, judul);
  kertas(oval(960, 190, 110, 110, 50), '#fffdf5', logoJ, { amp: 1.2 });
  el('image', { href: 'aset/img/MRKabar-lengkap.png', x: 868, y: 104, width: 184, height: 171 }, logoJ);
  const pitaJ = el('g', { filter: 'url(#b3)' }, judul);
  kertas([[470, 812], [420, 842], [470, 874], [510, 874], [510, 812]], '#7f0f17', pitaJ, { amp: 0.8 });
  kertas([[1450, 812], [1500, 842], [1450, 874], [1410, 874], [1410, 812]], '#7f0f17', pitaJ, { amp: 0.8 });
  kertas(kotak(490, 800, 940, 66, 4), '#c1121f', pitaJ, { amp: 1 });
  teks(pitaJ, 960, 845, 'VIDEO EDUKASI LAPOR DUGAAN KECURANGAN', { bebas: true, ukuran: 44, warna: '#fdf6e3', jangkar: 'middle', spasi: 3, muat: 900 });

  // ════ ISYARAT BUNYI, SUASANA, MUSIK ═══════════════════════════════════
  const tAir = W(L.basah, 'Air'), tBor = L.sst.start - 0.75, tSembunyi = L.sst.end + 0.15;
  const tTenang = W(L.tenang, 'tenang'), tMelubangi = W(L.tenang, 'melubangi');
  const tAwak = W(L.diam, 'awak'), tDiam = W(L.diam, 'diam');
  const tKecurangan = W(L.nama, 'kecurangan'), tLonceng = W(L.nama, 'Lonceng'), tLaporan = W(L.nama, 'laporan');
  suasana(0, { ombak: 0.35, camar: 0.6, angin: 0.15 });
  suasana(tB, { ombak: 0.35, camar: 0.6, angin: 0.15 });
  suasana(tB + 0.4, { ombak: 0.18, camar: 0, angin: 0 });
  suasana(tC, { ombak: 0.18, camar: 0, angin: 0 });
  suasana(tC + 0.5, { ombak: 0.35, camar: 0.4, angin: 0.15 });
  musik(0, 'laut');
  musik(tB, 'misteri');
  musik(tC, 'cerita');
  musik(tJudul, 'judul');
  musik(L.babak.start, 'dermaga', { lanjut: true });
  bunyi(tB, 'whoosh', 0.5);
  bunyi(tAir - 0.1, 'semprot', 0.8);
  for (let k = 0; k < 12; k++) bunyi(tAir + 0.6 + k * 1.35, 'tetes', 0.35);
  bunyi(L.badai.start - 0.2, 'pop', 0.4);
  bunyi(W(L.lubang, 'rapi'), 'ketuk', 0.6);
  bunyi(W(L.lubang, 'dalam'), 'stempel', 0.7);
  bunyi(tBor, 'bor', 0.75);
  bunyi(L.sst.start + 0.05, 'bisik', 0.35);
  bunyi(tSembunyi, 'cicit', 0.6);
  bunyi(tC, 'whoosh', 0.5);
  bunyi(L.karam.start + 0.2, 'kertas', 0.5);
  bunyi(W(L.karam, 'badai'), 'guruh', 0.3);
  bunyi(tTenang, 'kertas', 0.5);
  bunyi(tMelubangi, 'bor', 0.35);
  bunyi(tDiam, 'stempel', 0.6);
  bunyi(tKecurangan, 'stempel', 0.7);
  for (let k = 0; k < 4; k++) bunyi(tLaporan - 0.1 + k * 0.9, 'lonceng_besar', k ? 0.55 : 0.85);
  bunyi(tJudul + 0.15, 'whoosh', 0.6);
  hurufJudul.forEach((g, i) => bunyi(tJudul + 0.35 + i * 0.06, 'pop', 0.35));
  bunyi(tJudul + 1.55, 'stempel', 0.55);
  bunyi(tJudulPergi, 'whoosh', 0.6);
  for (const x of [1.0, 4.2]) bunyi(x, 'camar', 0.5);

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const turun = E.inout(P(t, tB, 0.65)), naik = E.inout(P(t, tC, 0.65));
    tampil(gA, t < tB + 0.7);
    tampil(gB, t >= tB && t < tC + 0.7);
    tampil(gC, t >= tC);
    atur(gA, `translate(0 ${f1(-turun * 1100)})`);
    atur(gB, `translate(0 ${f1((1 - turun) * 1100 - naik * 1100)})`);
    atur(gC, `translate(0 ${f1((1 - naik) * 1100)})`);

    // ── A
    if (t < tB + 0.7) {
      kamera(la, kunciKamera(t, [[0, { x: 0, y: -30, z: 1 }], [L.laut.end, { x: 40, y: 70, z: 1.32 }]]));
      mtA.perbarui(tq, l);
      awanA.forEach((g, i) => atur(g, `translate(${f1(tq * 10 * (1 + (i % 2)))} 0) ${getar(810 + i, l, g._x, g._y)}`));
      ltA.perbarui(tq, 0);
      const kx = 900 + tq * 14;
      atur(kapalA, `translate(${f1(kx)} ${f1(ltA.fTengah(kx, tq) + 30)}) rotate(${f2(Math.sin(tq * 1.2) * 1.2)})`);
      atur(kapalA.bendera, kibar(tq, -2, 0, 3, 1));
      gerakBoneka(ardiA, t, { x: 30, y: -52, s: 0.45, kanan: kalimatPada('ardi', tq) ? -140 + Math.sin(tq * 6) * 8 : undefined, lihat: 400 });
      gerakBoneka(gadisA, t, { x: 170, y: -52, s: 0.45, lihat: 0 });
    }
    // ── B
    if (t >= tB && t < tC + 0.7) {
      const kB = kunciKamera(t, [[tB, { x: -60, y: 30, z: 1.04 }], [L.badai.start - 0.3, { x: -460, y: -150, z: 1.28 }], [L.badai.end + 0.2, { x: -460, y: -150, z: 1.28 }],
        [L.lubang.start + 0.4, { x: 290, y: 90, z: 1.42 }], [L.sst.start - 0.6, { x: 520, y: 40, z: 1.32 }], [tC, { x: 400, y: 40, z: 1.25 }]]);
      const level = 0.12 + 0.14 * P(t, tAir, tC - tAir);
      const deras = 0.35 + 0.55 * P(t, tAir, 0.6);
      pk.perbarui(t, kB, level, t >= tAir - 0.05 ? deras : 0);
      // Si Badai di tingkap
      const uBd = hidup(tq, L.badai.start - 0.25, L.badai.end + 0.3, 0.4, 0.4);
      tampil(badaiKecil.akar, uBd > 0.01);
      if (uBd > 0.01) gerakBadai(badaiKecil, t, { x: 330 + 30, y: 330 + (1 - uBd) * 220 - 10, s: 0.36, lihat: 0.6, kilat: false, miring: -8 });
      // serutan kayu di bawah lubang
      serutan.forEach((g) => { const i = g._i; tampil(g, t >= tAir); atur(g, `translate(${f1(pk.hx - 70 + i * 17)} ${f1(812 - (i % 3) * 3)}) rotate(${(i * 47) % 180})`); });
      aturStempel(stDalam, tq, W(L.lubang, 'dalam'), -6);
      tampil(stDalam, tq >= W(L.lubang, 'dalam') && tq < tC);
      // Ardi berjalan ke lubang, Gadis menunjuk kaki
      const jalan = E.inout(P(tq, L.lubang.start - 0.5, 1.2));
      const xA = lerp(470, 1110, jalan);
      gerakBoneka(ardiB, t, { x: xA, lompat: jalan > 0 && jalan < 1 ? 1 : 0, angguk: tq > L.lubang.start + 0.6 ? 10 : 0, kanan: tq > W(L.lubang, 'dibor') - 0.2 && tq < L.lubang.end ? -100 : undefined,
        lihat: tq > L.sst.start - 0.3 ? 1700 : tq > L.lubang.start ? 1330 : undefined });
      gerakBoneka(gadisB, t, { miring: tq < L.basah.end ? 12 : 0, kanan: tq > tAir - 0.2 && tq < L.basah.end ? 40 : undefined, lihat: tq > L.badai.start - 0.3 && tq < L.badai.end ? 330 : tq > L.sst.start - 0.3 ? 1700 : undefined });
      // Si Tikus mengintip dari balik peti lalu menyelinap pergi
      const intip = E.out(P(tq, tBor - 0.2, 0.45)) * (1 - E.in(P(tq, tSembunyi, 0.35)));
      const kabur = E.in(P(tq, tSembunyi + 0.3, 0.9));
      const ty = 905 - intip * 160;
      tampil(tikus.akar, tq >= tBor - 0.25 && tq < tSembunyi + 1.3);
      gerakTikus(tikus, t, { x: 1690 + kabur * 520, y: ty, s: 0.95, hadap: -1, bor: tq < L.sst.start ? 1 : 0, lari: kabur > 0 ? 1 : 0, lihat: 1100 });
      lenting(tanya, tq, tSembunyi + 0.6, tC - 0.3, l, 3);
    }
    // ── C (dan E)
    if (t >= tC) {
      const kC = kunciKamera(t, [[tC, { x: 0, y: 0, z: 1.0 }], [L.karam.start + 0.3, { x: -420, y: -40, z: 1.16 }], [L.diam.start, { x: -380, y: -40, z: 1.14 }],
        [tAwak - 0.2, { x: 520, y: 0, z: 1.1 }], [L.nama.start, { x: 80, y: -20, z: 1.02 }], [tLonceng - 0.3, { x: 420, y: -40, z: 1.2 }], [L.babak.start - 0.4, { x: 420, y: -40, z: 1.2 }], [L.babak.start + 0.4, bidik(900, 520, 0.96)]]);
      const goyang = Math.sin(tq * 0.9) * 0.6;
      kamera(lc, { x: kC.x, y: kC.y + Math.sin(tq * 1.1) * 3, z: kC.z });
      for (const g of [lc[4], lc[5]]) g.setAttribute('transform', g.getAttribute('transform') + ` rotate(${f2(goyang)} 960 900)`);
      mtC.perbarui(tq, l);
      awanC.forEach((g, i) => atur(g, `translate(${f1(-tq * 12 * (1 + (i % 2)))} 0) ${getar(820 + i, l, g._x, g._y)}`));
      ltC.perbarui(tq, 0.05);
      [fBadai, kLubang].forEach((f, i) => { const t0 = i ? tTenang : L.karam.start + 0.3; const u = E.back(P(tq, t0, 0.3)); tampil(f, tq >= t0); atur(f, `translate(${f._x ?? f._cx} ${f._y ?? f._cy}) rotate(${(i ? 3 : -3) + (1 - u) * 18}) scale(${f2(u)}) translate(${-(f._x ?? f._cx)} ${-(f._y ?? f._cy)})`); });
      lenting(lbRisiko, tq, W(L.karam, 'risiko'), 1e9, l, 11);
      lenting(lbCurang, tq, tMelubangi, 1e9, l, 12);
      aturStempel(stCurang, tq, tKecurangan, -7);
      // awak yang diam
      const uAw = E.out(P(tq, tAwak - 0.5, 0.6));
      tampil(awakDiam, tq >= tAwak - 0.5);
      const balik = P(tq, W(L.diam, 'lalu'), 0.35);
      atur(ad, `translate(${f1(1837 + (1 - uAw) * 300)} 930) scale(${f2(Math.cos(Math.PI * balik))} 1) translate(-1837 -930)`);
      lenting(titik3, tq, W(L.diam, 'melihatnya'), tDiam + 1.6, l, 13);
      aturStempel(stDiam, tq, tDiam, 6);
      const kuat = clamp(P(tq, tLaporan - 0.15, 0.2) * (1 - P(tq, tJudul + 0.5, 1.5)));
      lonceng.perbarui(tq, kuat);
      const tarik = tq > tLaporan - 0.35 && tq < tJudul + 0.4;
      gerakBoneka(syah, t, { lihat: tq < L.diam.start ? 400 : tq > tLonceng - 0.3 ? 1500 : 1840, kanan: tq > L.karam.start && tq < L.tenang.end ? -95 + Math.sin(tq * 2) * 4 : undefined });
      gerakBoneka(ardiC, t, { lihat: tq > tAwak - 0.3 && tq < L.nama.start ? 1840 : tq > tLonceng ? 1500 : 400 });
      gerakBoneka(gadisC, t, { x: tarik ? 1440 : 1300, lihat: tq > tAwak - 0.3 && tq < L.nama.start ? 1840 : 1500, kanan: tarik ? -150 + Math.sin(tq * 7.5) * 16 : (tq > L.babak.start && tq < L.babak.end ? -130 + Math.sin(tq * 10) * 10 : undefined) });
    }
    // ── D. kartu judul
    const ujd = P(t, tJudul, 0.3), pergiJ = E.in(P(t, tJudulPergi, 0.45));
    tampil(judul, t >= tJudul && pergiJ < 1);
    if (t >= tJudul && pergiJ < 1) {
      tirai.setAttribute('opacity', f2(0.94 * ujd * (1 - pergiJ)));
      [loncengKiri, loncengKanan].forEach((g, i) => {
        const u = E.back(P(tq, tJudul + 0.1 + i * 0.12, 0.35));
        g.perbarui(tq + i * 0.3, 0.9 * (1 - P(tq, tJudul + 2.6, 1)));
        atur(g, `translate(${g._x} ${g._y}) scale(${f2(u)}) translate(${-g._x} ${f1(-g._y - pergiJ * 900)})`);
      });
      hurufJudul.forEach((g, i) => {
        const t0 = tJudul + 0.35 + i * 0.06, u = E.back(P(tq, t0, 0.24));
        tampil(g, tq >= t0);
        atur(g, `translate(0 ${f1((1 - u) * -420 - pergiJ * 900)}) ${getar(700 + i, l, g._x, g._y, 1.4)}`);
      });
      const uL = E.back(P(tq, tJudul + 0.15, 0.35));
      atur(logoJ, `translate(960 190) scale(${f2(uL)}) rotate(${f2(Math.sin(l * 1.7) * 2)}) translate(-960 ${-190 - pergiJ * 900})`);
      const uPt = E.out(P(tq, tJudul + 1.55, 0.34));
      tampil(pitaJ, tq >= tJudul + 1.55);
      atur(pitaJ, `translate(960 836) scale(${f2(uPt)} ${f2(0.6 + 0.4 * uPt)}) translate(-960 ${-836 + pergiJ * 700}) ${getar(880, l, 960, 836, 0.6)}`);
    }
  };
};
