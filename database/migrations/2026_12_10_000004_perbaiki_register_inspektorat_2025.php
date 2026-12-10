<?php

use App\Models\IroPd;
use App\Models\IrsPd;
use App\Services\KroIroPdSyncService;
use App\Services\KrsIrsPdSyncService;
use App\Services\RiskReferenceDataService;
use Illuminate\Database\Migrations\Migration;

/**
 * Register risiko Inspektorat tahun 2025 (keputusan pemilik 10 Desember
 * 2026: data 2025 adalah data permulaan, boleh ditimpa dengan yang benar).
 *
 * Dua kekeliruan yang dibetulkan:
 *
 * 1. Semua RTP berjenis Abate, yang hanya menekan Kemungkinan. Pada matriks
 *    Aceh Barat setiap Dampak 5 tetap bernilai 20 ke atas berapa pun
 *    Kemungkinannya, dan Dampak 4 dengan Kemungkinan 3 bernilai 17. Akibatnya
 *    target S2 (setelah butir 2), S3, O1, dan O4 di atas Selera Risiko (15).
 *    Keempatnya diberi RTP Mitigate yang menekan Dampak, sehingga targetnya
 *    turun ke Sedang atau di bawahnya.
 * 2. S2 dan S3 menilai pengendalian yang ada Tidak Efektif (TE), tetapi skala
 *    sesudah pengendaliannya turun dari skala inheren. Pengendalian yang tidak
 *    efektif tidak menurunkan risiko, jadi skala sisanya disamakan dengan
 *    skala inheren; uraian TE-nya tetap.
 *
 * Skala risiko, prioritas, dan target seluruh 11 baris lalu dihitung ulang
 * dengan aturan aplikasi (RiskReferenceDataService::hitungSemuaSkala), dan
 * tabel gabungan dibangun ulang. Baris dicari menurut uraian risiko, tahun,
 * dan OPD pemiliknya, bukan nomor baris, supaya aman di basis data mana pun;
 * yang tidak ditemukan dilewati.
 */
return new class extends Migration
{
    private const MITIGATE = [
        'Belum optimalnya pemanfaatan teknologi informasi dalam pengawasan dan pelaporan keuangan' => 'Mitigate (Menyajikan rekap hasil pengawasan dan tindak lanjut secara berkala yang dapat diakses pimpinan selama sistem terintegrasi belum berjalan)',
        'Implementasi SPIP dan manajemen risiko di perangkat daerah masih bersifat administratif' => 'Mitigate (Melaksanakan reviu dan pemantauan berbasis risiko atas kegiatan berisiko tinggi agar penyimpangan terdeteksi lebih awal)',
        'Pengawasan internal tidak sesuai dengan PKPT' => 'Mitigate (Melaksanakan reviu dokumen dan pemantauan jarak jauh atas OPD yang tidak terjangkau pengawasan lapangan)',
        'Tindak lanjut hasil audit khusus terlambat' => 'Mitigate (Menetapkan batas waktu tindak lanjut dan melaporkan rekomendasi yang terlambat kepada Bupati untuk penegasan)',
    ];

    /** Pengendalian TE: skala sesudah pengendalian = skala inheren. */
    private const SAMAKAN_DENGAN_INHEREN = [
        'Belum optimalnya pemanfaatan teknologi informasi dalam pengawasan dan pelaporan keuangan',
        'Implementasi SPIP dan manajemen risiko di perangkat daerah masih bersifat administratif',
    ];

    public function up(): void
    {
        $hitung = app(RiskReferenceDataService::class);
        $diubah = 0;

        foreach ([IrsPd::class, IroPd::class] as $model) {
            $baris = $model::query()
                ->where('TAHUN DINILAI RISIKO', '2025')
                ->whereHas('user.opd', fn ($q) => $q->where('nama', 'INSPEKTORAT'))
                ->get();

            foreach ($baris as $r) {
                $uraian = trim((string) $r->{'URAIAN RISIKO'});
                $data = $r->getAttributes();

                if (in_array($uraian, self::SAMAKAN_DENGAN_INHEREN, true)
                    && str_starts_with(trim((string) $r->{'KATEGORI EXISTING CONTROL'}), 'TE')) {
                    $data['SKALA DAMPAK'] = $r->{'SKALA DAMPAK INHEREN'};
                    $data['SKALA KEMUNGKINAN'] = $r->{'SKALA KEMUNGKINAN INHEREN'};
                }

                $rtp = trim((string) $r->{'RENCANA TINDAK PENGENDALIAN'});
                if (isset(self::MITIGATE[$uraian]) && ! str_contains(mb_strtolower($rtp), 'mitigate')) {
                    $data['RENCANA TINDAK PENGENDALIAN'] = $rtp.'; '.self::MITIGATE[$uraian];
                }

                // Target dihitung ulang dari aturan aplikasi, bukan isian lama.
                $data['SKALA DAMPAK TARGET'] = null;
                $data['SKALA KEMUNGKINAN TARGET'] = null;
                $data = $hitung->hitungSemuaSkala($data);

                $ubah = [];
                foreach ([
                    'SKALA DAMPAK', 'SKALA KEMUNGKINAN', 'SKALA RISIKO', 'SKALA PRIORITAS', 'SKALA RISIKO INHEREN',
                    'SKALA DAMPAK TARGET', 'SKALA KEMUNGKINAN TARGET', 'SKALA RISIKO TARGET', 'RENCANA TINDAK PENGENDALIAN',
                ] as $kolom) {
                    if (array_key_exists($kolom, $data) && (string) $data[$kolom] !== (string) $r->{$kolom}) {
                        $ubah[$kolom] = $data[$kolom];
                    }
                }
                if ($ubah !== []) {
                    $r->forceFill($ubah)->save();
                    $diubah++;
                }
            }
        }

        if ($diubah > 0) {
            app(KrsIrsPdSyncService::class)->syncNow();
            app(KroIroPdSyncService::class)->syncNow();
        }
    }

    public function down(): void
    {
        // Data permulaan 2025 sengaja ditimpa; keadaan lama ada di log audit
        // (activity_log) dan di cadangan sebelum deploy.
    }
};
