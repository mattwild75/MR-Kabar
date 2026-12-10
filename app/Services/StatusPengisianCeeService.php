<?php

namespace App\Services;

use App\Models\CeeJawaban;
use App\Models\CeeKelemahanDokumen;
use App\Models\CeePertanyaan;
use App\Models\CeeRtp;
use App\Models\CeeSimpulan;
use App\Models\CeeUnsur;
use App\Models\Opd;
use Illuminate\Support\Collection;

/**
 * Status pengisian CEE per OPD untuk satu tahun, MENURUT FORM yang sedang
 * dibuka. Dipakai penanda bulat (putih/kuning/hijau) di pemilih OPD dan
 * panel "Lihat status pengisian seluruh OPD" pada Form Input CEE.
 *
 * Sebelumnya keempat form memakai satu ukuran yang sama (jumlah simpulan
 * 1c), sehingga di Form 1a sebuah OPD yang kuesionernya sudah diisi tetap
 * tampak "Proses" hanya karena Sekretaris belum menyimpulkan 1c. Kini tiap
 * form diukur dari isiannya sendiri:
 *
 * - 1a: kuesioner responden. Kuning = ada responden tetapi belum semua
 *   pertanyaan aktif terjawab; hijau = semua pertanyaan aktif terjawab.
 * - 1b: kelemahan hasil reviu dokumen. Tidak ada keadaan "lengkap" yang
 *   baku (unsur tanpa kelemahan memang tidak dicatat), jadi hanya putih
 *   (belum ada catatan) atau hijau (sudah ada catatan).
 * - 1c: simpulan per unsur, x dari 8 unsur (aturan lama).
 * - 1d: RTP untuk unsur yang disimpulkan Kurang Memadai. Hijau = 1c sudah
 *   lengkap dan setiap unsur Kurang Memadai sudah punya RTP (atau tidak
 *   ada yang Kurang Memadai) — sama dengan tahap "RTP CEE (1d)" di widget
 *   Progres Tahapan Dashboard.
 */
class StatusPengisianCeeService
{
    public const FORM = ['1a', '1b', '1c', '1d'];

    /**
     * @return array<int, array{jumlah_responden:int, jumlah_simpulan:int, total_unsur:int, lengkap:bool, sudah_mulai:bool, keterangan:string}>
     */
    public function perOpd(int $tahun, string $form): array
    {
        $totalUnsur = CeeUnsur::count();

        $jawabanCounts = CeeJawaban::where('tahun_penilaian', $tahun)
            ->selectRaw('opd_id, count(distinct responden_nama) as jumlah')
            ->groupBy('opd_id')
            ->pluck('jumlah', 'opd_id');

        $simpulanCounts = CeeSimpulan::where('tahun_penilaian', $tahun)
            ->selectRaw('opd_id, count(*) as jumlah')
            ->groupBy('opd_id')
            ->pluck('jumlah', 'opd_id');

        $pertanyaanTerjawab = collect();
        $totalPertanyaan = 0;
        $kelemahanCounts = collect();
        $kelemahanUnsurCounts = collect();
        $kurangMemadai = collect();
        $rtpUnsur = collect();

        if ($form === '1a') {
            $idAktif = CeePertanyaan::where('aktif', true)->pluck('id');
            $totalPertanyaan = $idAktif->count();
            $pertanyaanTerjawab = CeeJawaban::where('tahun_penilaian', $tahun)
                ->whereIn('cee_pertanyaan_id', $idAktif)
                ->selectRaw('opd_id, count(distinct cee_pertanyaan_id) as jumlah')
                ->groupBy('opd_id')
                ->pluck('jumlah', 'opd_id');
        } elseif ($form === '1b') {
            $kelemahanCounts = CeeKelemahanDokumen::where('tahun_penilaian', $tahun)
                ->selectRaw('opd_id, count(*) as jumlah')
                ->groupBy('opd_id')
                ->pluck('jumlah', 'opd_id');
            $kelemahanUnsurCounts = CeeKelemahanDokumen::where('tahun_penilaian', $tahun)
                ->selectRaw('opd_id, count(distinct cee_unsur_id) as jumlah')
                ->groupBy('opd_id')
                ->pluck('jumlah', 'opd_id');
        } elseif ($form === '1d') {
            $kurangMemadai = CeeSimpulan::where('tahun_penilaian', $tahun)
                ->where('simpulan', 'Kurang Memadai')
                ->get(['opd_id', 'cee_unsur_id'])
                ->groupBy('opd_id')
                ->map(fn ($g) => $g->pluck('cee_unsur_id')->unique()->values());
            $rtpUnsur = CeeRtp::where('tahun_penilaian', $tahun)
                ->get(['opd_id', 'cee_unsur_id'])
                ->groupBy('opd_id')
                ->map(fn ($g) => $g->pluck('cee_unsur_id')->unique()->values());
        }

        return Opd::orderBy('nama')
            ->get(['id'])
            ->mapWithKeys(function ($opd) use (
                $form, $totalUnsur, $jawabanCounts, $simpulanCounts, $pertanyaanTerjawab, $totalPertanyaan,
                $kelemahanCounts, $kelemahanUnsurCounts, $kurangMemadai, $rtpUnsur
            ) {
                $jumlahResponden = (int) ($jawabanCounts[$opd->id] ?? 0);
                $jumlahSimpulan = (int) ($simpulanCounts[$opd->id] ?? 0);

                [$sudahMulai, $lengkap, $keterangan] = match ($form) {
                    '1a' => $this->status1a($jumlahResponden, (int) ($pertanyaanTerjawab[$opd->id] ?? 0), $totalPertanyaan),
                    '1b' => $this->status1b((int) ($kelemahanCounts[$opd->id] ?? 0), (int) ($kelemahanUnsurCounts[$opd->id] ?? 0), $totalUnsur),
                    '1d' => $this->status1d(
                        $jumlahSimpulan,
                        $totalUnsur,
                        $kurangMemadai->get($opd->id, collect()),
                        $rtpUnsur->get($opd->id, collect()),
                    ),
                    default => $this->status1c($jumlahSimpulan, $totalUnsur),
                };

                return [$opd->id => [
                    'jumlah_responden' => $jumlahResponden,
                    'jumlah_simpulan' => $jumlahSimpulan,
                    'total_unsur' => $totalUnsur,
                    'lengkap' => $lengkap,
                    'sudah_mulai' => $sudahMulai,
                    'keterangan' => $keterangan,
                ]];
            })
            ->all();
    }

    /** @return array{0:bool, 1:bool, 2:string} */
    private function status1a(int $responden, int $terjawab, int $totalPertanyaan): array
    {
        if ($responden === 0) {
            return [false, false, 'Belum ada responden'];
        }
        $lengkap = $totalPertanyaan > 0 && $terjawab >= $totalPertanyaan;

        return [true, $lengkap, $lengkap
            ? "{$responden} responden"
            : "{$responden} responden, {$terjawab}/{$totalPertanyaan} pertanyaan"];
    }

    /** @return array{0:bool, 1:bool, 2:string} */
    private function status1b(int $jumlahKelemahan, int $jumlahUnsur, int $totalUnsur): array
    {
        if ($jumlahKelemahan === 0) {
            return [false, false, 'Belum ada kelemahan tercatat'];
        }

        return [true, true, "{$jumlahKelemahan} kelemahan pada {$jumlahUnsur}/{$totalUnsur} unsur"];
    }

    /** @return array{0:bool, 1:bool, 2:string} */
    private function status1c(int $jumlahSimpulan, int $totalUnsur): array
    {
        if ($jumlahSimpulan === 0) {
            return [false, false, 'Belum disimpulkan'];
        }

        return [true, $totalUnsur > 0 && $jumlahSimpulan >= $totalUnsur, "{$jumlahSimpulan}/{$totalUnsur} unsur"];
    }

    /**
     * @param  Collection<int, mixed>  $unsurKurang
     * @param  Collection<int, mixed>  $unsurRtp
     * @return array{0:bool, 1:bool, 2:string}
     */
    private function status1d(int $jumlahSimpulan, int $totalUnsur, $unsurKurang, $unsurRtp): array
    {
        $simpulanLengkap = $totalUnsur > 0 && $jumlahSimpulan >= $totalUnsur;
        $tertangani = $unsurKurang->intersect($unsurRtp)->count();
        $butuh = $unsurKurang->count();

        if ($simpulanLengkap && $butuh === 0) {
            return [true, true, 'Tidak ada unsur Kurang Memadai'];
        }
        if ($unsurRtp->isEmpty()) {
            $keterangan = match (true) {
                $jumlahSimpulan === 0 => 'Simpulan 1c belum ada',
                $butuh > 0 => "RTP 0/{$butuh} unsur Kurang Memadai",
                default => "Simpulan 1c {$jumlahSimpulan}/{$totalUnsur} unsur",
            };

            return [false, false, $keterangan];
        }

        $lengkap = $simpulanLengkap && $tertangani >= $butuh;

        return [true, $lengkap, "RTP {$tertangani}/{$butuh} unsur Kurang Memadai"];
    }
}
