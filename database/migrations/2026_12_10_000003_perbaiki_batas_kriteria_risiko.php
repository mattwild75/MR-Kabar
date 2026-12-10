<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Batas kriteria dampak dan kemungkinan yang tumpang tindih atau berlubang
 * (keputusan pemilik 10 Desember 2026: "kesalahan itu mungkin karena typo").
 * Isi kriterianya tetap milik Pemkab; yang dibetulkan hanya batasnya, supaya
 * setiap keadaan masuk tepat satu level:
 *
 * - Reputasi level 1 "≥ 3 kali" bertumpang dengan level 2 "> 3 kali".
 * - Kerugian tepat Rp10.000.000 tidak masuk level mana pun.
 * - Capaian kinerja tepat 100% masuk level 1 dan 2; tepat 25% tidak masuk.
 * - Probabilitas tepat 10%, 20%, 50% masuk dua level ("Antara").
 * - Frekuensi tertulis "Kurang 2 Kali s.d 10 Kali" dan seterusnya.
 *
 * Hanya baris yang isinya masih sama dengan teks lama yang diubah: kriteria
 * yang sudah disunting sendiri lewat Keterangan Pendukung tidak ditimpa.
 * Teks yang sama dibetulkan di RiskReferenceDataSeeder dan
 * naskah-hukum/referensi.json.
 */
return new class extends Migration
{
    /** @var array<int, array{0:string, 1:int, 2:string, 3:string, 4:string}> */
    private const GANTI = [
        ['risk_impact_criteria', 1, 'penurunan_reputasi', 'Keluhan Stakeholder Secara Lisan / Tulisan ke Organisasi, ≥ 3 Kali Dalam Satu Periode', 'Keluhan Stakeholder Secara Lisan / Tulisan ke Organisasi, ≤ 3 Kali Dalam Satu Periode'],
        ['risk_impact_criteria', 1, 'kerugian_negara', '< Rp 10.000.000', '≤ Rp 10.000.000'],
        ['risk_impact_criteria', 2, 'penurunan_kinerja', 'Pencapaian Target Kinerja diatas 80% s.d 100%', 'Pencapaian Target Kinerja diatas 80% s.d kurang dari 100%'],
        ['risk_impact_criteria', 5, 'penurunan_kinerja', 'Pencapaian Target Kinerja < 25%', 'Pencapaian Target Kinerja ≤ 25%'],
        ['risk_likelihood_criteria', 3, 'probabilitas', 'Terjadi Antara 10% s.d 20% dari Kejadian Transaksi', 'Terjadi Diatas 10% s.d 20% dari Kejadian Transaksi'],
        ['risk_likelihood_criteria', 4, 'probabilitas', 'Terjadi Antara 20% s.d 50% dari Kejadian Transaksi', 'Terjadi Diatas 20% s.d 50% dari Kejadian Transaksi'],
        ['risk_likelihood_criteria', 2, 'frekuensi', 'Terjadi Jarang, Kurang 2 Kali s.d 10 Kali', 'Terjadi Jarang, 2 Kali s.d 10 Kali'],
        ['risk_likelihood_criteria', 3, 'frekuensi', 'Terjadi Cukup Sering, Kurang 10 Kali s.d 18 Kali', 'Terjadi Cukup Sering, Diatas 10 Kali s.d 18 Kali'],
        ['risk_likelihood_criteria', 4, 'frekuensi', 'Terjadi Sering, Kurang 18 Kali s.d 26 Kali', 'Terjadi Sering, Diatas 18 Kali s.d 26 Kali'],
    ];

    public function up(): void
    {
        foreach (self::GANTI as [$tabel, $level, $kolom, $lama, $baru]) {
            DB::table($tabel)->where('level', $level)->where($kolom, $lama)->update([$kolom => $baru, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        foreach (self::GANTI as [$tabel, $level, $kolom, $lama, $baru]) {
            DB::table($tabel)->where('level', $level)->where($kolom, $baru)->update([$kolom => $lama, 'updated_at' => now()]);
        }
    }
};
