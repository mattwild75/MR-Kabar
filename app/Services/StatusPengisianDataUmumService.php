<?php

namespace App\Services;

use App\Models\DataUmum;
use App\Models\Opd;
use App\Models\User;

/**
 * Status pengisian Data Umum per OPD untuk satu tahun penilaian. Dipakai
 * penanda bulat (putih/kuning/hijau) di pemilih OPD dan panel "Lihat status
 * pengisian seluruh OPD" pada laman Data Umum (Admin/Super Admin).
 *
 * Akun yang diukur sama dengan yang dibuka laman Data Umum untuk OPD itu:
 * akun pertama (urut id) yang terhubung ke OPD tersebut.
 *
 * - Belum isi: belum ada baris Data Umum tahun itu (atau OPD belum punya
 *   akun PIC).
 * - Proses: baris ada, tetapi sebagian isian wajib cetak masih kosong.
 * - Lengkap: semua isian wajib terisi dan ada minimal satu penanda tangan.
 *
 * Isian Pemda-wide (nama Pemda, periode, kepala daerah, sumber dokumen)
 * tidak dihitung karena selalu terisi dari pengaturan Pemda.
 */
class StatusPengisianDataUmumService
{
    /** Isian wajib cetak beserta labelnya untuk keterangan. */
    public const ISIAN_WAJIB = [
        'nama_dinas_opd' => 'Nama SKPK',
        'nama_urusan' => 'Urusan',
        'nama_kepala_dinas' => 'Nama Kepala',
        'jabatan_kepala_dinas' => 'Jabatan Kepala',
        'nip_kepala_dinas' => 'NIP Kepala',
        'nama_pic' => 'Nama PIC',
        'jabatan_pic' => 'Jabatan PIC',
        'nip_pic' => 'NIP PIC',
        'tempat_pembuatan' => 'Tempat',
        'tanggal_pembuatan' => 'Tanggal',
    ];

    /**
     * @return array<int, array{lengkap:bool, sudah_mulai:bool, keterangan:string}>
     */
    public function perOpd(int $tahun): array
    {
        // Akun pertama per OPD — sama dengan DataUmumController::targetUser().
        $userPerOpd = User::whereNotNull('opd_id')
            ->orderBy('id')
            ->get(['id', 'opd_id'])
            ->unique('opd_id')
            ->pluck('id', 'opd_id');

        $dataPerUser = DataUmum::where('tahun_penilaian', (string) $tahun)
            ->whereIn('user_id', $userPerOpd->values())
            ->get()
            ->keyBy('user_id');

        $total = count(self::ISIAN_WAJIB) + 1; // + penanda tangan
        $hasil = [];

        foreach (Opd::pluck('id') as $opdId) {
            $userId = $userPerOpd->get($opdId);
            if (! $userId) {
                $hasil[$opdId] = ['lengkap' => false, 'sudah_mulai' => false, 'keterangan' => 'belum ada akun PIC'];

                continue;
            }

            $data = $dataPerUser->get($userId);
            if (! $data) {
                $hasil[$opdId] = ['lengkap' => false, 'sudah_mulai' => false, 'keterangan' => 'belum disimpan'];

                continue;
            }

            $kosong = [];
            foreach (self::ISIAN_WAJIB as $kolom => $label) {
                if (blank($data->{$kolom})) {
                    $kosong[] = $label;
                }
            }
            if (empty($data->penandatangan)) {
                $kosong[] = 'Penanda Tangan';
            }

            $terisi = $total - count($kosong);
            $hasil[$opdId] = [
                'lengkap' => $kosong === [],
                'sudah_mulai' => true,
                'keterangan' => $kosong === []
                    ? "{$terisi}/{$total} isian"
                    : "{$terisi}/{$total} isian; kosong: ".implode(', ', $kosong),
            ];
        }

        return $hasil;
    }
}
