<?php

namespace App\Services\Tes;

use App\Models\TesSesi;
use App\Models\TesSoal;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Impor bank soal pre-test/post-test dari berkas JSON berikut edisinya.
 *
 * Bentuk berkas: {"pre": [butir...], "post": [butir...]}; tiap butir berisi
 * nomor, bagian, indikator, pertanyaan, pilihan {A..D}, kunci, pembahasan.
 * Butir ditimpa per nomor; nomor yang tidak ada di berkas tetap seperti
 * semula.
 *
 * Edisi aktif yang sudah dipakai sesi yang dimulai (tes_sesi.edisi_soal)
 * tidak pernah ditimpa: impor membuat edisi baru, salinan edisi aktif yang
 * lalu ditimpa isi berkas. Dengan begitu hasil pelatihan lama tetap dinilai
 * dengan soal yang benar-benar ditayangkan kepadanya. Edisi yang belum dipakai
 * sesi mana pun ditimpa di tempat.
 */
class BankSoalTesService
{
    /**
     * @param  array<mixed>  $isi
     * @return int jumlah butir yang diimpor
     */
    public function impor(array $isi): int
    {
        // Seluruh berkas diperiksa dulu; satu butir yang salah membatalkan semuanya.
        $per = [];
        foreach (['pre', 'post'] as $jenis) {
            foreach ((array) ($isi[$jenis] ?? []) as $i => $butir) {
                $per[$jenis][] = $this->normalkan((array) $butir, $jenis, (int) $i);
            }
        }
        if ($per === []) {
            throw ValidationException::withMessages(['berkas' => 'Tidak ada soal di berkas. Bentuknya: {"pre": [...], "post": [...]}.']);
        }

        return DB::transaction(function () use ($per) {
            $jumlah = 0;
            foreach ($per as $jenis => $daftar) {
                $edisi = $this->edisiTujuan($jenis);
                foreach ($daftar as $baris) {
                    TesSoal::updateOrCreate(['edisi' => $edisi, 'jenis' => $jenis, 'nomor' => $baris['nomor']], $baris + ['edisi' => $edisi]);
                    $jumlah++;
                }
            }

            return $jumlah;
        });
    }

    /** Edisi yang ditulis impor: edisi aktif bila belum dipakai sesi, kalau tidak salinan barunya. */
    private function edisiTujuan(string $jenis): int
    {
        $aktif = TesSoal::edisiAktif($jenis);
        $terpakai = TesSesi::where('jenis', $jenis)->where('edisi_soal', $aktif)->exists();
        if (! $terpakai) {
            return $aktif;
        }

        $baru = $aktif + 1;
        foreach (TesSoal::where('jenis', $jenis)->where('edisi', $aktif)->get() as $lama) {
            $salinan = $lama->replicate();
            $salinan->edisi = $baru;
            $salinan->save();
        }

        return $baru;
    }

    /**
     * @param  array<string, mixed>  $butir
     * @return array<string, mixed>
     */
    private function normalkan(array $butir, string $jenis, int $urutan): array
    {
        $pilihan = (array) ($butir['pilihan'] ?? []);
        $baris = [
            'jenis' => $jenis,
            'nomor' => (int) ($butir['nomor'] ?? $urutan + 1),
            'bagian' => (int) ($butir['bagian'] ?? 0),
            'indikator' => trim((string) ($butir['indikator'] ?? '')),
            'pertanyaan' => trim((string) ($butir['pertanyaan'] ?? '')),
            'pilihan_a' => trim((string) ($pilihan['A'] ?? $butir['pilihan_a'] ?? '')),
            'pilihan_b' => trim((string) ($pilihan['B'] ?? $butir['pilihan_b'] ?? '')),
            'pilihan_c' => trim((string) ($pilihan['C'] ?? $butir['pilihan_c'] ?? '')),
            'pilihan_d' => trim((string) ($pilihan['D'] ?? $butir['pilihan_d'] ?? '')),
            'kunci' => strtoupper(trim((string) ($butir['kunci'] ?? ''))),
            'pembahasan' => isset($butir['pembahasan']) ? trim((string) $butir['pembahasan']) : null,
        ];

        $label = strtoupper($jenis).' nomor '.$baris['nomor'];
        $salah = match (true) {
            $baris['nomor'] < 1 || $baris['nomor'] > TesSesi::JUMLAH_SOAL => 'nomor harus 1 sampai '.TesSesi::JUMLAH_SOAL,
            ! array_key_exists($baris['bagian'], TesSoal::BAGIAN) => 'bagian harus 1 sampai 5',
            $baris['indikator'] === '' || $baris['pertanyaan'] === '' => 'indikator dan pertanyaan wajib diisi',
            in_array('', [$baris['pilihan_a'], $baris['pilihan_b'], $baris['pilihan_c'], $baris['pilihan_d']], true) => 'keempat pilihan A-D wajib diisi',
            ! in_array($baris['kunci'], TesSoal::PILIHAN, true) => 'kunci harus A, B, C, atau D',
            default => null,
        };
        if ($salah) {
            throw ValidationException::withMessages(['berkas' => $label.': '.$salah.'.']);
        }

        return $baris;
    }
}
