<?php

use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Models\Pkpt\PkptAreaPengawasan;
use App\Services\KrsIrsPdSyncService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Sambungkan empat data yang tertinggal saat 1a diselaraskan ke RPJMD V13
 * (docs/RPJMD_V13_SELARAS.md, "Perlu diketahui"; keputusan pemilik 10
 * Desember 2026: "sambungkan saja").
 *
 * KRS PD — baris isian OPD sendiri yang belum punya rantai Sasaran RPJMD,
 * Tujuan, dan Sasaran Strategis PD. Rantainya disalin dari baris lain milik
 * OPD yang sama, sehingga tidak ada teks baru yang dikarang:
 * - BLUD RSUD Cut Nyak Dhien, Program Peningkatan Kapasitas SDM Kesehatan →
 *   Sasaran PD "Terpenuhinya Mutu Pelayanan Kesehatan sesuai Standar Nasional
 *   dan Akreditasi Rumah Sakit" (kompetensi SDM adalah unsur akreditasi).
 * - Dinas Pangan, Program Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan
 *   Kemandirian Pangan (kegiatan penyediaan pangan pokok) → Sasaran PD
 *   "Meningkatnya Ketersediaan Pangan yang Berkualitas".
 *
 * PKPT — dua area pengawasan yang programnya tidak ada lagi di V13, ditautkan
 * ke program 1a terdekat:
 * - Program Pelayanan Izin Usaha Simpan Pinjam → Program Penilaian Kesehatan
 *   KSP/USP Koperasi (Dinas Perdagangan Perindustrian Koperasi dan UKM).
 * - Program Pengelolaan Permuseuman → Program Pelestarian dan Pengelolaan
 *   Cagar Budaya (Dinas Pendidikan dan Kebudayaan, sasaran sama).
 *
 * Hanya baris yang masih kosong yang diisi; yang tidak ditemukan dilewati.
 */
return new class extends Migration
{
    /** Kolom rantai yang disalin dari baris rujukan OPD yang sama. */
    private const RANTAI = [
        'SASARAN RPJMD',
        'TUJUAN STRATEGIS PD', 'IK TUJUAN STRATEGIS PD', 'BASELINE IK TUJUAN STRATEGIS PD',
        'TARGET IK TUJUAN STRATEGIS PD', 'SATUAN IK TUJUAN STRATEGIS PD', 'OPD IK TUJUAN STRATEGIS PD',
        'SASARAN STRATEGIS PD', 'IK SASARAN STRATEGIS PD', 'BASELINE IK SASARAN STRATEGIS PD',
        'TARGET IK SASARAN STRATEGIS PD', 'SATUAN IK SASARAN STRATEGIS PD', 'OPD IK SASARAN STRATEGIS PD',
    ];

    /** [OPD, program baris yatim, Sasaran Strategis PD rujukan] */
    private const KRS_PD = [
        ['BLUD RSUD CUT NYAK DHIEN', 'Program Peningkatan Kapasitas Sumber Daya Manusia Kesehatan', 'Terpenuhinya Mutu Pelayanan Kesehatan sesuai Standar Nasional dan Akreditasi Rumah Sakit'],
        ['DINAS PANGAN', 'Program Pengelolaan Sumber Daya Ekonomi untuk Kedaulatan dan Kemandirian Pangan', 'Meningkatnya Ketersediaan Pangan yang Berkualitas'],
    ];

    /** [nama area PKPT, program 1a, OPD penanggung jawab] */
    private const PKPT = [
        ['Program Pelayanan Izin Usaha Simpan Pinjam', 'Program Penilaian Kesehatan KSP/USP Koperasi', 'DINAS PERDAGANGAN PERINDUSTRIAN KOPERASI DAN USAHA KECIL DAN MENENGAH'],
        ['Program Pengelolaan Permuseuman', 'Program Pelestarian dan Pengelolaan Cagar Budaya', 'DINAS PENDIDIKAN DAN KEBUDAYAAN'],
    ];

    public function up(): void
    {
        $krsBerubah = false;
        // Sebagian kolom OPD IK sudah dibuang dari tabel; salin yang ada saja.
        $kolomAda = Schema::getColumnListing('tbl_krs_pd');
        $rantai = array_values(array_intersect(self::RANTAI, $kolomAda));

        foreach (self::KRS_PD as [$namaOpd, $program, $sasaranPd]) {
            $milikOpd = KrsPd::query()->whereHas('user.opd', fn ($q) => $q->where('nama', $namaOpd));

            $rujukan = (clone $milikOpd)->where('SASARAN STRATEGIS PD', $sasaranPd)
                ->whereNotNull('SASARAN RPJMD')->where('SASARAN RPJMD', '!=', '')
                ->orderBy('id')->first();
            if (! $rujukan) {
                continue;
            }

            $yatim = (clone $milikOpd)->where('PROGRAM PD', $program)
                ->where(fn ($q) => $q->whereNull('SASARAN STRATEGIS PD')->orWhere('SASARAN STRATEGIS PD', ''))
                ->get();
            foreach ($yatim as $baris) {
                $isi = [];
                foreach ($rantai as $kolom) {
                    $isi[$kolom] = $rujukan->{$kolom};
                }
                $baris->forceFill($isi)->save();
                $krsBerubah = true;
            }
        }

        foreach (self::PKPT as [$namaArea, $program, $namaOpd]) {
            $krs = KrsPemda::where('PROGRAM PRIORITAS', $program)->orderBy('id')->first();
            if (! $krs) {
                continue;
            }
            $opdId = Opd::where('nama', $namaOpd)->value('id');

            foreach (PkptAreaPengawasan::where('nama', $namaArea)->whereNull('krs_pemda_id')->get() as $area) {
                $area->forceFill([
                    'krs_pemda_id' => $krs->id,
                    'opd_id' => $area->opd_id ?: $opdId,
                    'tujuan_sasaran' => $this->sasaranRpjmd($krs) ?? $area->tujuan_sasaran,
                ])->save();
            }
        }

        if ($krsBerubah) {
            app(KrsIrsPdSyncService::class)->syncNow();
        }
    }

    /**
     * Sasaran RPJMD baris 1a. Program non-prioritas V13 memang tidak punya
     * Sasaran (docs/RPJMD_V13_SELARAS.md), jadi untuk baris itu nilai area
     * yang lama dipertahankan, bukan diambil dari baris di atasnya.
     */
    private function sasaranRpjmd(KrsPemda $krs): ?string
    {
        $isi = trim((string) $krs->{'SASARAN RPJMD'});

        return $isi !== '' ? $isi : null;
    }

    public function down(): void
    {
        // Penyambungan data; keadaan sebelumnya tercatat di log audit dan di
        // cadangan sebelum deploy.
    }
};
