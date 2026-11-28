<?php

namespace Tests\Feature;

use App\Services\DasborService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Widget "Distribusi per Penyebab Risiko" di Dashboard membaca kategori dari
 * URAIAN PENYEBAB RISIKO, yang disimpan form sebagai
 * "Method - Int (uraian); Political - Eks (uraian)".
 */
class DistribusiPenyebabDasborTest extends TestCase
{
    use RefreshDatabase;

    private function baris(int $id, ?string $penyebab): array
    {
        return [
            'id' => $id,
            'tipe' => 'Strategis OPD',
            'owner_opd_nama' => 'DINAS UJI',
            'uraian_risiko' => "Risiko {$id}",
            'uraian_penyebab' => $penyebab,
            'skala_risiko' => 12,
            'rencana_tindak_pengendalian' => null,
            'tahun' => '2025',
        ];
    }

    public function test_kategori_internal_dan_eksternal_dikenali_sekali_per_risiko(): void
    {
        $kategori = app(DasborService::class)->kategoriPenyebab(
            'Method - Int (proses lambat); Method - Int (dokumen lemah); Man - Int (SDM kurang); Political - Eks (kebijakan pusat); Lainnya - Int (x)'
        );

        $this->assertSame([
            ['kategori' => 'Method', 'kelompok' => 'Internal'],
            ['kategori' => 'Men', 'kelompok' => 'Internal'],
            ['kategori' => 'Political', 'kelompok' => 'Eksternal'],
        ], $kategori, 'ejaan lama "Man" dibaca Men; kategori di luar daftar resmi diabaikan');
    }

    public function test_distribusi_menghitung_per_kategori_dan_menaruh_teks_bebas_paling_bawah(): void
    {
        $hasil = app(DasborService::class)->buildDistribusiPenyebab(collect([
            $this->baris(1, 'Method - Int (a); Economic - Eks (b)'),
            $this->baris(2, 'Method - Int (c)'),
            $this->baris(3, 'Kurangnya monitoring karena keterbatasan SDM'),
        ]));

        $ringkas = array_map(fn ($g) => [$g['kategori'], $g['kelompok'], $g['jumlah']], $hasil);

        $this->assertSame([
            ['Method (Internal)', 'Internal', 2],
            ['Economic (Eksternal)', 'Eksternal', 1],
            ['Belum dikategorikan', 'Belum', 1],
        ], $ringkas);
        $this->assertSame([1, 2], array_column($hasil[0]['risiko'], 'id'));
    }
}
