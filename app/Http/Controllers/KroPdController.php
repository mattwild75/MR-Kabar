<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasOpdFillStatus;
use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\KroPd;
use App\Models\KrsPd;
use App\Models\Opd;
use App\Models\PengaturanPemda;
use App\Services\HierarkiRisikoService;
use App\Services\IsuRisikoService;
use App\Services\KroIroPdSyncService;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * III_a KRO PD. Pohon, saran isian, peta isi otomatis, penyuntingan simpul,
 * dan Ambil Data dari II_a ada di HierarkiRisikoService; di sini hanya
 * penerimaan permintaan, penyaringan akses, dan izin per baris.
 */
class KroPdController extends Controller
{
    use HasOpdFillStatus;
    use MenyaringPeriodePenilaian;

    public function __construct(private HierarkiRisikoService $hierarki) {}

    public function index(Request $request)
    {
        $isAdmin = auth()->user()?->canViewAllOpd() ?? false;
        // KRO PD turun sampai kegiatan yang anggarannya ditetapkan tahunan
        // lewat Renja dan DPA - jadi yang menyekatnya Tahun Penilaian.
        $tahun = $this->tahunTerpilih($request);

        // Baris hanya ditampilkan ke pemiliknya sendiri, kecuali admin/
        // super-admin yang melihat semua — konsisten dengan RiskOwnershipPolicy.
        $query = KroPd::orderBy('id');
        if (! $isAdmin) {
            $query->where('user_id', auth()->id());
        }
        $this->saringTahun($query, $tahun, 'TAHUN PENILAIAN');
        // Perangkat daerah sebuah baris diambil dari AKUN pemiliknya.
        $opdId = $this->opdTerpilih($request);
        $this->saringOpdPemilik($query, $opdId);
        $rows = $query->get();

        // Sasaran Renstra di III_a adalah RUJUKAN ke II_a, dipilih dari
        // daftar — ikut dibatasi ke milik sendiri supaya PIC tidak merujuk
        // Sasaran Renstra milik perangkat daerah lain.
        $sasaranRenstraQuery = KrsPd::query();
        if (! $isAdmin) {
            $sasaranRenstraQuery->where('user_id', auth()->id());
        }
        $fieldOptions = $this->hierarki->opsiIsian($rows, HierarkiRisikoService::KOLOM_KRO_PD);
        $fieldOptions['SASARAN RENSTRA'] = $this->hierarki->opsiRujukan($sasaranRenstraQuery, 'SASARAN STRATEGIS PD')->all();

        // Isi otomatis Program di form III_a dari Program PD di II_a.
        $program2a = $this->hierarki->petaProgram2a($isAdmin ? null : auth()->id());
        $fieldOptions['PROGRAM PD'] = $this->hierarki->gabungSaranProgram($fieldOptions['PROGRAM PD'] ?? [], $program2a);

        return Inertia::render('kro_pd/Index', [
            'isuRisiko' => app(IsuRisikoService::class)->daftar($request->user(), 'kro', $opdId, null, $tahun),
            'sasaranRenstras' => $this->hierarki->pohonKroPd($rows, $this->hierarki->kodeSasaranRenstra()),
            'opdOptions' => Opd::orderBy('nama')->pluck('nama'),
            'opdList' => $isAdmin ? Opd::orderBy('nama')->get(['id', 'nama']) : [],
            'opdFillStatus' => $isAdmin ? $this->opdFillStatusByColumn(KroPd::class, 'OPD PENANGGUNG JAWAB KEGIATAN') : [],
            'fieldOptions' => $fieldOptions,
            'program1aMap' => $program2a,
            'currentUserId' => auth()->id(),
            'isAdmin' => $isAdmin,
            'tahun' => $tahun,
            'opdId' => $opdId,
            'opdSaringanOptions' => $this->opdOptions($request),
            'tahunOptions' => $this->tahunOptions(KroPd::class, 'TAHUN PENILAIAN'),
        ]);
    }

    private function validated(Request $request): array
    {
        $rules = [];
        $attributes = [];
        foreach (HierarkiRisikoService::KOLOM_KRO_PD as $field) {
            $rules[$field] = ['nullable', 'string'];
            $attributes[$field] = $field;
        }
        // SASARAN RENSTRA boleh kosong: program NON-PRIORITAS tidak menurun
        // dari Sasaran Renstra. PROGRAM PD & OPD tetap wajib.
        $rules['SASARAN RENSTRA'] = ['nullable', 'string'];
        $rules['PROGRAM PD'] = ['required', 'string'];
        $rules['SUBKEGIATAN PD'] = ['required', 'string'];
        $rules['OPD PENANGGUNG JAWAB KEGIATAN'] = ['required', 'string'];
        $attributes['OPD PENANGGUNG JAWAB KEGIATAN'] = 'OPD Penanggung Jawab Kegiatan';

        return $request->validate($rules, [], $attributes);
    }

    public function store(Request $request, KroIroPdSyncService $sync)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        // Baris baru masuk ke tahun yang sedang dilihat; kalau sedang melihat
        // seluruh tahun, dipakai Tahun Aktif Pemda.
        $data['TAHUN PENILAIAN'] = $this->tahunTerpilih($request)
            ?: (int) PengaturanPemda::current()->tahun_penilaian;
        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('kro_pd', $data, $data['user_id']);
        KroPd::create($data);
        $sync->sync();

        return redirect()->route('kro_pd.index')
            ->with('success', 'Data berhasil ditambahkan.'.$this->hierarki->pesanPenyamaan($disamakan));
    }

    public function update(Request $request, KroPd $kro_pd, KroIroPdSyncService $sync)
    {
        $this->authorize('update', $kro_pd);

        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('kro_pd', $this->validated($request), $kro_pd->user_id, $kro_pd->id);
        $kro_pd->update($data);
        $sync->sync();

        return redirect()->route('kro_pd.index')
            ->with('success', 'Data berhasil diperbarui.'.$this->hierarki->pesanPenyamaan($disamakan));
    }

    /** Pemilik baris yang boleh disentuh: null = semua (admin). */
    private function hanyaMilik(): ?int
    {
        return (auth()->user()?->canViewAllOpd() ?? false) ? null : auth()->id();
    }

    /** Edit satu simpul non-daun (Program/Kegiatan) sekaligus; hormati pemilik baris. */
    public function updateNode(Request $request, KroIroPdSyncService $sync)
    {
        $level = (string) $request->input('level');
        if (! $this->hierarki->tingkatDikenal('kro_pd', $level)) {
            abort(422, 'Level node tidak dikenal.');
        }

        $match = (array) $request->input('match', []);
        $values = (array) $request->input('values', []);

        $primaryField = $this->hierarki->kolomSimpul('kro_pd', $level)[0];
        if (trim((string) ($values[$primaryField] ?? '')) === '') {
            return back()->withErrors([$primaryField => "{$primaryField} tidak boleh kosong."]);
        }

        $rows = $this->hierarki->barisSimpul('kro_pd', $level, $match, $this->hanyaMilik());
        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        $this->hierarki->perbaruiSimpul('kro_pd', $level, $rows, $values,
            fn ($row) => $this->authorize('update', $row));
        $sync->sync();

        return redirect()->route('kro_pd.index')->with('success', 'Node berhasil diperbarui.');
    }

    /** Hapus satu simpul non-daun beserta seluruh barisnya; hormati pemilik baris. */
    public function deleteNode(Request $request, KroIroPdSyncService $sync)
    {
        $level = (string) $request->input('level');
        if (! $this->hierarki->tingkatDikenal('kro_pd', $level)) {
            abort(422, 'Level node tidak dikenal.');
        }

        $rows = $this->hierarki->barisSimpul('kro_pd', $level, (array) $request->input('match', []), $this->hanyaMilik());
        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        $this->hierarki->hapusSimpul($rows, fn ($row) => $this->authorize('delete', $row));
        $sync->sync();

        return redirect()->route('kro_pd.index')->with('success', 'Node beserta seluruh isinya berhasil dihapus.');
    }

    public function destroy(KroPd $kro_pd, KroIroPdSyncService $sync)
    {
        $this->authorize('delete', $kro_pd);

        $kro_pd->delete();
        $sync->sync();

        return redirect()->route('kro_pd.index')->with('success', 'Data berhasil dihapus.');
    }

    /**
     * Ambil Data — impor massal baris II_a yang belum punya padanan di III_a.
     * Lihat HierarkiRisikoService::ambilDariKrsPd().
     */
    public function importFromKrsPd(Request $request, KroIroPdSyncService $sync)
    {
        $imported = $this->hierarki->ambilDariKrsPd($request->user(), $request->user()->canViewAllOpd());
        $sync->sync();

        $message = $imported > 0
            ? "{$imported} baris berhasil diambil dari KRS_PD."
            : 'Tidak ada data baru — semua baris KRS_PD sudah ada di KRO_PD.';

        return redirect()->route('kro_pd.index')->with('success', $message);
    }
}
