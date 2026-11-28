// ═══════════════════════════════════════════════════════════════════════════
// BABAK 4 · Membaca rembesan (palka siang)
// air merembes di dinding lambung: tiap rembesan satu tanda bahaya ->
// gaya hidup = tanda paling sering (ACFE 2026) -> 84 persen -> area rawan
// pantauan KPK -> "layak dilaporkan".
// ═══════════════════════════════════════════════════════════════════════════
/** Cincin persentase kertas; .isi(u) menggambar 0..persen. */
function cincinPersen(induk, x, y, r, persen, warna = '#c1121f') {
  const g = el('g', { filter: 'url(#b3)' }, induk);
  kertas(oval(x, y, r + 26, r + 26, 50), '#fffdf5', g, { amp: 1 });
  el('circle', { cx: x, cy: y, r, fill: 'none', stroke: '#e2d6bf', 'stroke-width': 34 }, g);
  const busur = el('circle', { cx: x, cy: y, r, fill: 'none', stroke: warna, 'stroke-width': 34, transform: `rotate(-90 ${x} ${y})` }, g);
  const keliling = 2 * Math.PI * r;
  busur.setAttribute('stroke-dasharray', `0 ${keliling}`);
  const angka = teks(g, x, y + 26, '0%', { bebas: true, ukuran: 86, warna: '#1d3557', jangkar: 'middle' });
  g.isi = (u) => { const v = persen * clamp(u); busur.setAttribute('stroke-dasharray', `${f1((keliling * v) / 100)} ${f1(keliling)}`); angka.textContent = Math.round(v) + '%'; };
  g.isi(0);
  g._x = x; g._y = y;
  return g;
}

window.ADEGAN.s5 = (akar, info) => {
  const L = {
    rembes: B('Kecurangan jarang terlihat'), kertas: B('Pekerjaan selesai'), harga: B('Harga jauh di atas'), pungut: B('Pungutan tanpa kuitansi'),
    gaya: B('Dan gaya hidup'), persen: B('84 persen'), kpk: B('KPK juga memetakan'), layak: B('Satu tanda belum tentu'),
  };
  const pk = panggungPalka(akar, { lenteraX: 2400, tongX: -700, petiX: 2400, gelap: 0.12 });
  tampil(pk.lubang, false); tampil(pk.lentera, false);
  const d = pk.depan;
  // cahaya siang dari palkah atas
  el('path', { d: 'M520 -40 L760 -40 L980 820 L360 820 Z', fill: '#fff6d8', opacity: 0.22 }, pk.tengah);
  const syah = boneka('syahbandar', d, { x: 120, y: 840 });
  const gadis = boneka('gadis', d, { x: 300, y: 840 });
  const ardi = boneka('ardi', d, { x: 470, y: 840 });
  const mercu = boneka('mercusuar', d, { x: 650, y: 840 });

  // ── rembesan + tanda bahaya
  const TANDA = [
    ['Selesai di atas kertas, tidak di lapangan', 'file-warning', 880, 190],
    ['Harga jauh di atas pasaran', 'trending-up', 1340, 170],
    ['Pemenang yang itu-itu saja', 'users', 1700, 300],
    ['Pungutan tanpa kuitansi', 'receipt', 900, 470],
    ['Tak pernah mau cuti, pekerjaannya tak boleh disentuh', 'lock', 1330, 450],
    ['Gaya hidup jauh melampaui penghasilan', 'gift', 1250, 660],
  ];
  const rembesan = TANDA.map(([isi, ik, x, y], i) => {
    const g = el('g', {}, d);
    const sx = x - 170;
    const noda = el('g', { opacity: 0.9 }, g);
    kertas(oval(sx, y, 66, 58, 30), '#1f2a33', noda, { amp: 2.4, langkah: 6 });
    kertas(oval(sx - 6, y - 4, 50, 42, 26), '#2c4a5e', noda, { amp: 1.8, langkah: 6 });
    kertas([[sx - 16, y + 40], [sx + 14, y + 40], [sx + 6, y + 170], [sx - 4, y + 170]], '#1f2a33', noda, { amp: 1.2 });
    const tetes = [0, 1, 2].map(() => kertas([[0, 0], [6, 12], [0, 18], [-6, 12]], '#8fd0f0', g, { amp: 0.2 }));
    const kartuT = el('g', {}, g);
    const merah = i === 5;
    cakramIkon(kartuT, sx, y - 4, ik, merah ? '#c1121f' : '#1d3557', 40);
    taruh(pitaKata(kartuT, isi, { lebar: 330, ukuran: 30, warna: merah ? '#ffe5e5' : '#fffdf5' }), x + 40, y - 4);
    kartuT._x = x - 40; kartuT._y = y;
    g.noda = noda; g.tetes = tetes; g.kartuT = kartuT; g._x = sx; g._y = y;
    return g;
  });
  const stSering = stempel(d, 1250, 560, 'TANDA PALING SERING', { ukuran: 40 });
  const laporan = el('g', { filter: 'url(#b3)' }, d);
  kertas(kotak(1560, 520, 300, 220, 6), '#fffdf7', laporan, { amp: 0.9 });
  kertas(kotak(1560, 520, 300, 50, 6), '#1d3557', laporan, { amp: 0.4 });
  teks(laporan, 1710, 556, 'ACFE · 2026', { bebas: true, ukuran: 36, warna: '#f2b45a', jangkar: 'middle', spasi: 2 });
  teksBaris(laporan, 1710, 610, 'Occupational Fraud: A Report to the Nations', { ukuran: 22, tebal: 800, warna: '#1d3557', jangkar: 'middle', lebar: 260, jarak: 28 });
  laporan._x = 1710; laporan._y = 630;
  const cincin = cincinPersen(d, 1200, 400, 150, 84);
  const lbCincin = labelPapan(d, 1420, 300, 'PELAKU', 'sudah menunjukkan setidaknya satu tanda sebelum ketahuan', { lebar: 430, aksen: '#c1121f', ukuran: 52, ukuranSub: 28, tinggiDasar: 104, ySub: 86 });
  // area rawan pantauan KPK
  const AREA = [['Penganggaran', 'receipt-text'], ['Pengadaan barang dan jasa', 'construction'], ['Perizinan', 'file-text'], ['Manajemen ASN', 'users'], ['Aset daerah', 'landmark']];
  const judulKPK = labelPapan(d, 860, 150, 'AREA RAWAN', 'dipetakan KPK di pemerintah daerah, antara lain', { lebar: 620, aksen: '#1f4ea3', ukuran: 52, ukuranSub: 28, tinggiDasar: 104, ySub: 86 });
  const area = AREA.map(([isi, ik], i) => {
    const g = el('g', {}, d);
    const x = 880 + i * 225, y = 400 + (i % 2) * 130;
    cakramIkon(g, x, y, ik, '#1f4ea3', 66);
    taruh(pitaKata(g, isi, { lebar: 215, ukuran: 28, warna: '#fffdf5' }), x, y + 112);
    g._x = x; g._y = y + 40;
    return g;
  });
  const kaca = cakramIkon(d, 1240, 330, 'search', '#1d3557', 110);
  const stLayak = stempel(d, 1240, 560, 'LAYAK DILAPORKAN', { ukuran: 60, warna: '#2a6f3a' });

  // ── waktu
  const tRembes = W(L.rembes, 'rembesannya');
  const tT = [L.kertas.start, W(L.harga, 'Harga'), W(L.harga, 'Pemenang'), L.pungut.start, W(L.pungut, 'Pegawai'), L.gaya.start + 0.1];
  const tSering = W(L.gaya, 'paling'), tACFE = W(L.gaya, 'A-Ce-Ef-E');
  const tPersen = L.persen.start - 0.1, tKPK = L.kpk.start, tArea = [W(L.kpk, 'penganggaran'), W(L.kpk, 'pengadaan'), W(L.kpk, 'perizinan'), W(L.kpk, 'manajemen'), W(L.kpk, 'aset')];
  const tKaca = L.layak.start, tLayak = W(L.layak, 'layak');
  bunyi(tRembes, 'tetes', 0.6);
  tT.forEach((x, i) => { bunyi(x - 0.2, 'tetes', 0.5); bunyi(x + 0.1, 'pop', i === 5 ? 0.6 : 0.4); });
  bunyi(tSering, 'stempel', 0.7); bunyi(tACFE, 'kertas', 0.5);
  bunyi(tPersen, 'whoosh', 0.4); bunyi(tPersen + 1.2, 'ping', 0.5);
  bunyi(tKPK, 'kertas', 0.5); tArea.forEach((x) => bunyi(x, 'pop', 0.4));
  bunyi(tKaca, 'desir', 0.5); bunyi(tLayak, 'stempel', 0.8);
  for (let k = 0; k < 18; k++) bunyi(info.isi + 0.8 + k * 2.1, 'tetes', 0.22);
  suasana(info.start, { ombak: 0.2 });

  return (t) => {
    const tq = tStop(t), l = langkahDari(t);
    const dinding = bidik(1290, 430, 1.1);
    pk.perbarui(t, kunciKamera(t, [[info.start, bidik(700, 520, 1.0)], [L.rembes.end, bidik(760, 500, 1.0)], [L.kertas.start, dinding], [L.gaya.start + 0.2, dinding],
      [L.gaya.start + 0.8, bidik(1300, 520, 1.25)], [L.persen.start - 0.3, bidik(1300, 520, 1.25)], [L.persen.start + 0.3, dinding], [info.end, dinding]]), 0.03, 0);
    const habis = L.persen.start - 0.25;
    rembesan.forEach((g, i) => {
      const t0 = tT[i];
      const ada = tq >= t0 - 0.6 && tq < habis;
      tampil(g, ada);
      if (!ada) return;
      const uN = E.out(P(tq, t0 - 0.6, 0.8));
      atur(g.noda, `translate(${g._x} ${g._y}) scale(${f2(0.3 + 0.7 * uN)}) translate(${-g._x} ${-g._y})`);
      g.tetes.forEach((tp, k) => { const u = ((tq * 0.9 + k / 3 + i * 0.13) % 1); atur(tp, `translate(${f1(g._x + (k - 1) * 8)} ${f1(g._y + 150 + u * 200)}) scale(${f2(1 - u * 0.4)})`); });
      lenting(g.kartuT, tq, t0, 1e9, l, 1 + i);
    });
    aturStempel(stSering, tq, tSering, -5);
    tampil(stSering, tq >= tSering && tq < habis);
    lenting(laporan, tq, tACFE, habis, l, 10);
    // 84 persen
    const uC = hidup(tq, tPersen, tKPK - 0.3, 0.4);
    tampil(cincin, uC > 0.001);
    if (uC > 0.001) { atur(cincin, `translate(1200 400) scale(${f2(uC)}) translate(-1200 -400)`); cincin.isi(E.out(P(tq, tPersen + 0.2, 1.1))); }
    lenting(lbCincin, tq, W(L.persen, 'pelaku'), tKPK - 0.3, l, 11);
    // area rawan
    lenting(judulKPK, tq, tKPK, tKaca - 0.3, l, 12);
    area.forEach((g, i) => lenting(g, tq, tArea[i], tKaca - 0.3, l, 13 + i));
    lenting(kaca, tq, tKaca, 1e9, l, 20);
    aturStempel(stLayak, tq, tLayak, -6);
    // tokoh
    const lihat = tq > L.kertas.start ? 1250 : undefined;
    gerakBoneka(syah, t, { lihat });
    gerakBoneka(gadis, t, { lihat, kanan: tq > L.kertas.start && tq < L.pungut.end && kalimatPada('gadis', tq) ? -96 : undefined });
    gerakBoneka(ardi, t, { lihat });
    gerakBoneka(mercu, t, { lihat, kiri: 40 });
  };
};
