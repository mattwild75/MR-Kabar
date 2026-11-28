// ═══════════════════════════════════════════════════════════════════════════
// BABAK 6 · Melapor dengan benar (kantor syahbandar; Pak Udin bertanya)
// kesimpulan dicoret vs catatan fakta -> lima pertanyaan -> siapa = jabatan,
// bukti -> empat larangan -> peringatan anonim (sidik jari).
// ═══════════════════════════════════════════════════════════════════════════
/** Kartu larangan: ikon bersilang merah + kalimat. */
function kartuLarangan(induk, x, y, w, ik, isi) {
  const g = el('g', {}, induk);
  const k = el('g', { filter: 'url(#b2)' }, g);
  kertas(kotak(x, y, w, 150, 10), '#fffdf5', k, { amp: 0.9 });
  kertas(kotak(x, y, 14, 150), '#c1121f', k, { amp: 0.3 });
  ikonL(k, ik, x + 84, y + 75, 64, '#1d3557', 3.4);
  el('circle', { cx: x + 84, cy: y + 75, r: 50, fill: 'none', stroke: '#c1121f', 'stroke-width': 9 }, k);
  el('path', { d: `M${x + 49} ${y + 110} L${x + 119} ${y + 40}`, stroke: '#c1121f', 'stroke-width': 9, 'stroke-linecap': 'round' }, k);
  const opsi = { ukuran: 30, tebal: 800 };
  const b = bungkus(isi, w - 180, opsi);
  b.forEach((s, i) => teks(k, x + 156, y + 75 - ((b.length - 1) * 34) / 2 + 11 + i * 34, s, { ...opsi, warna: '#1d3557', muat: w - 172 }));
  g._x = x + w / 2; g._y = y + 75;
  return g;
}

window.ADEGAN.s7 = (akar, info) => {
  const L = {
    udin: B('Pak, kemarin saya'), fakta: B('Mulailah dari fakta'), tulis: B('Tapi tulis: Senin'), lima: B('Formulir menuntun Anda'),
    siapa: B('Untuk siapa, jabatan'), empat: B('Lalu, ada empat'), l12: B('Jangan menyelidiki sendiri'), l3: B('Jangan memviralkan'), l4: B('Dan jangan pernah'),
    anonim: B('Satu lagi bila Anda anonim'),
  };
  const pr = panggungRuang(akar, { foto: 'perahu_usaid', px: 860, py: 90, pw: 1010, ph: 580 });
  const u = pr.utama;
  const udin = boneka('udin', u, { x: 230, y: 930 });
  const syah = boneka('syahbandar', u, { x: 400, y: 930 });
  const gadis = boneka('gadis', u, { x: 570, y: 930 });
  const ardi = boneka('ardi', u, { x: 740, y: 930 });
  const mercu = boneka('mercusuar', u, { x: 60, y: 930 });

  // ── kesimpulan vs fakta
  const salah = el('g', {}, u);
  const ks = el('g', { filter: 'url(#b2)' }, salah);
  kertas(kotak(910, 200, 360, 200, 4), '#fde68a', ks, { amp: 1 });
  teks(ks, 1090, 300, '"Kantor itu korup."', { ukuran: 40, tebal: 800, warna: '#1d3557', jangkar: 'middle', muat: 320, attr: { 'font-style': 'italic' } });
  labelPapan(salah, 960, 430, 'KESIMPULAN', '', { lebar: 260, aksen: '#c1121f', ukuran: 42, tinggi: 64 });
  salah._x = 1090; salah._y = 320;
  const xSalah = silang(u, 1090, 300, 110);
  const benar = el('g', {}, u);
  const kb = el('g', { filter: 'url(#b3)' }, benar);
  kertas(kotak(1310, 140, 520, 400, 4), 'url(#garisBuku)', kb, { amp: 1 });
  kertas(kotak(1310, 140, 520, 16), '#2a9d8f', kb, { amp: 0.3 });
  teksBaris(kb, 1340, 210, 'Senin lalu, petugas loket meminta Rp50.000 untuk surat yang seharusnya gratis, tanpa kuitansi.', { ukuran: 34, tebal: 700, warna: '#1d3557', lebar: 460, jarak: 46 });
  labelPapan(benar, 1440, 560, 'FAKTA', '', { lebar: 260, aksen: '#2a9d8f', ukuran: 44, tinggi: 64 });
  benar._x = 1570; benar._y = 340;
  const centang = cakramIkon(u, 1790, 170, 'check', '#2a9d8f', 44);

  // ── lima pertanyaan
  const tali = taliLabel(u, 880, 1850, 150, ['APA?', 'DI MANA?', 'KAPAN?', 'SIAPA?', 'BAGAIMANA?'], { ukuran: 44, lebar: 176, tinggi: 86, warna: ['#fffdf5', '#fffdf5', '#fffdf5', '#fde68a', '#fffdf5'] });
  const jabatan = taruh(pitaKata(u, 'Jabatan atau peran lebih menolong daripada nama', { lebar: 440, ukuran: 30, warna: '#fde68a' }), 1360, 420);
  const bukti = el('g', {}, u);
  cakramIkon(bukti, 1040, 560, 'file-search', '#1d3557', 48);
  taruh(pitaKata(bukti, 'Sebutkan bukti yang Anda punya', { lebar: 380, ukuran: 30, warna: '#fffdf5' }), 1300, 560);
  bukti._x = 1200; bukti._y = 560;

  // ── empat larangan
  const judulL = labelPapan(u, 900, 116, 'EMPAT LARANGAN', '', { lebar: 470, aksen: '#c1121f', ukuran: 54, tinggi: 74 });
  const LARANG = [['search-x', 'Menyelidiki sendiri, apalagi menjebak'], ['file-x', 'Mengambil dokumen yang bukan hak Anda'],
    ['share-2', 'Memviralkan dulu di media sosial'], ['pencil-off', 'Mengarang laporan']];
  const larangan = LARANG.map(([ik, isi], i) => kartuLarangan(u, 900 + (i % 2) * 485, 220 + Math.floor(i / 2) * 200, 465, ik, isi));
  const stPidana = stempel(u, 1610, 610, 'BISA DIPIDANA', { ukuran: 40 });

  // ── anonim: detail bisa menunjuk balik
  const sidik = cakramIkon(u, 1120, 330, 'fingerprint', '#6a2c70', 110);
  const lbSidik = labelPapan(u, 1270, 200, 'HATI-HATI', 'detail yang hanya Anda ketahui bisa menunjuk balik ke diri Anda', { lebar: 540, aksen: '#6a2c70', ukuran: 52, ukuranSub: 29, tinggiDasar: 108, ySub: 88 });
  const timbang = taruh(pitaKata(u, 'Tulis yang perlu diperiksa, timbang sisanya.', { lebar: 560, ukuran: 32, warna: '#fde68a' }), 1360, 560);

  // ── waktu
  const tSalah = W(L.fakta, 'tulis'), tX = W(L.fakta, 'korup') + 0.4, tBenar = L.tulis.start + 0.2, tCentang = W(L.tulis, 'kuitansi');
  const tTali = L.lima.start + 0.3, tW = [W(L.lima, 'apa'), W(L.lima, 'di'), W(L.lima, 'kapan'), W(L.lima, 'siapa'), W(L.lima, 'bagaimana')];
  const tJab = W(L.siapa, 'jabatan'), tBukti = W(L.siapa, 'bukti');
  const tEmpat = L.empat.start + 0.2, tL = [W(L.l12, 'menyelidiki'), W(L.l12, 'mengambil'), W(L.l3, 'memviralkan'), W(L.l4, 'mengarang')], tPidana = W(L.l4, 'dipidana');
  const tSidik = L.anonim.start + 0.3, tTimbang = W(L.anonim, 'Tulis');
  bunyi(tSalah, 'kertas', 0.5); bunyi(tX, 'sobek', 0.5); bunyi(tBenar, 'kertas', 0.6); bunyi(tCentang, 'ping', 0.5);
  tW.forEach((x) => bunyi(x, 'pop', 0.45));
  bunyi(tJab, 'pop', 0.5); bunyi(tBukti, 'pop', 0.5);
  bunyi(tEmpat, 'stempel', 0.5); tL.forEach((x) => bunyi(x, 'stempel', 0.45)); bunyi(tPidana, 'stempel', 0.7);
  bunyi(tSidik, 'desir', 0.5); bunyi(tTimbang, 'kertas', 0.5);
  suasana(info.start, { ombak: 0.15, camar: 0.2 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const papanK = bidik(1330, 390, 1.24);
    pr.perbarui(t, kunciKamera(t, [[info.start, bidik(760, 520, 1.04)], [L.udin.end, bidik(760, 520, 1.04)], [tSalah - 0.3, papanK], [info.end, papanK]]));
    const habis1 = tTali - 0.3;
    lenting(salah, tq, tSalah, habis1, l, 1);
    tampil(xSalah, tq >= tX && tq < habis1);
    lenting(benar, tq, tBenar, habis1, l, 2);
    lenting(centang, tq, tCentang, habis1, l, 3);
    // lima pertanyaan
    const habis2 = tEmpat - 0.3;
    tampil(tali, tq >= tTali - 0.1 && tq < habis2);
    tali._item.forEach((g, i) => ayunLabel(g, tq, tW[i], l, i));
    lenting(jabatan, tq, tJab, habis2, l, 4);
    lenting(bukti, tq, tBukti, habis2, l, 5);
    // larangan
    const habis3 = tSidik - 0.3;
    lenting(judulL, tq, tEmpat, habis3, l, 6);
    larangan.forEach((g, i) => lenting(g, tq, tL[i], habis3, l, 7 + i));
    aturStempel(stPidana, tq, tPidana, -5);
    tampil(stPidana, tq >= tPidana && tq < habis3);
    // anonim
    lenting(sidik, tq, tSidik, 1e9, l, 12);
    lenting(lbSidik, tq, tSidik + 0.3, 1e9, l, 13);
    lenting(timbang, tq, tTimbang, 1e9, l, 14);
    // tokoh
    const lihat = tq > tSalah - 0.3 ? 1365 : undefined;
    gerakBoneka(udin, t, { lihat: tq < L.udin.end ? 400 : lihat, kanan: tq > L.udin.start && tq < L.udin.end ? -70 : undefined });
    gerakBoneka(syah, t, { lihat: tq < L.fakta.start ? 230 : lihat });
    gerakBoneka(gadis, t, { lihat });
    gerakBoneka(ardi, t, { lihat });
    const masuk = E.out(P(tq, L.anonim.start - 1.3, 1.1));
    tampil(mercu.akar, masuk > 0.01);
    gerakBoneka(mercu, t, { x: lerp(-260, 60, masuk), lompat: masuk > 0 && masuk < 1 ? 1 : 0, lihat, kiri: 40 });
  };
};
