<?php

namespace Tests\Feature;

use App\Services\DasborService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Widget "Distribusi per Penyebab Risiko" di Dashboard membaca kategori dari
 * URAIAN PENYEBAB RISIKO, yang disimpan form sebagai
 * "Method - Int (uraian); Political - Eks (uraian)". Widget "Distribusi per
 * Respon Risiko RTP (AAMSA)" membaca RENCANA TINDAK PENGENDALIAN yang disimpan
 * sebagai "Abate (uraian); Mitigate (uraian)".
 */
class DistribusiPenyebabDasborTest extends TestCase
{
    use RefreshDatabase;

    private function baris(int $id, ?string $penyebab, ?string $rtp = null): array
    {
        return [
            'id' => $id,
            'tipe' => 'Strategis OPD',
            'owner_opd_nama' => 'DINAS UJI',
            'uraian_risiko' => "Risiko {$id}",
            'uraian_penyebab' => $penyebab,
            'skala_risiko' => 12,
            'rencana_tindak_pengendalian' => $rtp,
            'tahun' => '2025',
        ];
    }

    public function test_kategori_internal_dan_eksternal_dikenali_sekali_per_risiko(): void
    {
        $kategori = app(DasborService::class)->kategoriPenyebab(
            'Method - Int (proses lambat); Method - Int (dokumen lemah); Man - Int (SDM kurang); Political - Eks (kebijakan pusat); Lainnya - Int (x)'
        );

        $this->assertSame([
            ['kategori' => 'Method', 'kelompok' => 'Internal', 'uraian' => ['proses lambat', 'dokumen lemah']],
            ['kategori' => 'Men', 'kelompok' => 'Internal', 'uraian' => ['SDM kurang']],
            ['kategori' => 'Political', 'kelompok' => 'Eksternal', 'uraian' => ['kebijakan pusat']],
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
        // Di bawah tiap risiko hanya uraian penyebab kategori yang dibuka.
        $this->assertSame([['a'], ['c']], array_column($hasil[0]['risiko'], 'rincian'));
        $this->assertSame([['b']], array_column($hasil[1]['risiko'], 'rincian'));
        $this->assertSame([['Kurangnya monitoring karena keterbatasan SDM']], array_column($hasil[2]['risiko'], 'rincian'));
    }

    public function test_respon_aamsa_dipecah_di_luar_kurung(): void
    {
        $respon = app(DasborService::class)->kategoriRespon(
            'Abate (Menyusun peta jalan (roadmap) inovasi; menetapkan SOP); Share/Transfer (asuransi); Lainnya (x)'
        );

        $this->assertSame([
            ['kategori' => 'Abate', 'uraian' => ['Menyusun peta jalan (roadmap) inovasi; menetapkan SOP']],
            ['kategori' => 'Share/Transfer', 'uraian' => ['asuransi']],
        ], $respon, 'titik koma di dalam kurung bukan pemisah; respon di luar AAMSA diabaikan');
    }

    public function test_distribusi_respon_berurutan_aamsa_lalu_teks_bebas_lalu_tanpa_rtp(): void
    {
        $hasil = app(DasborService::class)->buildDistribusiRespon(collect([
            $this->baris(1, null, 'Mitigate (m1)'),
            $this->baris(2, null, 'Abate (a1); Mitigate (m2)'),
            $this->baris(3, null, 'Memperkuat koordinasi'),
            $this->baris(4, null, null),
        ]));

        $this->assertSame([
            ['Abate', 1],
            ['Mitigate', 2],
            ['Belum dikategorikan', 1],
            ['Belum ada RTP', 1],
        ], array_map(fn ($g) => [$g['kategori'], $g['jumlah']], $hasil));
        $this->assertSame([['m1'], ['m2']], array_column($hasil[1]['risiko'], 'rincian'));
        $this->assertSame('respon', $hasil[0]['satuan']);
    }
}
