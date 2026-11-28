// ═══════════════════════════════════════════════════════════════════════════
// BABAK 5 · Mengapa kita diam (geladak di laut, papan gabus)
// lima alasan (awan kelabu) dijawab satu per satu -> diam itu mahal:
// 2.402 kasus, 143 negara, 43 persen karena laporan, lebih dari separuh dari
// pegawai, 12 bulan sebelum terbongkar.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s6 = (akar, info) => {
  const L = {
    lima: B('Kalau tandanya terlihat'), a1: B('Takut dibalas'), j1: B('Wajar. / Karena'.replace(' / ', ' ')), a2: B('Sungkan. Dia'), j2: B('Laporan ini tidak bisa'),
    a3: B('Saya belum punya'), j3: B('Anda pelapor, bukan'), a4: B('Percuma.'), j4: B('Setiap laporan punya'), a5: B('Bukan urusan saya'), j5: B('Uang yang hilang'),
    mahal: B('Padahal, diam itu'), p43: B('43 persen'), separuh: B('Dan lebih dari separuh'), bulan: B('Umumnya, kecurangan berjalan'),
  };
  const pg = panggungGeladak(akar, { langit: 'Siang', tiangX: 40, kuat: 0.12 });
  const d = pg.lp[4];
  const ardi = boneka('ardi', d, { x: 300, y: 930 });
  const gadis = boneka('gadis', d, { x: 500, y: 930 });
  const syah = boneka('syahbandar', d, { x: 700, y: 930 });
  const mercu = boneka('mercusuar', d, { x: 880, y: 930 });

  const ALASAN = ['Takut dibalas.', 'Sungkan, dia atasan saya.', 'Belum punya bukti.', 'Percuma.', 'Bukan urusan saya.'];
  const JAWAB = [['Boleh melapor tanpa nama', 'user-x'], ['Tak bisa dibuka akun Perangkat Daerah mana pun', 'lock'], ['Anda pelapor, bukan penyidik', 'search'],
    ['Ada nomor tiket & status yang bisa dipantau', 'ticket'], ['Uang jalan, sekolah, puskesmas: milik Anda', 'school']];
  const judul = labelPapan(d, 1010, 146, 'LIMA ALASAN DIAM', '', { lebar: 420, aksen: '#475569', ukuran: 46, tinggi: 64 });
  const baris = ALASAN.map((a, i) => {
    const y = 232 + i * 88;
    const al = el('g', {}, d);
    const ga = el('g', { filter: 'url(#b2)' }, al);
    kertas(kotak(1010, y, 330, 76, 30), '#9aa3ad', ga, { amp: 1.2 });
    teks(ga, 1175, y + 49, a, { ukuran: 31, tebal: 800, warna: teksDi('#9aa3ad'), jangkar: 'middle', muat: 306, attr: { 'font-style': 'italic' } });
    al._x = 1175; al._y = y + 38;
    const jw = el('g', {}, d);
    const gj = el('g', { filter: 'url(#b2)' }, jw);
    kertas(kotak(1370, y, 500, 76, 8), '#fffdf5', gj, { amp: 0.9 });
    kertas(kotak(1370, y, 12, 76), '#2a9d8f', gj, { amp: 0.3 });
    ikonL(gj, JAWAB[i][1], 1420, y + 38, 40, '#2a9d8f', 3.2);
    const bj = bungkus(JAWAB[i][0], 400, { ukuran: 26, tebal: 800 });
    bj.forEach((b, k) => teks(gj, 1456, y + (bj.length > 1 ? 32 : 47) + k * 28, b, { ukuran: 26, tebal: 800, warna: '#1d3557', muat: 400 }));
    jw._x = 1620; jw._y = y + 38;
    return { al, jw };
  });
  // angka ACFE
  const stMahal = stempel(d, 1440, 330, 'DIAM ITU MAHAL', { ukuran: 86 });
  const acfe = el('g', { filter: 'url(#b3)' }, d);
  kertas(kotak(1250, 430, 380, 190, 8), '#fffdf7', acfe, { amp: 0.9 });
  kertas(kotak(1250, 430, 380, 54, 8), '#1d3557', acfe, { amp: 0.4 });
  teks(acfe, 1440, 470, 'ACFE · 2026', { bebas: true, ukuran: 40, warna: '#f2b45a', jangkar: 'middle', spasi: 2 });
  teksBaris(acfe, 1440, 532, 'Occupational Fraud: A Report to the Nations', { ukuran: 26, tebal: 800, warna: '#1d3557', jangkar: 'middle', lebar: 340, jarak: 32 });
  acfe._x = 1440; acfe._y = 525;
  const kasus = labelPapan(d, 1010, 146, '2.402 KASUS · 143 NEGARA', 'laporan ACFE 2026', { lebar: 640, aksen: '#c1121f', ukuran: 54, ukuranSub: 26, tinggiDasar: 104, ySub: 88 });
  const cincin = cincinPersen(d, 1200, 470, 120, 43, '#2a9d8f');
  const lb43 = labelPapan(d, 1370, 330, 'TERUNGKAP', 'karena ada yang melapor, jauh melampaui audit', { lebar: 470, aksen: '#2a9d8f', ukuran: 52, ukuranSub: 27, tinggiDasar: 104, ySub: 86 });
  const pegawai = el('g', {}, d);
  cakramIkon(pegawai, 1430, 560, 'users', '#1f4ea3', 46);
  taruh(pitaKata(pegawai, 'Lebih dari separuh laporan: dari pegawai sendiri', { lebar: 380, ukuran: 26, warna: '#fffdf5' }), 1680, 560);
  pegawai._x = 1600; pegawai._y = 560;
  const kalender = el('g', { filter: 'url(#b3)' }, d);
  kertas(kotak(1030, 200, 300, 320, 10), '#fffdf5', kalender, { amp: 1 });
  kertas(kotak(1030, 200, 300, 70, 10), '#c1121f', kalender, { amp: 0.6 });
  teks(kalender, 1180, 250, 'BULAN KE-', { bebas: true, ukuran: 40, warna: '#fdf6e3', jangkar: 'middle', spasi: 2 });
  const angkaBulan = teks(kalender, 1180, 460, '1', { bebas: true, ukuran: 190, warna: '#1d3557', jangkar: 'middle' });
  for (const x of [1090, 1270]) kertas(kotak(x - 8, 186, 16, 34, 6), '#475569', kalender, { amp: 0.2 });
  kalender._x = 1180; kalender._y = 360;
  const rugi = el('g', {}, d);
  const tumpukan = Array.from({ length: 12 }, (_, i) => { const g = el('g', { filter: 'url(#bt)' }, rugi); kertas(oval(1560, 600 - i * 26, 70, 18, 24), i % 2 ? '#e9b949' : '#d6a23c', g, { amp: 0.4 }); return g; });
  const lbRugi = labelPapan(rugi, 1420, 200, 'MAKIN LAMA,', 'makin besar kerugiannya', { lebar: 380, aksen: '#c1121f', ukuran: 50, ukuranSub: 28, tinggiDasar: 104, ySub: 86 });

  // ── waktu
  const tA = [L.a1, L.a2, L.a3, L.a4, L.a5].map((x) => x.start), tJ = [L.j1, L.j2, L.j3, L.j4, L.j5].map((x) => x.start + 0.15);
  const tMahal = W(L.mahal, 'mahal'), tKasus = W(L.mahal, 'dua'), tP = L.p43.start - 0.1, tSep = L.separuh.start, tBulan = L.bulan.start, tRugi = W(L.bulan, 'Makin');
  bunyi(L.lima.start + 0.3, 'kertas', 0.5);
  tA.forEach((x) => bunyi(x, 'bisik', 0.3));
  tJ.forEach((x) => bunyi(x, 'pop', 0.5));
  bunyi(tMahal, 'stempel', 0.8); bunyi(W(L.mahal, 'Laporan'), 'kertas', 0.5); bunyi(tKasus, 'kertas', 0.5); bunyi(tP, 'whoosh', 0.4); bunyi(tP + 1.2, 'ping', 0.5); bunyi(tSep, 'pop', 0.5);
  for (let k = 0; k < 11; k++) bunyi(tBulan + 0.6 + k * 0.42, 'tik', 0.35);
  for (let k = 0; k < 6; k++) bunyi(tRugi + k * 0.2, 'klik', 0.3);
  suasana(info.start, { ombak: 0.45, angin: 0.2, camar: 0.3 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const papanK = bidik(1440, 410, 1.3);
    pg.perbarui(t, kunciKamera(t, [[info.start, bidik(800, 540, 1.0)], [L.lima.end, papanK], [L.j5.end, papanK], [L.mahal.start, bidik(1100, 500, 1.02)], [tKasus - 0.4, papanK], [info.end, papanK]]));
    const habis1 = L.mahal.start + 0.4;
    lenting(judul, tq, W(L.lima, 'lima') - 0.1, habis1, l, 1);
    aturStempel(stMahal, tq, tMahal, -5);
    tampil(stMahal, tq >= tMahal && tq < tKasus - 0.25);
    lenting(acfe, tq, W(L.mahal, 'Laporan'), tKasus - 0.25, l, 30);
    baris.forEach((b, i) => { lenting(b.al, tq, tA[i], habis1, l, 2 + i); lenting(b.jw, tq, tJ[i], habis1, l, 8 + i); });
    // angka
    const habis2 = tBulan - 0.3;
    lenting(kasus, tq, tKasus, habis2, l, 20);
    const uC = hidup(tq, tP, habis2, 0.4);
    tampil(cincin, uC > 0.001);
    if (uC > 0.001) { atur(cincin, `translate(1200 470) scale(${f2(uC)}) translate(-1200 -470)`); cincin.isi(E.out(P(tq, tP + 0.2, 1.1))); }
    lenting(lb43, tq, W(L.p43, 'terungkap'), habis2, l, 21);
    lenting(pegawai, tq, tSep, habis2, l, 22);
    // 12 bulan & kerugian
    lenting(kalender, tq, tBulan, 1e9, l, 23);
    angkaBulan.textContent = String(Math.max(1, Math.min(12, 1 + Math.floor((tq - tBulan - 0.5) / 0.42))));
    tampil(rugi, tq >= tRugi - 0.3);
    tumpukan.forEach((g, i) => tampil(g, tq >= tRugi + i * 0.16));
    lenting(lbRugi, tq, tRugi, 1e9, l, 24);
    // tokoh: Ardi mengucapkan alasan, Gadis menjawab
    const lihat = tq > L.lima.end ? 1440 : undefined;
    gerakBoneka(ardi, t, { lihat: kalimatPada('gadis', tq) ? 500 : lihat, miring: kalimatPada('ardi', tq) ? -8 : 0 });
    gerakBoneka(gadis, t, { lihat: kalimatPada('ardi', tq) ? 300 : lihat });
    gerakBoneka(syah, t, { lihat });
    const masuk = E.out(P(tq, L.mahal.start - 1.2, 1.0));
    tampil(mercu.akar, masuk > 0.01);
    gerakBoneka(mercu, t, { x: lerp(-200, 880, masuk), lompat: masuk > 0 && masuk < 1 ? 1 : 0, lihat, kiri: 40 });
  };
};
