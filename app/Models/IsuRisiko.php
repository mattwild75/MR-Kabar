<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * Satu butir "Isu, Masalah & Kejadian" — bahan identifikasi risiko di I_a, II_a,
 * dan III_a. Aturan akses dan pengisiannya di IsuRisikoService.
 *
 * @property Carbon|null $tanggal
 */
class IsuRisiko extends Model
{
    use SoftDeletes;

    protected $table = 'isu_risiko';

    public const TINGKAT = ['pemda', 'pd', 'kro'];

    public const JENIS = [
        'isu_strategis' => 'Isu strategis',
        'permasalahan' => 'Permasalahan',
        'kejadian' => 'Kejadian (sudah terjadi)',
        'potensi' => 'Potensi risiko',
    ];

    public const SUMBER = [
        'rpjmd' => 'RPJMD',
        'renstra' => 'Renstra',
        'renja' => 'Renja',
        'media' => 'Media',
        'lapor_kejadian' => 'Lapor Kejadian',
        'input_sendiri' => 'Input sendiri',
    ];

    protected $fillable = [
        'tingkat', 'opd_id', 'periode', 'tahun', 'jenis', 'sumber', 'uraian', 'rujukan',
        'keterangan', 'tautan', 'tanggal', 'sudah_jadi_risiko', 'laporan_kejadian_id', 'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'tahun' => 'integer',
            'sudah_jadi_risiko' => 'boolean',
        ];
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class);
    }

    public function laporanKejadian(): BelongsTo
    {
        return $this->belongsTo(LaporanKejadianRisiko::class, 'laporan_kejadian_id');
    }
}
