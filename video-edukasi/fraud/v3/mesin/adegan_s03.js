// ═══════════════════════════════════════════════════════════════════════════
// BABAK 2 · Mengapa orang berbuat curang (palka malam, lentera)
// buku Cressey -> segitiga: tekanan, kesempatan, rasionalisasi -> Si Tikus
// mengucapkan pembenarannya -> "sudah biasa" dicoret -> kesempatan digembok,
// lentera Penjaga Mercusuar menyorot Si Tikus.
// ═══════════════════════════════════════════════════════════════════════════
window.ADEGAN.s3 = (akar, info) => {
  const L = {
    tanya: B('Kenapa orang yang tadinya'), cressey: B('Kriminolog Donald'), tk: B('Tekanan: utang'), ras: B('Dan rasionalisasi'),
    pinjam: B('Cuma pinjam'), semua: B('Semua juga begitu'), terima: B('Ini kan cuma uang'), biasa: B('Kalimat paling berbahaya'),
    tutup: B('Dari tiga sisi itu'), kes: B('Kesempatan. // Dan'.replace(' // ', ' ')), eh: B('Eh?!'),
  };
  const pk = panggungPalka(akar, { lenteraX: 560, tongX: -620, petiX: 2300, gelap: 0.48 });
  tampil(pk.lubang, false);
  const d = pk.depan;
  const ardi = boneka('ardi', d, { x: 250, y: 840 });
  const gadis = boneka('gadis', d, { x: 430, y: 840 });
  const mercu = boneka('mercusuar', d, { x: 640, y: 840 });
  const syah = boneka('syahbandar', d, { x: 60, y: 840 });
  const tikus = siTikus(d);

  // ── segitiga kecurangan
  const A = [1300, 170], Bk = [940, 690], Ck = [1660, 690];
  const segi = el('g', {}, d);
  const warnaSisi = ['#f4a261', '#c1121f', '#457b9d'];
  const sisi = [[A, Bk], [Bk, Ck], [Ck, A]].map(([p, q], i) => {
    const g = el('g', { filter: 'url(#b2)' }, segi);
    const nx = -(q[1] - p[1]), ny = q[0] - p[0], n = Math.hypot(nx, ny);
    const o = [(nx / n) * 40, (ny / n) * 40];
    kertas([[p[0], p[1]], [q[0], q[1]], [q[0] + o[0], q[1] + o[1]], [p[0] + o[0], p[1] + o[1]]], warnaSisi[i], g, { amp: 0.7 });
    g._x = (p[0] + q[0]) / 2; g._y = (p[1] + q[1]) / 2;
    return g;
  });
  const lbT = labelPapan(segi, 760, 300, 'TEKANAN', '', { lebar: 250, aksen: warnaSisi[0], ukuran: 46, tinggi: 70 });
  const lbK = labelPapan(segi, 1150, 740, 'KESEMPATAN', '', { lebar: 300, aksen: warnaSisi[1], ukuran: 46, tinggi: 70 });
  const lbR = labelPapan(segi, 1520, 300, 'RASIONALISASI', '', { lebar: 330, aksen: warnaSisi[2], ukuran: 46, tinggi: 70 });
  const chipT = [['utang', 'coins'], ['gaya hidup', 'gift'], ['target tak masuk akal', 'trending-up']].map(([isi, ik], i) => {
    const g = el('g', {}, segi);
    cakramIkon(g, 790, 430 + i * 92, ik, '#f4a261', 34);
    taruh(pitaKata(g, isi, { lebar: 190, ukuran: 24, warna: '#fffdf5', tinggi: 56 }), 920, 430 + i * 92);
    g._x = 860; g._y = 430 + i * 92;
    return g;
  });
  const chipK = [['pengawasan longgar', 'eye-off'], ['satu orang memegang semua kunci', 'key-round']].map(([isi, ik], i) => {
    const g = el('g', {}, segi);
    const x = 1010 + i * 330;
    cakramIkon(g, x, 860, ik, '#c1121f', 34);
    taruh(pitaKata(g, isi, { lebar: 250, ukuran: 23, warna: '#fffdf5', tinggi: 56 }), x + 158, 860);
    g._x = x + 120; g._y = 860;
    return g;
  });
  // buku Cressey di tengah segitiga
  const buku = el('g', { filter: 'url(#b3)' }, segi);
  kertas(kotak(1170, 330, 260, 300, 8), '#7f1d1d', buku, { amp: 1 });
  kertas(kotak(1170, 330, 22, 300), '#5c1414', buku, { amp: 0.4 });
  teksBaris(buku, 1310, 400, "OTHER PEOPLE'S MONEY", { bebas: true, ukuran: 40, warna: '#f2b45a', jangkar: 'middle', lebar: 220, jarak: 40 });
  teks(buku, 1310, 520, 'Donald R. Cressey', { ukuran: 22, tebal: 800, warna: '#fdf6e3', jangkar: 'middle', muat: 220 });
  teks(buku, 1310, 560, '1953', { bebas: true, ukuran: 40, warna: '#fdf6e3', jangkar: 'middle' });
  buku._x = 1300; buku._y = 480;
  const tiga = taruh(pitaKata(segi, 'tiga hal yang hampir selalu hadir bersamaan', { lebar: 300, ukuran: 24, warna: '#fde68a' }), 1300, 680);
  // gelembung pembenaran Si Tikus
  const KAL = ['Cuma pinjam. Nanti dikembalikan.', 'Semua juga begitu.', 'Ini kan cuma uang terima kasih.'];
  const gel = KAL.map((isi) => gelembung(d, 1730, 610, isi, { lebar: 330, ukuran: 30, dx: -200, miring: true }));
  gel.forEach((g) => { g._x = 1600; g._y = 520; });
  const stBiasa = stempel(d, 1300, 470, 'SUDAH BIASA', { ukuran: 70 });
  const xBiasa = silang(d, 1300, 470, 150);
  // gembok kesempatan + sorot lentera
  const gembok = cakramIkon(d, 1300, 700, 'lock', '#1d3557', 56);
  const sorotan = el('path', { d: 'M560 490 L2000 430 L2000 930 L572 540 Z', fill: '#fff3b0', opacity: 0 }, d);
  d.insertBefore(sorotan, tikus.akar);
  const chipLihat = taruh(pitaKata(d, 'ADA YANG MELIHAT, DAN BERANI BICARA', { lebar: 380, ukuran: 34, warna: '#1d3557' }), 1300, 470);

  // ── waktu
  const tBuku = W(L.cressey, 'Kresi'), tTiga = W(L.cressey, 'tiga');
  const tT = W(L.tk, 'Tekanan'), tTc = [W(L.tk, 'utang'), W(L.tk, 'gaya'), W(L.tk, 'target')], tK = W(L.tk, 'Kesempatan'), tKc = [W(L.tk, 'pengawasan'), W(L.tk, 'satu')];
  const tR = W(L.ras, 'rasionalisasi'), tTikus = L.ras.end - 0.3;
  const tGel = [L.pinjam.start, L.semua.start, L.terima.start];
  const tBiasa = W(L.biasa, 'sudah'), tX = W(L.biasa, 'biasa') + 0.5;
  const tKunci = L.kes.start + 0.15, tLihat = W(L.kes, 'melihat'), tBicara = W(L.kes, 'bicara');
  bunyi(tBuku, 'kertas', 0.6); bunyi(tTiga, 'pop', 0.4);
  bunyi(tT, 'pop', 0.5); tTc.forEach((x) => bunyi(x, 'tik', 0.4)); bunyi(tK, 'pop', 0.5); tKc.forEach((x) => bunyi(x, 'tik', 0.4)); bunyi(tR, 'pop', 0.5);
  bunyi(tTikus, 'cicit', 0.5);
  tGel.forEach((x) => bunyi(x - 0.1, 'bisik', 0.3));
  bunyi(tBiasa, 'stempel', 0.8); bunyi(tX, 'sobek', 0.5);
  bunyi(tKunci, 'kunci', 0.8); bunyi(tLihat - 0.2, 'desir', 0.6); bunyi(L.eh.start - 0.1, 'cicit', 0.8);
  suasana(info.start, { ombak: 0.18, angin: 0.1 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const segiK = bidik(1300, 520, 1.12), tikusK = bidik(1560, 560, 1.18);
    pk.perbarui(t, kunciKamera(t, [[info.start, bidik(800, 520, 1.0)], [L.tanya.end, bidik(800, 520, 1.0)], [tBuku - 0.3, segiK], [tTikus - 0.4, segiK],
      [L.pinjam.start, tikusK], [L.terima.end + 0.2, tikusK], [tBiasa - 0.3, segiK], [L.tutup.start, bidik(1000, 540, 1.0)], [L.eh.end, bidik(1000, 540, 1.0)]]), 0, 0);
    // buku & tiga hal
    lenting(buku, tq, tBuku, tT - 0.3, l, 1);
    lenting(tiga, tq, tTiga, tT - 0.3, l, 2);
    // segitiga
    sisi.forEach((g, i) => lenting(g, tq, [tT, tK, tR][i], 1e9, l, 3 + i));
    lenting(lbT, tq, tT, 1e9, l, 6); lenting(lbK, tq, tK, 1e9, l, 7); lenting(lbR, tq, tR, 1e9, l, 8);
    chipT.forEach((g, i) => lenting(g, tq, tTc[i], 1e9, l, 10 + i));
    chipK.forEach((g, i) => lenting(g, tq, tKc[i], 1e9, l, 14 + i));
    // Si Tikus
    const datang = E.out(P(tq, tTikus, 0.8));
    tampil(tikus.akar, tq >= tTikus);
    const kaget = tq >= L.eh.start - 0.15;
    gerakTikus(tikus, t, { x: lerp(2150, 1760, datang), y: 800, s: 1.05, hadap: -1, lari: datang > 0 && datang < 1 ? 1 : 0, takut: kaget ? E.out(P(tq, L.eh.start - 0.15, 0.25)) : 0, lihat: 700, tanpaBor: false });
    gel.forEach((g, i) => lenting(g, tq, tGel[i] - 0.05, (i < 2 ? tGel[i + 1] : L.terima.end + 0.5) - 0.1, l, 20 + i));
    // sudah biasa
    aturStempel(stBiasa, tq, tBiasa, -6);
    tampil(stBiasa, tq >= tBiasa && tq < L.tutup.start);
    tampil(xBiasa, tq >= tX && tq < L.tutup.start);
    // kesempatan digembok, sisi kesempatan berdenyut
    lenting(gembok, tq, tKunci, 1e9, l, 30);
    if (tq >= tKunci) sisi[1].setAttribute('opacity', l % 6 < 3 ? 1 : 0.7);
    const uS = clamp(P(tq, tLihat - 0.3, 0.4));
    sorotan.setAttribute('opacity', f2(0.42 * uS * (0.85 + 0.15 * Math.sin(tq * 9))));
    lenting(chipLihat, tq, tBicara, 1e9, l, 31);
    // tokoh
    const lihatSegi = tq > tBuku - 0.3 ? 1300 : undefined;
    gerakBoneka(ardi, t, { lihat: tq > L.pinjam.start - 0.3 && tq < L.terima.end ? 1760 : lihatSegi, miring: tq < L.tanya.end ? 8 : 0 });
    gerakBoneka(gadis, t, { lihat: tq > L.pinjam.start - 0.3 && tq < L.terima.end ? 1760 : lihatSegi });
    gerakBoneka(mercu, t, { kiri: tq > tLihat - 0.4 ? 150 : 40, lihat: tq > tLihat - 0.4 ? 1760 : lihatSegi, kanan: tq > tK && tq < L.tk.end ? -96 : undefined });
    gerakBoneka(syah, t, { lihat: 1300 });
  };
};
