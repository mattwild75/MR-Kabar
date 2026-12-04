<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MembatasiAksesOpd;
use App\Models\IsuRisiko;
use App\Models\LaporanKejadianRisiko;
use App\Services\IsuRisikoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Tambah, ubah, hapus butir "Isu, Masalah & Kejadian" di I_a, II_a, dan III_a,
 * serta penerusan Lapor Kejadian yang sudah diverifikasi. Rutenya ada di bawah
 * path halaman masing-masing (/krs_pemda, /krs_pd, /kro_pd), sehingga ikut izin
 * menu halaman itu. Aturannya di IsuRisikoService.
 */
class IsuRisikoController extends Controller
{
    use MembatasiAksesOpd;

    public function __construct(private IsuRisikoService $layanan) {}

    public function store(Request $request): RedirectResponse
    {
        $this->layanan->simpan($request->user(), $this->tingkat($request), $this->validasi($request));

        return back()->with('success', 'Isu ditambahkan.');
    }

    public function update(Request $request, IsuRisiko $isuRisiko): RedirectResponse
    {
        $this->pastikanJenjang($isuRisiko, $this->tingkat($request));
        $this->tolakOpdLain($request, $isuRisiko->opd_id, 'Anda hanya dapat mengubah isu milik perangkat daerah Anda sendiri.');
        $this->layanan->ubah($request->user(), $isuRisiko, $this->validasi($request));

        return back()->with('success', 'Isu diperbarui.');
    }

    public function destroy(Request $request, IsuRisiko $isuRisiko): RedirectResponse
    {
        $this->pastikanJenjang($isuRisiko, $this->tingkat($request));
        $this->tolakOpdLain($request, $isuRisiko->opd_id, 'Anda hanya dapat menghapus isu milik perangkat daerah Anda sendiri.');
        $this->layanan->hapus($request->user(), $isuRisiko);

        return back()->with('success', 'Isu dipindahkan ke Data Terhapus.');
    }

    public function teruskan(Request $request, LaporanKejadianRisiko $laporanKejadian): RedirectResponse
    {
        $this->layanan->teruskanLaporan($request->user(), $laporanKejadian);

        return back()->with('success', 'Laporan diteruskan ke daftar isu, masalah & kejadian.');
    }

    /** @return array<string, mixed> */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'jenis' => ['required', Rule::in(array_keys(IsuRisiko::JENIS))],
            'sumber' => ['required', Rule::in(array_keys(IsuRisiko::SUMBER))],
            'uraian' => ['required', 'string', 'max:2000'],
            'rujukan' => ['nullable', 'string', 'max:500'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'tautan' => ['nullable', 'url', 'max:1000'],
            'tanggal' => ['nullable', 'date'],
            'opd_id' => ['nullable', 'integer', 'exists:opd,id'],
            'periode' => ['nullable', 'string', 'max:20'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'sudah_jadi_risiko' => ['nullable', 'boolean'],
        ]);
    }

    /** Jenjang dari rute (->defaults('tingkat', ...)), bukan dari isian pengguna. */
    private function tingkat(Request $request): string
    {
        $tingkat = (string) $request->route('tingkat');
        abort_unless(in_array($tingkat, IsuRisiko::TINGKAT, true), 404);

        return $tingkat;
    }

    private function pastikanJenjang(IsuRisiko $isu, string $tingkat): void
    {
        abort_unless($isu->tingkat === $tingkat, 404);
    }
}
