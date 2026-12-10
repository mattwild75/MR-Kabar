<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Kiriman formulir lewat Inertia (POST/PUT/PATCH/DELETE) yang gagal di server
 * dikembalikan ke halaman asal sebagai galat formulir, bukan halaman galat.
 *
 * Kenapa: Inertia 2 memproses halaman galat (errors/Index) sebagai kunjungan
 * yang BERHASIL, sehingga onSuccess formulir terpanggil. Akibatnya draf
 * terhapus, dialog tertutup, dan muncul toast "Data berhasil ditambahkan"
 * padahal tidak ada yang tersimpan. Itu yang dialami PIC BPKD pada 8-9
 * Desember 2026. Dengan kembali ke halaman asal plus pesan galat, onError
 * yang terpanggil: dialog tetap terbuka dan isiannya utuh.
 *
 * Isian yang melebihi panjang kolom (SQLSTATE 22001) diberi pesan di bawah
 * kolomnya sendiri, lengkap dengan batas dan panjang isian, supaya pengisi
 * tahu apa yang harus diringkas.
 */
final class GalatKirimanFormulir
{
    public const KUNCI_UMUM = 'galat_server';

    public static function berlaku(Request $request, int $status): bool
    {
        return $request->header('X-Inertia') !== null
            && ! in_array($request->method(), ['GET', 'HEAD'], true)
            && $request->hasSession()
            && ($status >= 500 || in_array($status, [403, 404, 419, 429], true));
    }

    /**
     * 303 untuk PUT, PATCH, dan DELETE; 302 selebihnya. Galat yang terjadi
     * sebelum HandleInertiaRequests (data tidak ditemukan saat pengikatan
     * rute, token CSRF kedaluwarsa) tidak melewati pengubah 302 ke 303 milik
     * Inertia, padahal dengan 302 peramban mengulang PUT atau DELETE ke
     * halaman tujuan dan formulirnya menerima galat 405, bukan pesan ini.
     */
    public static function statusKembali(Request $request): int
    {
        return in_array($request->method(), ['PUT', 'PATCH', 'DELETE'], true) ? 303 : 302;
    }

    /** @return array<string, string> */
    public static function pesan(Throwable $e, Request $request, int $status): array
    {
        $kolom = self::kolomKepanjangan($e);
        if ($kolom !== null) {
            $batas = self::batasPanjang($e, $kolom);
            $isian = $request->input($kolom);
            $panjang = is_string($isian) ? mb_strlen($isian) : null;
            $rincian = $batas !== null
                ? 'paling banyak '.$batas.' karakter'.($panjang !== null ? ', isian ini '.$panjang.' karakter' : '')
                : 'melebihi batas panjang kolom ini';

            return [
                $kolom => 'Isian terlalu panjang: '.$rincian.'. Ringkas lalu simpan lagi; isian lain tetap utuh.',
                self::KUNCI_UMUM => 'Data belum tersimpan: isian "'.$kolom.'" terlalu panjang ('.$rincian
                    .'). Isian Anda masih utuh di formulir dan tersimpan sebagai draf.',
            ];
        }

        return [self::KUNCI_UMUM => match ($status) {
            403 => 'Data belum tersimpan: Anda tidak berwenang mengubah data ini. Isian Anda masih utuh di formulir.',
            404 => 'Data belum tersimpan: data yang disunting sudah tidak ada, mungkin dihapus pengguna lain. Isian Anda masih utuh di formulir.',
            419 => 'Data belum tersimpan: sesi Anda sudah kedaluwarsa. Isian Anda masih utuh dan tersimpan sebagai draf; simpan lagi, atau masuk ulang bila diminta.',
            429 => 'Data belum tersimpan: terlalu banyak permintaan dalam waktu singkat. Tunggu sebentar lalu simpan lagi; isian Anda masih utuh.',
            default => 'Data belum tersimpan karena galat di server. Isian Anda masih utuh di formulir dan tersimpan sebagai draf; silakan simpan lagi. Bila terulang, hubungi admin.',
        }];
    }

    /** Nama kolom dari "Data too long for column 'X'" (MySQL 1406, SQLSTATE 22001). */
    public static function kolomKepanjangan(Throwable $e): ?string
    {
        for ($galat = $e; $galat !== null; $galat = $galat->getPrevious()) {
            if (preg_match("/Data too long for column '([^']+)'/", $galat->getMessage(), $cocok) === 1) {
                return $cocok[1];
            }
        }

        return null;
    }

    /** Panjang maksimum kolom menurut skema, mis. 255 untuk varchar(255). */
    private static function batasPanjang(Throwable $e, string $kolom): ?int
    {
        if (! $e instanceof QueryException) {
            return null;
        }
        if (preg_match('/^\s*(?:insert\s+into|update)\s+`?([A-Za-z0-9_]+)`?/i', $e->getSql(), $cocok) !== 1) {
            return null;
        }
        try {
            foreach (Schema::getColumns($cocok[1]) as $info) {
                if ($info['name'] === $kolom && preg_match('/\((\d+)\)/', (string) $info['type'], $angka) === 1) {
                    return (int) $angka[1];
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }
}
