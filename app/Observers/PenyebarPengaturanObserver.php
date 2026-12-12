<?php

namespace App\Observers;

use App\Models\Opd;
use App\Models\RiskEntitasPenilai;
use App\Models\RiskJenis;
use App\Models\RiskMatrixCell;
use App\Services\PenyebarPengaturanService;
use Illuminate\Database\Eloquent\Model;

/**
 * Begitu isian Settings > Keterangan Pendukung diubah, salinannya di data
 * ikut diubah — lihat PenyebarPengaturanService. Dipasang pada peristiwa
 * "updated" model referensinya, jadi berlaku dari mana pun perubahannya
 * datang (halaman Keterangan Pendukung, perintah artisan, tinker), bukan
 * hanya dari satu controller.
 */
class PenyebarPengaturanObserver
{
    public function __construct(private readonly PenyebarPengaturanService $penyebar) {}

    public function updated(Model $model): void
    {
        if ($model instanceof Opd && $model->wasChanged('nama')) {
            $this->penyebar->namaOpdBerubah((string) $model->getOriginal('nama'), (string) $model->nama);
        } elseif ($model instanceof RiskJenis && $model->wasChanged(['kode', 'nama'])) {
            $this->penyebar->jenisRisikoBerubah(
                $model->getOriginal('kode').' - '.$model->getOriginal('nama'),
                $model->kode.' - '.$model->nama,
            );
        } elseif ($model instanceof RiskEntitasPenilai && $model->wasChanged('nama')) {
            $this->penyebar->entitasPenilaiBerubah((string) $model->getOriginal('nama'), (string) $model->nama);
        } elseif ($model instanceof RiskMatrixCell && $model->wasChanged('skala_risiko')) {
            $this->penyebar->selaraskanSkala();
        }
    }
}
