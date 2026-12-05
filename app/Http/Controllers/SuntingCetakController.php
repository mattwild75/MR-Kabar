<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MembatasiAksesOpd;
use App\Services\SuntingCetakService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Simpan satu sel yang disunting langsung di pratinjau Form Cetak (lihat
 * SuntingCetakService). Akun peninjau sudah ditolak ViewerReadOnly sebelum
 * sampai ke sini.
 */
class SuntingCetakController extends Controller
{
    use MembatasiAksesOpd;

    public function simpan(Request $request, SuntingCetakService $layanan): RedirectResponse
    {
        $data = $request->validate([
            'sumber' => ['required', 'string', 'max:40'],
            'id' => ['required', 'integer', 'min:1'],
            'kolom' => ['required', 'string', 'max:80'],
            'nilai' => ['nullable', 'string', 'max:20000'],
            'tahun' => ['nullable', 'string', 'max:10'],
        ]);

        $rekaman = $layanan->rekaman($data['sumber'], (int) $data['id']);

        if ($layanan->jenisAkses($data['sumber']) === 'pemilik') {
            $this->authorize('update', $rekaman);
        } else {
            $this->tolakOpdLain($request, $rekaman->getAttribute('opd_id'), 'Anda hanya dapat menyunting data perangkat daerah Anda sendiri.');
        }

        $layanan->simpan($rekaman, $data['sumber'], $data['kolom'], $data['nilai'] ?? null, $data['tahun'] ?? null);

        return back()->with('success', 'Perubahan tersimpan ke data asal.');
    }
}
