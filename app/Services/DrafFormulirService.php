<?php

namespace App\Services;

use App\Models\DrafFormulir;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Draf formulir di server untuk formulir isian panjang (lihat POLA_KUNCI).
 *
 * Keputusan pemilik 10 Desember 2026: apa pun yang terketik atau terklik di
 * formulir IRS/IRO wajib tersimpan sebagai draf di sistem, supaya PIC tidak
 * perlu mengisi ulang ketika penyimpanan gagal, peramban tertutup, atau
 * pindah komputer. Draf di peramban (localStorage, hook useDrafFormulir)
 * tetap berjalan; yang di sini salinan di server.
 *
 * Draf hanya terlihat oleh pemiliknya. Dihapus begitu isiannya tersimpan;
 * draf yang tidak disentuh MASA_SIMPAN_HARI dibersihkan saat pemiliknya
 * menyimpan draf lain (docs/RETENSI_DATA.md).
 */
class DrafFormulirService
{
    /**
     * Kunci yang diterima: nama formulir, lalu "baru" atau id baris yang
     * disunting, boleh diikuti sampai dua angka pembeda lagi (mis. OPD dan
     * tahun pada CEE: "cee-1a-12-2026"). Sejak 12 Desember 2026 berlaku juga
     * untuk formulir panjang lain: I_a/II_a/III_a, CEE 1a-1d, Form 8/9 dan 10,
     * Data Umum, MR Fraud, dan naskah Laporan 11-14.
     */
    public const POLA_KUNCI = '(irs-pemda|irs-pd|iro-pd|krs-pemda|krs-pd|kro-pd|cee-1[a-d]|monitoring-(89|10)|data-umum|fraud-risiko|laporan-1[1-4])-(baru|[0-9]{1,10}(-[0-9]{1,10}){0,2})';

    public const MASA_SIMPAN_HARI = 30;

    /** Batas ukuran satu draf (JSON), jauh di atas isian formulir risiko terpanjang. */
    public const BATAS_BYTE = 262144;

    public function ambil(User $pengguna, string $kunci): ?DrafFormulir
    {
        return DrafFormulir::where('user_id', $pengguna->id)->where('kunci', $kunci)->first();
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  CarbonInterface|null  $diketikPada  jam ketikan terakhir menurut perangkat pengisi
     */
    public function simpan(User $pengguna, string $kunci, array $data, ?CarbonInterface $diketikPada = null): DrafFormulir
    {
        // Jam perangkat yang melompat jauh ke depan tidak boleh membuat draf
        // ini selalu dianggap paling baru.
        if ($diketikPada !== null && $diketikPada->greaterThan(now()->addDay())) {
            $diketikPada = null;
        }
        // Peramban mengirim jam UTC, kolom menyimpan jam zona aplikasi (WIB)
        // tanpa keterangan zona: samakan dulu supaya tidak bergeser 7 jam.
        if ($diketikPada !== null) {
            $diketikPada = Carbon::instance($diketikPada)->setTimezone((string) config('app.timezone'));
        }
        $draf = DrafFormulir::updateOrCreate(
            ['user_id' => $pengguna->id, 'kunci' => $kunci],
            ['data' => $data, 'diketik_pada' => $diketikPada ?? now()],
        );
        // updateOrCreate tidak menyentuh updated_at bila isinya sama persis;
        // waktu draf harus tetap mengikuti ketikan terakhir.
        if (! $draf->wasRecentlyCreated && ! $draf->wasChanged()) {
            $draf->touch();
        }
        $this->bersihkanUsang($pengguna);

        return $draf;
    }

    /** Jam draf, untuk dibandingkan dengan draf di peramban. */
    public function waktu(DrafFormulir $draf): ?string
    {
        return ($draf->diketik_pada ?? $draf->updated_at)?->toIso8601String();
    }

    public function hapus(User $pengguna, string $kunci): void
    {
        DrafFormulir::where('user_id', $pengguna->id)->where('kunci', $kunci)->delete();
    }

    /** Draf milik pengguna ini yang tidak disentuh lebih dari MASA_SIMPAN_HARI. */
    public function bersihkanUsang(User $pengguna): int
    {
        return DrafFormulir::where('user_id', $pengguna->id)
            ->where('updated_at', '<', now()->subDays(self::MASA_SIMPAN_HARI))
            ->delete();
    }
}
