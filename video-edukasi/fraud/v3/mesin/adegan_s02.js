// ═══════════════════════════════════════════════════════════════════════════
// BABAK 1 · Apa itu kecurangan (kantor syahbandar, papan gabus besar)
// definisi pada gulungan -> tiga kata kunci -> tanpa niat vs ada niat (Si
// Badai di jendela) -> salah hitung vs disembunyikan -> dua pintu Lapor.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s2 = (akar, info) => {
  const L = {
    tanya: B('Pak, sebenarnya apa'), def: B('Kecurangan, atau fraud'), tiga: B('Sengaja: pelakunya'), beda: B('Lalu, apa bedanya'),
    kr: B('Kejadian risiko terjadi'), nah: B('Nah! Aku memang'), niat: B('Kecurangan selalu punya'), salah: B('Salah hitung bukan'),
    pintu: B('Di halaman Lapor, keduanya'), jadi: B('Jadi kalau Anda menduga'),
  };
  const pr = panggungRuang(akar, { foto: 'pantai_meulaboh', px: 860, py: 90, pw: 1010, ph: 580 });
  const u = pr.utama, P0 = pr.papan;                  // isi papan: x 874..1856, y 104..656
  const gadis = boneka('gadis', u, { x: 250, y: 930 });
  const ardi = boneka('ardi', u, { x: 450, y: 930 });
  const syah = boneka('syahbandar', u, { x: 660, y: 930 });
  // Si Badai di jendela (terpotong kaca jendela)
  const bdi = siBadai(pr.isiJendela);

  // ── 1. definisi pada gulungan
  const gul = gulungan(u, 900, 130, 930, 400);
  judulKertas(gul.isi, 1365, 222, 'KECURANGAN (FRAUD)', { ukuran: 66, jangkar: 'middle', warna: '#fdf6e3', bayang: '#7f0f17' });
  const bag = [
    [['Perbuatan yang ', null], ['disengaja', 'sengaja'], [', dengan ', null], ['tipu daya', 'tipu']],
    [['atau ', null], ['penyalahgunaan kepercayaan', 'percaya'], [', untuk', null]],
    [['memperoleh ', null], ['keuntungan secara tidak sah', 'untung'], ['.', null]],
  ];
  const def = bag.map((b, i) => teksSorot(gul.isi, 1365, 312 + i * 58, b, { ukuran: 38, jangkar: 'middle' }));
  const kunciDef = Object.assign({}, ...def.map((d) => d.kunci));

  // ── 2. tiga kata kunci
  const TIGA = [['SENGAJA', 'pelakunya tahu', 'eye', '#c1121f'], ['TIPU DAYA', 'ada yang disembunyikan', 'venetian-mask', '#6a2c70'], ['TIDAK SAH', 'diambil tanpa hak', 'hand-coins', '#1f4ea3']];
  const kartuTiga = TIGA.map(([j, s, ik, w], i) => {
    const g = el('g', {}, u);
    const x = 900 + i * 320;
    cakramIkon(g, x + 150, 270, ik, w, 80);
    labelPapan(g, x, 390, j, s, { lebar: 300, aksen: w, ukuran: 50, ukuranSub: 25, tinggiDasar: 100, ySub: 82 });
    g._x = x + 150; g._y = 360;
    return g;
  });

  // ── 3. tanpa niat vs ada niat
  const kolom = (x, judul, sub, w) => { const g = el('g', {}, u); labelPapan(g, x, 130, judul, sub, { lebar: 440, aksen: w, ukuran: 52, ukuranSub: 25, tinggiDasar: 104, ySub: 86 }); g._x = x + 220; g._y = 180; return g; };
  const kolKiri = kolom(900, 'TANPA NIAT', 'kejadian risiko, seperti badai', '#2a9d8f');
  const kolKanan = kolom(1390, 'ADA NIAT', 'kecurangan, seperti lubang bor', '#c1121f');
  const banjir = cakramIkon(u, 1010, 360, 'cloud-rain', '#457b9d', 74);
  const server = cakramIkon(u, 1230, 360, 'server', '#475569', 74);
  const lbBanjir = taruh(pitaKata(u, 'banjir merendam arsip', { lebar: 200, ukuran: 26, warna: '#fffdf5' }), 1010, 500);
  const lbServer = taruh(pitaKata(u, 'server mati', { lebar: 200, ukuran: 26, warna: '#fffdf5' }), 1230, 500);
  const bor = cakramIkon(u, 1610, 360, 'drill', '#c1121f', 84);
  const lbBor = taruh(pitaKata(u, 'lubang yang sengaja dibor dari dalam', { lebar: 300, ukuran: 26, warna: '#fffdf5' }), 1610, 506);
  const badaiIk = cakramIkon(u, 1120, 600, 'cloud-lightning', '#2a9d8f', 40);
  const lbBadai = taruh(pitaKata(u, 'badai = risiko', { lebar: 190, ukuran: 24, warna: '#d8f3dc' }), 1250, 600);
  [banjir, server, bor, badaiIk].forEach((g) => tampil(g, false));
  const pembatas = el('path', { d: 'M1365 130 L1365 620', stroke: '#7a5230', 'stroke-width': 6, 'stroke-dasharray': '4 14', 'stroke-linecap': 'round' }, u);

  // ── 4. salah hitung vs disembunyikan
  const hitung = el('g', {}, u);
  cakramIkon(hitung, 1110, 270, 'receipt-text', '#2a9d8f', 92);
  taruh(pitaKata(hitung, 'Salah hitung: BUKAN kecurangan', { lebar: 400, ukuran: 34, warna: '#d8f3dc' }), 1110, 470);
  hitung._x = 1110; hitung._y = 370;
  const sembunyi = el('g', {}, u);
  cakramIkon(sembunyi, 1620, 270, 'venetian-mask', '#c1121f', 92);
  taruh(pitaKata(sembunyi, 'Disembunyikan supaya ada yang diuntungkan: LAIN CERITA', { lebar: 420, ukuran: 34, warna: '#ffe5e5' }), 1620, 480);
  sembunyi._x = 1620; sembunyi._y = 380;

  // ── 5. dua pintu
  const pintu = el('g', {}, u);
  const PT = [['KEJADIAN RISIKO', 'wajib nama · diteruskan ke Perangkat Daerah', '#2a9d8f', 930], ['DUGAAN KECURANGAN', 'boleh tanpa nama · hanya penindaklanjut', '#9d0208', 1400]];
  const daun = PT.map(([j, s, w, x]) => {
    const g = el('g', { filter: 'url(#b2)' }, pintu);
    kertas(kotak(x, 130, 420, 500, 8), '#5e3a1f', g, { amp: 0.8 });
    const dp = el('g', {}, g);
    kertas(kotak(x + 16, 146, 388, 468, 6), w, dp, { amp: 0.8 });
    teksBaris(dp, x + 210, 236, j, { bebas: true, ukuran: 56, warna: '#fdf6e3', jangkar: 'middle', lebar: 340, jarak: 56 });
    teksBaris(dp, x + 210, 400, s, { ukuran: 28, tebal: 800, warna: '#fdf6e3', jangkar: 'middle', lebar: 330, jarak: 36 });
    kertas(oval(x + 360, 500, 13, 13, 14), '#f2b45a', dp, { amp: 0.2 });
    g._x = x + 210; g._y = 380; g._dp = dp;
    return g;
  });
  const kunciPintu = cakramIkon(pintu, 1610, 560, 'lock', '#1d3557', 46);

  // ── waktu
  const tDef = L.def.start + 0.2;
  const tS = [W(L.tiga, 'Sengaja'), W(L.tiga, 'Tipu'), W(L.tiga, 'Tidak')];
  const tKiri = W(L.kr, 'tanpa'), tBanjir = W(L.kr, 'banjir'), tServer = W(L.kr, 'server');
  const tNiat = W(L.niat, 'niat'), tBadai = W(L.niat, 'badai'), tBor = W(L.niat, 'dibor');
  const tHitung = L.salah.start, tSembunyi = W(L.salah, 'menyembunyikan');
  const tPintu = L.pintu.start + 0.1, tPintu1 = W(L.pintu, 'Laporan'), tPintu2 = W(L.jadi, 'pakai'), tKunci = W(L.jadi, 'dibuka');
  bunyi(tDef, 'kertas', 0.6);
  for (const k of ['disengaja', 'tipu', 'penyalahgunaan', 'keuntungan']) bunyi(W(L.def, k), 'tik', 0.4);
  tS.forEach((x) => bunyi(x, 'stempel', 0.5));
  bunyi(tKiri, 'pop', 0.5); bunyi(tBanjir, 'percik', 0.4); bunyi(tServer, 'klik', 0.5);
  bunyi(L.nah.start - 0.2, 'pop', 0.4);
  bunyi(tNiat, 'pop', 0.5); bunyi(tBor, 'bor', 0.45);
  bunyi(tHitung, 'kertas', 0.4); bunyi(tSembunyi, 'desir', 0.5);
  bunyi(tPintu, 'whoosh', 0.5); bunyi(tPintu + 0.2, 'pop', 0.4); bunyi(tPintu + 0.45, 'pop', 0.4); bunyi(tKunci, 'kunci', 0.7);
  suasana(info.start, { ombak: 0.15, camar: 0.25 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const papanK = bidik(1365, 390, 1.32);
    pr.perbarui(t, kunciKamera(t, [[info.start, { x: 0, y: 0, z: 1 }], [L.tanya.end, { x: 0, y: 0, z: 1 }], [tDef, papanK], [L.beda.start - 0.2, papanK],
      [L.beda.start + 0.3, { x: -60, y: 20, z: 1.02 }], [L.nah.start - 0.3, { x: -360, y: -40, z: 1.1 }], [L.nah.end + 0.2, { x: -360, y: -40, z: 1.1 }],
      [tNiat - 0.3, papanK], [L.jadi.end, papanK], [info.end, papanK]]));
    // 1. gulungan
    const uG = E.out(P(tq, tDef, 0.8)) * (1 - E.in(P(tq, tS[0] - 0.35, 0.35)));
    tampil(gul, uG > 0.001);
    gul.buka(uG);
    sorot(kunciDef.sengaja, tq >= W(L.def, 'disengaja')); sorot(kunciDef.tipu, tq >= W(L.def, 'tipu'));
    sorot(kunciDef.percaya, tq >= W(L.def, 'penyalahgunaan')); sorot(kunciDef.untung, tq >= W(L.def, 'keuntungan'));
    // 2. tiga kata kunci
    kartuTiga.forEach((g, i) => lenting(g, tq, tS[i], L.beda.start - 0.1, l, 20 + i));
    // 3. kolom niat
    lenting(kolKiri, tq, tKiri, L.salah.start - 0.2, l, 30);
    lenting(banjir, tq, tBanjir, L.salah.start - 0.2, l, 31); lenting(lbBanjir, tq, tBanjir + 0.1, L.salah.start - 0.2, l, 32);
    lenting(server, tq, tServer, L.salah.start - 0.2, l, 33); lenting(lbServer, tq, tServer + 0.1, L.salah.start - 0.2, l, 34);
    lenting(kolKanan, tq, tNiat, L.salah.start - 0.2, l, 35);
    lenting(badaiIk, tq, tBadai, L.salah.start - 0.2, l, 36); lenting(lbBadai, tq, tBadai + 0.1, L.salah.start - 0.2, l, 37);
    lenting(bor, tq, tBor, L.salah.start - 0.2, l, 38); lenting(lbBor, tq, tBor + 0.1, L.salah.start - 0.2, l, 39);
    tampil(pembatas, tq >= tNiat && tq < L.salah.start - 0.1);
    // Si Badai di jendela
    const uBd = hidup(tq, L.nah.start - 0.3, L.nah.end + 0.4, 0.4, 0.4);
    tampil(bdi.akar, uBd > 0.01);
    if (uBd > 0.01) gerakBadai(bdi, t, { x: 320, y: 300 + (1 - uBd) * 260, s: 0.62, lihat: 0.5, kilat: false });
    // 4. salah hitung
    lenting(hitung, tq, tHitung, tPintu - 0.25, l, 40);
    lenting(sembunyi, tq, tSembunyi, tPintu - 0.25, l, 41);
    // 5. pintu
    tampil(pintu, tq >= tPintu - 0.2);
    lenting(daun[0], tq, tPintu + 0.2, 1e9, l, 42);
    lenting(daun[1], tq, tPintu + 0.45, 1e9, l, 43);
    const denyut = (a, b) => (tq > a && tq < b ? 1 + 0.035 * Math.abs(Math.sin(tq * 6)) : 1);
    atur(daun[0]._dp, `translate(${daun[0]._x} 380) scale(${f2(denyut(tPintu1, L.pintu.end + 0.3))}) translate(${-daun[0]._x} -380)`);
    atur(daun[1]._dp, `translate(${daun[1]._x} 380) scale(${f2(denyut(tPintu2, L.jadi.end + 0.6))}) translate(${-daun[1]._x} -380)`);
    daun[0].setAttribute('opacity', tq > tPintu2 - 0.3 && tq < L.jadi.end + 0.6 ? 0.55 : 1);
    lenting(kunciPintu, tq, tKunci, 1e9, l, 44);
    // tokoh
    const lihat = tq > tDef ? 1365 : undefined;
    gerakBoneka(gadis, t, { lihat: tq > L.nah.start - 0.3 && tq < L.nah.end ? 320 : lihat, kanan: (tq > tS[0] - 0.2 && tq < L.tiga.end) || (tq > tPintu2 - 0.2 && tq < L.jadi.end) ? -96 : undefined });
    gerakBoneka(ardi, t, { lihat: tq > L.nah.start - 0.3 && tq < L.nah.end ? 320 : lihat, miring: tq > L.beda.start && tq < L.beda.end ? 8 : 0 });
    gerakBoneka(syah, t, { lihat: tq > L.nah.start - 0.3 && tq < L.nah.end ? 320 : lihat, kanan: tq > tDef && tq < L.def.end ? -90 + Math.sin(tq * 2) * 4 : undefined });
  };
};
