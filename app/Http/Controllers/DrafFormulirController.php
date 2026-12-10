<?php

namespace App\Http\Controllers;

use App\Services\DrafFormulirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Titik simpan draf formulir IRS/IRO di server, dipanggil hook
 * useDrafFormulir (opsi server). Hanya JSON; aturannya di DrafFormulirService.
 */
class DrafFormulirController extends Controller
{
    public function __construct(private DrafFormulirService $layanan) {}

    public function show(Request $request, string $kunci): JsonResponse
    {
        $draf = $this->layanan->ambil($request->user(), $kunci);

        return response()->json([
            'data' => $draf?->data,
            'waktu' => $draf ? $this->layanan->waktu($draf) : null,
        ]);
    }

    public function simpan(Request $request, string $kunci): JsonResponse
    {
        // Isi mentah, bukan $request->input(): middleware TrimStrings dan
        // ConvertEmptyStringsToNull memangkas spasi dan mengubah isian kosong
        // menjadi null, sehingga draf yang dipulihkan tidak lagi sama dengan
        // yang diketik (dan null merusak kolom teks formulir).
        $mentah = $request->getContent();
        if (strlen($mentah) > DrafFormulirService::BATAS_BYTE) {
            throw ValidationException::withMessages(['data' => 'Draf terlalu besar untuk disimpan di server.']);
        }
        $isi = json_decode($mentah, true);
        $data = is_array($isi) ? ($isi['data'] ?? null) : null;
        if (! is_array($data) || $data === [] || array_is_list($data)) {
            throw ValidationException::withMessages(['data' => 'Isi draf tidak dikenali.']);
        }
        $waktu = is_string($isi['waktu'] ?? null) ? $isi['waktu'] : null;
        try {
            $diketikPada = $waktu !== null ? Carbon::parse($waktu) : null;
        } catch (Throwable) {
            $diketikPada = null;
        }

        $draf = $this->layanan->simpan($request->user(), $kunci, $data, $diketikPada);

        return response()->json(['waktu' => $this->layanan->waktu($draf)]);
    }

    public function hapus(Request $request, string $kunci): JsonResponse
    {
        $this->layanan->hapus($request->user(), $kunci);

        return response()->json(['dihapus' => true]);
    }
}
