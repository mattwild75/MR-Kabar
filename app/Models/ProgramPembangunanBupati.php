<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Tabel 3.7 RPJM Kabupaten Aceh Barat Tahun 2025-2029 — "100 Program
 * Pembangunan Pemerintah Kabupaten Aceh Barat", dikelola lewat Settings >
 * Keterangan Pendukung. Lihat migrasi
 * 2026_07_27_145008_create_program_pembangunan_bupati_table.php.
 *
 * TIDAK punya kolom visi/misi sendiri (lihat migrasi
 * 2026_07_27_151318_drop_visi_misi_from_program_pembangunan_bupati_table)
 * — teks Visi/Misi diambil LIVE dari tbl_krs_pemda (kolom VISI/MISI)
 * berdasarkan misi_urutan, supaya satu-satunya sumber kebenaran Visi/Misi
 * tetap KRS Pemda (I_a), tidak ada duplikat teks yang bisa tidak sinkron.
 * Lihat KeteranganPendukungController::index() utk cara pengambilannya.
 */
class ProgramPembangunanBupati extends Model
{
    use SoftDeletes;

    protected $table = 'program_pembangunan_bupati';

    protected $fillable = [
        'nomor',
        'program_pembangunan',
        'branding',
        'perangkat_daerah',
        'misi_urutan',
    ];

    /** @return HasMany<ProgramBupatiRisiko, $this> */
    public function risikoTerkait(): HasMany
    {
        return $this->hasMany(ProgramBupatiRisiko::class, 'program_pembangunan_bupati_id');
    }

    /**
     * Kaitan risikonya ikut terhapus sementara bersama programnya, dengan cap
     * waktu yang sama, dan ikut pulih bersamanya. Kaitan yang sudah terhapus
     * lebih dulu (cap waktu lain) tetap di Data Terhapus. Hapus permanen
     * program menghapus permanen kaitannya lewat kunci asing cascade.
     */
    protected static function booted(): void
    {
        static::softDeleted(function (self $program) {
            ProgramBupatiRisiko::where('program_pembangunan_bupati_id', $program->id)
                ->update(['deleted_at' => $program->deleted_at]);
        });

        static::restoring(function (self $program) {
            if ($program->deleted_at !== null) {
                ProgramBupatiRisiko::onlyTrashed()
                    ->where('program_pembangunan_bupati_id', $program->id)
                    ->where('deleted_at', $program->deleted_at)
                    ->update(['deleted_at' => null]);
            }
        });
    }
}
