<?php

namespace App\Services;

use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Support\SebutanOpd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Tautan kunci asing dari kolom NAMA OPD di tabel konteks risiko ke tabel
 * `opd` — temuan audit R-08.
 *
 * Kolom seperti "OPD PENANGGUNGJAWAB PROGRAM" menyimpan nama sebagai teks,
 * bergaya header Excel, dan sebagian berisi DAFTAR nama. Kolomnya sengaja
 * tidak diganti (aturan keras #1: nama kolom harus cocok dengan dokumen
 * sumber dan Lampiran Perdep), dan kunci asing tidak bisa menunjuk teks —
 * apalagi collation-nya berbeda dengan `opd`.`nama`.
 *
 * Jadi rujukannya dipasang di SAMPING: satu baris tautan per (baris, kolom,
 * nama yang disebut), dengan `opd_id` ber-kunci asing sungguhan
 * (restrictOnDelete: OPD yang masih dirujuk tidak bisa dihapus) dan
 * `baris_id` ber-kunci asing ke baris sumbernya (cascadeOnDelete). Nama yang
 * tidak dikenali tetap dicatat dengan `opd_id` kosong, sehingga
 * `rujukan:periksa` bisa menunjuknya.
 *
 * Tautan adalah turunan: diperbarui otomatis tiap baris disimpan (observer di
 * AppServiceProvider), dan dibangun ulang penuh oleh `bangunUlang()` —
 * dipanggil `rujukan:periksa` mingguan — untuk menangkap penulisan yang
 * melewati model (migrasi, penyelaras RPJMD).
 */
class RujukanOpdService
{
    /** model => [tabel tautan, kolom-kolom nama OPD] */
    public const TAUTAN = [
        KrsPemda::class => ['krs_pemda_opd', ['OPD IK TUJUAN RPJMD', 'OPD IK SASARAN RPJMD', 'OPD IK PROGRAM', 'OPD PENANGGUNGJAWAB PROGRAM']],
        KrsPd::class => ['krs_pd_opd', ['OPD PENANGGUNG JAWAB KEGIATAN']],
        KroPd::class => ['kro_pd_opd', ['OPD PENANGGUNG JAWAB KEGIATAN']],
    ];

    /** @var array<string, int>|null nama huruf kecil => id */
    private ?array $petaOpd = null;

    /** @return array<string, int> */
    private function petaOpd(): array
    {
        return $this->petaOpd ??= DB::table('opd')->pluck('id', 'nama')
            ->mapWithKeys(fn ($id, $nama) => [mb_strtolower(trim((string) $nama)) => (int) $id])
            ->all();
    }

    /**
     * Baris tautan untuk satu baris sumber.
     *
     * @param  list<string>  $kolomList
     * @return list<array{baris_id: int, kolom: string, nama_tertulis: string, opd_id: ?int}>
     */
    private function tautanBaris(int $id, object $baris, array $kolomList): array
    {
        $peta = $this->petaOpd();
        $hasil = [];
        foreach ($kolomList as $kolom) {
            foreach (SebutanOpd::pecah($baris->{$kolom} ?? null) as $nama) {
                $hasil[] = [
                    'baris_id' => $id,
                    'kolom' => $kolom,
                    'nama_tertulis' => mb_substr($nama, 0, 255),
                    'opd_id' => $peta[mb_strtolower($nama)] ?? null,
                ];
            }
        }

        return $hasil;
    }

    /** Samakan tautan satu baris dengan isi kolom nama OPD-nya sekarang. */
    public function perbaruiBaris(Model $baris): void
    {
        [$tabel, $kolomList] = self::TAUTAN[$baris::class] ?? [null, []];
        if (! $tabel) {
            return;
        }

        DB::transaction(function () use ($tabel, $kolomList, $baris) {
            DB::table($tabel)->where('baris_id', $baris->getKey())->delete();
            $isi = $this->tautanBaris((int) $baris->getKey(), $baris, $kolomList);
            if ($isi) {
                DB::table($tabel)->insert($isi);
            }
        });
    }

    /**
     * Bangun ulang seluruh tautan (atau satu model) dari tabel sumber,
     * termasuk baris yang terhapus-lunak — supaya pemulihan dari Data
     * Terhapus tidak kehilangan tautannya.
     *
     * @return array<string, array{tautan: int, tidak_dikenal: int}>
     */
    public function bangunUlang(?string $hanyaModel = null): array
    {
        $this->petaOpd = null;
        $ringkas = [];

        foreach (self::TAUTAN as $model => [$tabel, $kolomList]) {
            if ($hanyaModel && $hanyaModel !== $model) {
                continue;
            }
            $sumber = (new $model)->getTable();

            DB::transaction(function () use ($tabel, $kolomList, $sumber, &$ringkas) {
                DB::table($tabel)->delete();
                $total = 0;
                $asing = 0;
                DB::table($sumber)->select(array_merge(['id'], $kolomList))->orderBy('id')
                    ->chunk(1000, function ($rows) use ($tabel, $kolomList, &$total, &$asing) {
                        $isi = [];
                        foreach ($rows as $r) {
                            array_push($isi, ...$this->tautanBaris((int) $r->id, $r, $kolomList));
                        }
                        foreach (array_chunk($isi, 1000) as $potong) {
                            DB::table($tabel)->insert($potong);
                        }
                        $total += count($isi);
                        $asing += count(array_filter($isi, fn ($t) => $t['opd_id'] === null));
                    });
                $ringkas[$tabel] = ['tautan' => $total, 'tidak_dikenal' => $asing];
            });
        }

        return $ringkas;
    }

    /** Jumlah tautan konteks risiko yang menunjuk satu OPD. */
    public function jumlahRujukan(int $opdId): int
    {
        $jumlah = 0;
        foreach (self::TAUTAN as [$tabel]) {
            $jumlah += DB::table($tabel)->where('opd_id', $opdId)->count();
        }

        return $jumlah;
    }

    /**
     * Nama yang tidak cocok dengan daftar OPD resmi, per tabel dan kolom.
     *
     * @return list<object{tabel: string, kolom: string, nama_tertulis: string, jumlah: int}>
     */
    public function tidakDikenal(): array
    {
        $hasil = [];
        foreach (self::TAUTAN as [$tabel]) {
            foreach (DB::table($tabel)->whereNull('opd_id')
                ->selectRaw('kolom, nama_tertulis, COUNT(*) as jumlah')
                ->groupBy('kolom', 'nama_tertulis')->orderBy('kolom')->get() as $r) {
                $hasil[] = (object) ['tabel' => $tabel, 'kolom' => $r->kolom, 'nama_tertulis' => $r->nama_tertulis, 'jumlah' => (int) $r->jumlah];
            }
        }

        return $hasil;
    }
}
