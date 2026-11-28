// ═══════════════════════════════════════════════════════════════════════════
// BABAK 8 · Seberapa aman? (geladak sore, papan gabus)
// nama anonim dibuang server -> metadata foto dikupas, PDF tidak ->
// bukti di peti tertutup, kode akses menjadi hash -> hilang = tak bisa
// dipulihkan -> perisai UU 31/2014 Pasal 10 + LPSK -> syarat iktikad baik.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s9 = (akar, info) => {
  const L = {
    aman: B('Tapi, Pak. / Seberapa'.replace(' / ', ' ')), nama: B('Pada mode anonim, nama'), foto: B('Foto dibersihkan'), pdf: B('Tapi PDF tidak bisa'),
    peti: B('Bukti disimpan di penyimpanan'), hilang: B('Karena itu, / kalau'.replace(' / ', ' ')), hukum: B('Bagaimana kalau perkaranya'),
    uu: B('Undang-Undang Nomor 31 Tahun 2014'), syarat: B('Syaratnya satu'),
  };
  const pg = panggungGeladak(akar, { langit: 'Sore', tiangX: 40, kuat: 0.1 });
  const d = pg.lp[4];
  const udin = boneka('udin', d, { x: 260, y: 930 });
  const ardi = boneka('ardi', d, { x: 440, y: 930 });
  const gadis = boneka('gadis', d, { x: 610, y: 930 });
  const syah = boneka('syahbandar', d, { x: 780, y: 930 });
  const mercu = boneka('mercusuar', d, { x: 90, y: 930 });
  tampil(mercu.akar, false);

  // ── 1. nama dibuang server
  const server = cakramIkon(d, 1620, 400, 'server', '#1d3557', 110);
  const kartuNama = el('g', {}, d);
  const kn = el('g', { filter: 'url(#b2)' }, kartuNama);
  kertas(kotak(-150, -60, 300, 120, 8), '#fffdf5', kn, { amp: 0.8 });
  kertas(kotak(-150, -60, 300, 36, 8), '#6a2c70', kn, { amp: 0.4 });
  teks(kn, 0, -33, 'NAMA PELAPOR', { bebas: true, ukuran: 30, warna: '#fdf6e3', jangkar: 'middle', spasi: 2 });
  teks(kn, 0, 34, 'Udin', { ukuran: 40, tebal: 800, warna: '#1d3557', jangkar: 'middle' });
  const potongan = Array.from({ length: 6 }, (_, i) => { const g = kertas(kotak(-24, -8, 48, 16, 2), i % 2 ? '#fffdf5' : '#e9d8f0', d, { amp: 0.4 }); return g; });
  const stBuang = stempel(d, 1620, 600, 'DIBUANG SERVER', { ukuran: 46 });
  const lbBukan = taruh(pitaKata(d, 'Bukan disembunyikan: tidak disimpan sama sekali', { lebar: 420, ukuran: 28, warna: '#fde68a' }), 1200, 600);

  // ── 2. metadata foto & PDF
  const foto = fotoCetak(d, 'perahu_aceh', 1200, 180, 420, 300, { ket: 'Foto bukti', ukuranKet: 22 });
  const META = [['map-pin', 'lokasi'], ['smartphone', 'jenis ponsel'], ['clock', 'waktu']];
  const label = META.map(([ik, isi], i) => {
    const g = el('g', {}, d);
    const gg = el('g', { filter: 'url(#b2)' }, g);
    const x = 1230 + (i % 2) * 190, y = 214 + i * 72;
    kertas(kotak(x, y, 280, 56, 28), '#ffe5e5', gg, { amp: 0.6 });
    ikonL(gg, ik, x + 34, y + 28, 32, '#c1121f', 3);
    teks(gg, x + 60, y + 39, isi, { ukuran: 28, tebal: 800, warna: '#9d0208', muat: 210 });
    g._x = x + 140; g._y = y + 28;
    return g;
  });
  const stBersih = stempel(d, 1410, 560, 'METADATA DIBERSIHKAN', { ukuran: 46, warna: '#2a6f3a' });
  const pdf = el('g', {}, d);
  const dk = dokumen(pdf, 1450, 160, 330, 400, 'PDF', { pita: '#c1121f', ukuran: 52, baris: 6 });
  const penyusun = el('g', { filter: 'url(#bt)' }, pdf);
  kertas(kotak(1430, 430, 370, 60, 30), '#fde68a', penyusun, { amp: 0.6 });
  teks(penyusun, 1615, 470, 'Penyusun: nama Anda', { ukuran: 28, tebal: 800, warna: '#9d0208', jangkar: 'middle', muat: 340 });
  pdf._x = 1615; pdf._y = 360;
  const stTidak = stempel(d, 1615, 595, 'TIDAK BISA DIBERSIHKAN', { ukuran: 38 });
  const tangkap = el('g', {}, d);
  cakramIkon(tangkap, 1180, 330, 'image', '#2a9d8f', 70);
  taruh(pitaKata(tangkap, 'Kirim tangkapan layarnya sebagai gambar', { lebar: 380, ukuran: 28, warna: '#d8f3dc' }), 1180, 500);
  tangkap._x = 1180; tangkap._y = 400;

  // ── 3. peti bukti & kode akses menjadi hash
  const peti = petiBukti(d, 1180, 470, 1.05);
  const lbPeti = taruh(pitaKata(d, 'Penyimpanan tertutup', { lebar: 320, ukuran: 30, warna: '#fffdf5' }), 1180, 620);
  const kode = el('g', { filter: 'url(#b2)' }, d);
  kertas(kotak(1430, 200, 400, 110, 8), '#fde68a', kode, { amp: 0.8 });
  teks(kode, 1630, 236, 'KODE AKSES', { bebas: true, ukuran: 32, warna: '#1d3557', jangkar: 'middle', spasi: 2 });
  const isiKode = teks(kode, 1630, 290, 'GVI7AXKY', { mono: true, ukuran: 40, tebal: 800, warna: '#9d0208', jangkar: 'middle', spasi: 3, muat: 370 });
  kode._x = 1630; kode._y = 255;
  const tidakTerbaca = labelPapan(d, 1430, 360, 'TAK TERBACA', 'oleh siapa pun, termasuk Inspektorat', { lebar: 400, aksen: '#1d3557', ukuran: 48, ukuranSub: 27, tinggiDasar: 104, ySub: 86 });
  const stPulih = stempel(d, 1630, 590, 'HILANG = TAK BISA DIPULIHKAN', { ukuran: 36 });

  // ── 4. perisai pelapor
  const tameng = perisai(d, 1200, 400, 1.15, '#1f4ea3');
  const lbUU = labelPapan(d, 1400, 200, 'UU 31/2014 · PASAL 10', 'Perlindungan Saksi dan Korban', { lebar: 460, aksen: '#1f4ea3', ukuran: 46, ukuranSub: 27, tinggiDasar: 104, ySub: 86 });
  const chipTuntut = taruh(pitaKata(d, 'Pelapor tidak dapat dituntut, pidana maupun perdata, atas laporannya', { lebar: 440, ukuran: 27, warna: '#fffdf5' }), 1630, 410);
  const chipLPSK = taruh(pitaKata(d, 'LPSK dapat memberi perlindungan', { lebar: 440, ukuran: 27, warna: '#d8f3dc' }), 1630, 540);
  const stIktikad = stempel(d, 1200, 640, 'IKTIKAD BAIK', { ukuran: 56, warna: '#2a6f3a' });
  const fitnah = el('g', {}, d);
  taruh(pitaKata(fitnah, 'bukan untuk yang memfitnah', { lebar: 400, ukuran: 30, warna: '#ffe5e5' }), 1630, 640);
  fitnah._x = 1630; fitnah._y = 640;

  // ── waktu
  const tNama = W(L.nama, 'nama'), tBuang = W(L.nama, 'membuangnya'), tBukan = W(L.nama, 'Bukan');
  const tFoto = L.foto.start, tMeta = [W(L.foto, 'lokasi'), W(L.foto, 'jenis'), W(L.foto, 'waktu')], tPdf = L.pdf.start, tPenyusun = W(L.pdf, 'nama'), tTangkap = W(L.pdf, 'tangkapan');
  const tPeti = L.peti.start, tKode = W(L.peti, 'Kode'), tHash = W(L.peti, 'apa'), tBaca = W(L.peti, 'tak'), tPulih = W(L.hilang, 'dipulihkan');
  const tUU = W(L.uu, 'Undang'), tTuntut = W(L.uu, 'pelapor'), tLPSK = W(L.uu, 'El-Pe-Es-Ka'), tIktikad = W(L.syarat, 'iktikad'), tFitnah = W(L.syarat, 'memfitnah');
  bunyi(tNama, 'kertas', 0.5); bunyi(tBuang, 'sobek', 0.7); bunyi(tBuang + 0.3, 'stempel', 0.6);
  bunyi(tFoto, 'kertas', 0.5); tMeta.forEach((x) => bunyi(x + 0.6, 'hapus', 0.5)); bunyi(tMeta[2] + 1.2, 'stempel', 0.6);
  bunyi(tPdf, 'kertas', 0.5); bunyi(W(L.pdf, 'tidak'), 'stempel', 0.6); bunyi(tTangkap, 'klik', 0.5);
  bunyi(tPeti, 'kunci', 0.8); bunyi(tHash, 'hapus', 0.6); bunyi(tPulih, 'stempel', 0.7);
  bunyi(tUU, 'boom', 0.35); bunyi(tTuntut, 'pop', 0.5); bunyi(tLPSK, 'pop', 0.5); bunyi(tIktikad, 'stempel', 0.8); bunyi(tFitnah, 'pop', 0.5);
  suasana(info.start, { ombak: 0.45, angin: 0.2, camar: 0.25 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const papanK = bidik(1440, 410, 1.26);
    pg.perbarui(t, kunciKamera(t, [[info.start, bidik(800, 540, 1.0)], [L.aman.end, bidik(800, 540, 1.0)], [tNama - 0.3, papanK], [L.hukum.start, bidik(1000, 500, 1.02)], [tUU - 0.3, papanK], [info.end, papanK]]));
    // 1. nama
    const h1 = tFoto - 0.3;
    lenting(server, tq, tNama, h1, l, 1);
    const masuk = E.inout(P(tq, tNama, tBuang - tNama));
    const ada = tq >= tNama && tq < tBuang + 0.05;
    tampil(kartuNama, ada);
    if (ada) atur(kartuNama, `translate(${f1(lerp(1150, 1600, masuk))} ${f1(lerp(260, 380, masuk))}) rotate(${f1(lerp(-6, 8, masuk))}) scale(${f2(1 - 0.4 * masuk)})`);
    potongan.forEach((g, i) => { const u = P(tq, tBuang, 1.2); tampil(g, u > 0 && u < 1 && tq < h1); atur(g, `translate(${f1(1620 + (i - 2.5) * 30 + u * (i - 2.5) * 40)} ${f1(470 + u * 260 + (i % 2) * 20)}) rotate(${f1(u * (i - 2.5) * 70)})`); });
    aturStempel(stBuang, tq, tBuang + 0.3, -5); tampil(stBuang, tq >= tBuang + 0.3 && tq < h1);
    lenting(lbBukan, tq, tBukan, h1, l, 2);
    // 2. foto & pdf
    const h2 = tPeti - 0.3;
    const uF = E.back(P(tq, tFoto, 0.35));
    tampil(foto, tq >= tFoto && tq < tPdf - 0.1);
    atur(foto, `translate(${foto._cx} ${foto._cy}) rotate(${f1(-3 + (1 - uF) * 14)}) scale(${f2(uF)}) translate(${-foto._cx} ${-foto._cy})`);
    label.forEach((g, i) => {
      const t0 = tFoto + 0.5 + i * 0.12, kupas = P(tq, tMeta[i] + 0.15, 0.6);
      tampil(g, tq >= t0 && kupas < 1 && tq < tPdf - 0.1);
      atur(g, `translate(${f1(kupas * 500)} ${f1(-kupas * 160)}) rotate(${f1(kupas * 30)} ${g._x} ${g._y}) ${getar(60 + i, l, g._x, g._y)}`);
    });
    aturStempel(stBersih, tq, tMeta[2] + 1.2, -6); tampil(stBersih, tq >= tMeta[2] + 1.2 && tq < tPdf - 0.1);
    lenting(pdf, tq, tPdf, h2, l, 3);
    if (tq >= tPenyusun) atur(penyusun, `translate(0 0) ${getar(66, l, 1615, 460, 0.6)}`);
    aturStempel(stTidak, tq, W(L.pdf, 'tidak'), -4); tampil(stTidak, tq >= W(L.pdf, 'tidak') && tq < h2);
    lenting(tangkap, tq, tTangkap, h2, l, 4);
    // 3. peti & kode
    const h3 = tUU - 0.3;
    lenting(peti, tq, tPeti, h3, l, 5);
    lenting(lbPeti, tq, tPeti + 0.3, h3, l, 6);
    lenting(kode, tq, tKode, h3, l, 7);
    if (tq >= tHash) { const r = acak(langkahDari(t) % 3 + 7); isiKode.textContent = tq < tHash + 0.8 ? Array.from({ length: 8 }, () => 'X7#$%QZ9&@'[Math.floor(r() * 10)]).join('') : '$2y$12$9kQ…'; }
    else isiKode.textContent = 'GVI7AXKY';
    lenting(tidakTerbaca, tq, tBaca, h3, l, 8);
    aturStempel(stPulih, tq, tPulih, -4); tampil(stPulih, tq >= tPulih && tq < h3);
    // 4. perisai
    lenting(tameng, tq, tUU, 1e9, l, 9);
    lenting(lbUU, tq, tUU + 0.2, 1e9, l, 10);
    lenting(chipTuntut, tq, tTuntut, 1e9, l, 11);
    lenting(chipLPSK, tq, tLPSK, 1e9, l, 12);
    aturStempel(stIktikad, tq, tIktikad, -6);
    lenting(fitnah, tq, tFitnah, 1e9, l, 13);
    // tokoh
    const lihat = tq > tNama - 0.3 ? 1440 : undefined;
    gerakBoneka(udin, t, { lihat: tq < L.aman.end ? 780 : lihat, miring: tq < L.aman.end ? -8 : 0 });
    gerakBoneka(ardi, t, { lihat });
    gerakBoneka(gadis, t, { lihat });
    gerakBoneka(syah, t, { lihat: tq < L.nama.start ? 260 : lihat });
    const mm = hidup(tq, L.peti.start - 1.2, L.hilang.end + 0.5, 0.8, 0.6);
    tampil(mercu.akar, mm > 0.01);
    gerakBoneka(mercu, t, { x: lerp(-250, 90, Math.min(1, mm)), lompat: mm > 0.02 && mm < 0.98 ? 1 : 0, lihat, kiri: 40 });
  };
};
