<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiskJenis extends Model
{
    use SoftDeletes;

    protected $table = 'risk_jenis';

    protected $fillable = [
        'kode',
        'nama',
        'urutan',
    ];

    /** Format tampilan gabungan "kode - nama", sesuai format lama JENIS_RISIKO_OPTIONS. */
    public function getLabelAttribute(): string
    {
        return "{$this->kode} - {$this->nama}";
    }
}
