<?php

namespace App\Observers;

use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Services\RujukanOpdService;

/**
 * Menyamakan tautan ber-kunci asing ke tabel `opd` setiap baris konteks
 * risiko disimpan (temuan R-08). Didaftarkan SESUDAH OpdSyncObserver,
 * supaya OPD yang baru dibuat dari isian itu sudah ada saat ditautkan.
 */
class RujukanOpdObserver
{
    public function __construct(private RujukanOpdService $rujukan) {}

    public function saved(KrsPemda|KrsPd|KroPd $model): void
    {
        $this->rujukan->perbaruiBaris($model);
    }
}
