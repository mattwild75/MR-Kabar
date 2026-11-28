<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SharesCetakContext;
use App\Models\Opd;
use App\Services\CetakSemuaFormService;
use App\Services\PdfPrintService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

/**
 * Form Cetak > Semua Form: pratinjau tiap form dan unduhan satu PDF berisi
 * form-form yang dicentang. Isi tiap form tetap dirakit oleh controller
 * cetaknya masing-masing; di sini hanya pemilihan dan penyatuan.
 */
class CetakSemuaFormController extends Controller
{
    use SharesCetakContext;

    public function __construct(private CetakSemuaFormService $layanan) {}

    public function index(Request $request)
    {
        [$opdId, $tahun] = $this->opdDanTahun($request);

        return Inertia::render('cetak/SemuaForm', [
            'forms' => $this->layanan->daftar(),
            'opdOptions' => $this->opdOptions($request),
            'bolehTanpaOpd' => $request->user()->canViewAllOpd(),
            'opdId' => $opdId,
            'tahun' => $tahun,
        ]);
    }

    public function pdf(Request $request)
    {
        [$opdId, $tahun] = $this->opdDanTahun($request);

        $kode = $this->layanan->saring(explode(',', $request->string('form')->toString()), $opdId);
        abort_if($kode === [], 422, 'Belum ada form yang dapat dicetak. Centang minimal satu form; form per OPD memerlukan OPD terpilih.');

        $urls = array_map(fn ($k) => url($this->layanan->alamat($k, $opdId, $tahun)), $kode);
        $label = $opdId ? Str::slug(Opd::findOrFail($opdId)->nama) : 'Pemda';

        return PdfPrintService::downloadGabungan(
            $request,
            $urls,
            "Form-Cetak-{$label}-{$tahun}",
            fn (array $berkas) => $this->layanan->satukan($berkas),
        );
    }

    /**
     * OPD dan tahun terpilih. Pengguna yang tidak berhak lintas OPD selalu
     * dikunci ke OPD-nya sendiri; yang berhak boleh tanpa OPD (tingkat Pemda).
     *
     * @return array{0: ?int, 1: int}
     */
    private function opdDanTahun(Request $request): array
    {
        $user = $request->user();
        $opdId = $user->canViewAllOpd()
            ? ($request->has('opd_id') ? ($request->integer('opd_id') ?: null) : $user->opd_id)
            : $user->opd_id;
        $this->ensureOpdAccessWith($request, $opdId);
        $tahun = $request->integer('tahun') ?: (int) $this->pengaturan()->tahun_penilaian;

        return [$opdId, $tahun];
    }

    private function opdOptions(Request $request)
    {
        $user = $request->user();
        if (! $user->canViewAllOpd()) {
            return Opd::where('id', $user->opd_id)->get(['id', 'nama']);
        }

        return Opd::orderBy('nama')->get(['id', 'nama']);
    }
}
