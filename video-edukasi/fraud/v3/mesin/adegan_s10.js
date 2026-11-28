// ═══════════════════════════════════════════════════════════════════════════
// BABAK 9 · Setelah lonceng berbunyi (laut pagi, empat pelampung status)
// kapal melewati Baru -> Diverifikasi -> Ditindaklanjuti -> Selesai ->
// ponsel: tanya-jawab di Cek Status -> sabar & praduga tak bersalah ->
// celah dicatat sebagai risiko kecurangan lalu DITAMBAL.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s10 = (akar, info) => {
  const L = {
    tanya: B('Lalu, apa yang terjadi setelah'), status: B('Laporan Anda ditelaah'), perlu: B('Bila perlu keterangan'), cek: B('Buka tab Cek Status'),
    tanpa: B('Tanpa saya pernah'), sabar: B('Bersabarlah'), celah: B('Tapi laporan yang belum'),
  };
  const lp = [0, 0.1, 0.3, 0.6, 1, 1.12].map((v) => lapisan(akar, v));
  langit(lp[0], 'Pagi');
  const mt = matahari(lp[1], 300, 180);
  const awan = [[700, 140, 0.9], [1300, 110, 0.8], [1900, 190, 0.8]].map(([x, y, s]) => awanKertas(lp[1], x, y, s));
  const mc = mercusuar(lp[2], 1760, 560, 0.75);
  kertas([[1560, 600], [1640, 548], [1760, 536], [1880, 548], [1980, 600]], '#7d8491', lp[2], { amp: 1, attr: { filter: 'url(#b1)' } });
  const mercuKecil = boneka('mercusuar', lp[2], { x: 1700, y: 552, s: 0.32 });
  const lt = laut(akar, { lapis: [lp[2], lp[3], lp[5]], y: [600, 690, 960] });
  // pelampung status
  const STATUS = ['Baru', 'Diverifikasi', 'Ditindaklanjuti', 'Selesai'];
  const WARNA = ['#457b9d', '#e9b949', '#f4a261', '#2a9d8f'];
  const XS = [260, 640, 1020, 1400];
  const pel = XS.map((x, i) => pelampung(lp[4], x, 930, i + 1, { warna: WARNA[i] }));
  const lbS = STATUS.map((isi, i) => labelPapan(lp[4], XS[i] - 140, 742, isi.toUpperCase(), '', { lebar: 280, aksen: WARNA[i], ukuran: 42, tinggi: 68 }));
  const kapal = kapalAwak(lp[4], { s: 0.62, nama: 'ACEH BARAT' });
  const ardiK = boneka('ardi', kapal.awak, { x: 10, y: -52, s: 0.3 });
  const gadisK = boneka('gadis', kapal.awak, { x: 100, y: -52, s: 0.3 });
  const udinK = boneka('udin', kapal.awak, { x: 190, y: -52, s: 0.3 });
  const syahK = boneka('syahbandar', kapal.awak, { x: -80, y: -52, s: 0.3 });
  // panel kanan: ponsel cek status
  const ui = lp[4];
  const ponsel = ponselLapor(ui, 1310, 60, 440, ['p-status'], { tinggi: 700 });
  const chipTanya = taruh(pitaKata(ui, 'Pertanyaan penindaklanjut di tiket Anda', { lebar: 420, ukuran: 30, warna: '#fffdf5' }), 1000, 250);
  const chipBukti = taruh(pitaKata(ui, 'Bukti tambahan bisa dilampirkan', { lebar: 420, ukuran: 30, warna: '#d8f3dc' }), 1000, 400);
  const topeng = el('g', {}, ui);
  cakramIkon(topeng, 1000, 560, 'venetian-mask', '#6a2c70', 56);
  taruh(pitaKata(topeng, 'tanpa menyebut siapa diri Anda', { lebar: 380, ukuran: 28, warna: '#f3e8ff' }), 1000, 670);
  topeng._x = 1000; topeng._y = 600;
  // sabar & praduga tak bersalah
  const sabar = el('g', {}, ui);
  cakramIkon(sabar, 620, 400, 'hourglass', '#1d3557', 96);
  taruh(pitaKata(sabar, 'Pemeriksaan butuh waktu', { lebar: 400, ukuran: 36, warna: '#fffdf5' }), 620, 580);
  sabar._x = 620; sabar._y = 480;
  const praduga = el('g', {}, ui);
  cakramIkon(praduga, 1300, 400, 'scale', '#6a2c70', 96);
  taruh(pitaKata(praduga, 'Asas praduga tak bersalah', { lebar: 420, ukuran: 36, warna: '#f3e8ff' }), 1300, 580);
  praduga._x = 1300; praduga._y = 480;
  const tidakSemua = taruh(pitaKata(ui, 'Tidak setiap dugaan terbukti', { lebar: 440, ukuran: 36, warna: '#fde68a' }), 960, 730);
  // celah -> risiko kecurangan -> ditambal
  const celah = el('g', {}, ui);
  const celahIsi = el('g', { transform: 'translate(-20 120)' }, celah);
  const lb = el('g', { filter: 'url(#b3)' }, celahIsi);
  kertas(kotak(560, 190, 640, 360, 10), '#fffdf7', lb, { amp: 1 });
  el('rect', { x: 576, y: 206, width: 608, height: 150, fill: '#cdeefa' }, lb);
  kertas(pitaGelombang(576, 1184, (x) => 356 + 6 * Math.sin(x * 0.04), 534, 12), '#4cc9f0', lb, { amp: 0.4 });
  kertas([[600, 330], [1160, 330], [1120, 460], [640, 460]], '#1d4f8f', lb, { amp: 0.8 });
  kertas(kotak(596, 318, 568, 16), '#e63946', lb, { amp: 0.5 });
  const lubang = kertas(oval(880, 400, 30, 30, 26), '#0b0604', celahIsi, { amp: 1.2, langkah: 5 });
  const tambal = el('g', { filter: 'url(#bt)' }, celahIsi);
  kertas(kotak(830, 352, 100, 96, 10), '#c9a04a', tambal, { amp: 0.5 });
  for (const [x, y] of [[846, 368], [914, 368], [846, 432], [914, 432]]) kertas(oval(x, y, 6, 6, 10), '#7a5a20', tambal, { amp: 0.1 });
  tambal._x = 880; tambal._y = 400;
  const lbCelah = labelPapan(celahIsi, 1230, 200, 'CELAH', 'yang ditunjukkan laporan', { lebar: 360, aksen: '#c1121f', ukuran: 52, ukuranSub: 28, tinggiDasar: 104, ySub: 86 });
  const register = labelPapan(celahIsi, 1230, 340, 'RISIKO KECURANGAN', 'dicatat di register MR Fraud', { lebar: 420, aksen: '#1f4ea3', ukuran: 46, ukuranSub: 28, tinggiDasar: 104, ySub: 86 });
  const stTutup = stempel(celahIsi, 1440, 540, 'DITUTUP', { ukuran: 60, warna: '#2a6f3a' });
  celah._x = 860; celah._y = 490;

  // ── waktu
  const tS = [W(L.status, 'Baru'), W(L.status, 'Diverifikasi'), W(L.status, 'Ditindaklanjuti'), W(L.status, 'Selesai')];
  const tPonsel = L.perlu.start - 0.2, tTanya = W(L.perlu, 'pertanyaan'), tBalas = W(L.cek, 'jawab'), tBukti = W(L.cek, 'Bukti');
  const tTopeng = L.tanpa.start, tSabar = L.sabar.start, tTidak = W(L.sabar, 'tidak'), tPraduga = W(L.sabar, 'praduga');
  const tCelah = W(L.celah, 'celah'), tRegister = W(L.celah, 'risiko'), tTambal = W(L.celah, 'ditutup');
  bunyi(L.status.start, 'lonceng', 0.5); tS.forEach((x, i) => bunyi(x, i === 3 ? 'ping' : 'pop', 0.5));
  bunyi(tPonsel, 'desir', 0.5); bunyi(tTanya, 'ping', 0.5); bunyi(tBalas, 'ketuk', 0.6); bunyi(tBukti, 'pop', 0.4);
  bunyi(tTopeng, 'pop', 0.4); bunyi(tSabar, 'whoosh', 0.4); bunyi(tTidak, 'pop', 0.4); bunyi(tPraduga, 'pop', 0.5);
  bunyi(L.celah.start, 'whoosh', 0.4); bunyi(tCelah, 'tetes', 0.6); bunyi(tRegister, 'kertas', 0.5); bunyi(tTambal, 'tambal', 0.9); bunyi(tTambal + 0.5, 'stempel', 0.6);
  for (const x of [1.5, 6.0]) bunyi(info.isi + x, 'camar', 0.4);
  suasana(info.start, { ombak: 0.5, angin: 0.2, camar: 0.5 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const panel = tq >= tPonsel - 0.3;
    kamera(lp, kunciKamera(t, [[info.start, { x: 0, y: 0, z: 1 }], [L.status.start, { x: -100, y: 60, z: 1.05 }], [info.end, { x: -100, y: 60, z: 1.05 }]]));
    mt.perbarui(tq, l);
    awan.forEach((g, i) => atur(g, `translate(${f1(tq * 8 * (1 + (i % 2)))} 0) ${getar(830 + i, l, g._x, g._y)}`));
    mc.perbarui(tq, l, 1);
    lt.perbarui(tq, 0.05);
    // pelampung & kapal
    const statusTampil = tq < tPonsel - 0.2;
    pel.forEach((g, i) => { tampil(g, statusTampil && tq >= L.status.start - 0.6 + i * 0.15); atur(g, `translate(${g._x} ${f1(930 + lt.fDepan(g._x, tq) - 960 + 6)}) scale(1.45) rotate(${f2(Math.sin(tq * 2 + i) * 4)}) translate(${-g._x} -930)`); g.lampu.setAttribute('fill', tq >= tS[i] && l % 6 < 3 ? '#fde047' : '#fde68a'); });
    lbS.forEach((g, i) => lenting(g, tq, tS[i], tPonsel - 0.3, l, 1 + i));
    const tujuan = tS.filter((x) => tq >= x).length - 1;
    const kxTarget = tujuan < 0 ? 60 : XS[tujuan];
    const kxPrev = tujuan <= 0 ? 60 : XS[tujuan - 1];
    const tGerak = tujuan < 0 ? 0 : tS[tujuan];
    const kx = lerp(kxPrev, kxTarget, E.inout(P(tq, tGerak, 0.9)));
    tampil(kapal, statusTampil || tq < tPonsel + 0.5);
    atur(kapal, `translate(${f1(kx)} ${f1(lt.fTengah(kx, tq) + 22)}) rotate(${f2(Math.sin(tq * 1.4) * 1.5)})`);
    atur(kapal.bendera, kibar(tq, -2, 0, 3, 8));
    for (const [b, x] of [[ardiK, 10], [gadisK, 100], [udinK, 190], [syahK, -80]]) gerakBoneka(b, t, { x, y: -52, s: 0.3, lihat: 1500 });
    gerakBoneka(mercuKecil, t, { x: 1700, y: 552, s: 0.32, kiri: 120, lihat: 500 });
    // panel ponsel
    const uP = hidup(tq, tPonsel, tSabar - 0.4, 0.4);
    tampil(ponsel, uP > 0.001);
    if (uP > 0.001) {
      atur(ponsel, `translate(${ponsel._x} ${ponsel._y}) scale(${f2(uP)}) translate(${-ponsel._x} ${-ponsel._y})`);
      const gl = lerp(ponsel.gulirKe('p-status', 'tanya_jawab', 0.3), ponsel.gulirKe('p-status', 'balasan', 0.5), E.inout(P(tq, tBalas - 0.6, 1.0)));
      ponsel.atur({ layar: 'p-status', gulir: gl, sorot: tq < tTanya ? null : tq < tBalas - 0.2 ? 'tanya_jawab' : 'balasan', ketuk: { kunci: 'kirim_jawaban', u: P(tq, tBalas + 0.4, 0.45) } });
    }
    lenting(chipTanya, tq, tTanya, tSabar - 0.4, l, 10);
    lenting(chipBukti, tq, tBukti, tSabar - 0.4, l, 11);
    lenting(topeng, tq, tTopeng, tSabar - 0.4, l, 12);
    // sabar
    lenting(sabar, tq, tSabar, L.celah.start - 0.3, l, 13);
    lenting(tidakSemua, tq, tTidak, L.celah.start - 0.3, l, 14);
    lenting(praduga, tq, tPraduga, L.celah.start - 0.3, l, 15);
    // celah & tambal
    lenting(celah, tq, L.celah.start + 0.1, 1e9, l, 16);
    lenting(lbCelah, tq, tCelah, 1e9, l, 17);
    lenting(register, tq, tRegister, 1e9, l, 18);
    const uT = E.back(P(tq, tTambal, 0.3));
    tampil(tambal, tq >= tTambal);
    atur(tambal, `translate(880 400) scale(${f2(lerp(1.8, 1, uT))}) rotate(${f1(lerp(-20, -3, uT))}) translate(-880 -400)`);
    aturStempel(stTutup, tq, tTambal + 0.5, -6);
  };
};
