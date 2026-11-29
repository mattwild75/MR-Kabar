<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Bank soal pre-test dan post-test: 25 butir per jenis, nomor yang sama
 * mengukur indikator yang sama (soal setara, "sama makna beda penyoalan").
 *
 * Isinya tidak pernah ditulis di kode karena repositori GitHub publik; diimpor
 * lewat halaman Kelola. Kunci tidak pernah dikirim ke ponsel peserta.
 *
 * Bank soal punya EDISI. Sesi yang sudah dimulai terkunci pada edisi yang
 * aktif saat itu (TesSesi::edisiSoal), jadi hasil pelatihan lama tetap dinilai
 * dengan soalnya sendiri walaupun bank soal kemudian diganti. Lihat
 * BankSoalTesService.
 */
class TesSoal extends Model
{
    /** Lima bagian kisi-kisi, lima soal per bagian. */
    public const BAGIAN = [
        1 => 'Mengenal Laut',
        2 => 'Awak Kapal',
        3 => 'Lima Pelampung',
        4 => 'Membaca Peta',
        5 => 'Membunyikan Lonceng',
    ];

    public const PILIHAN = ['A', 'B', 'C', 'D'];

    protected $table = 'tes_soal';

    protected $fillable = [
        'edisi', 'jenis', 'nomor', 'bagian', 'indikator', 'pertanyaan',
        'pilihan_a', 'pilihan_b', 'pilihan_c', 'pilihan_d', 'kunci', 'pembahasan',
    ];

    public static function namaBagian(int $bagian): string
    {
        return self::BAGIAN[$bagian] ?? 'Bagian '.$bagian;
    }

    /** Edisi terbaru satu jenis tes: dipakai sesi yang belum dimulai dan ditampilkan di Kelola. */
    public static function edisiAktif(string $jenis): int
    {
        return (int) (self::where('jenis', $jenis)->max('edisi') ?: 1);
    }

    /**
     * Soal satu jenis tes pada satu edisi (bawaan: edisi aktif), urut nomor.
     *
     * @return Collection<int, TesSoal> dikunci per nomor
     */
    public static function bank(string $jenis, ?int $edisi = null): Collection
    {
        return self::where('jenis', $jenis)
            ->where('edisi', $edisi ?? self::edisiAktif($jenis))
            ->orderBy('nomor')
            ->get()
            ->keyBy('nomor');
    }

    /** @return array<string, string> */
    public function pilihan(): array
    {
        return ['A' => $this->pilihan_a, 'B' => $this->pilihan_b, 'C' => $this->pilihan_c, 'D' => $this->pilihan_d];
    }
}
