<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasOpdFillStatus;
use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\KrsPd;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Services\HierarkiRisikoService;
use App\Services\IsuRisikoService;
use App\Services\KrsIrsPdSyncService;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * II_a KRS PD. Pohon, saran isian, peta isi otomatis, dan penyuntingan
 * simpulnya ada di HierarkiRisikoService; di sini hanya penerimaan
 * permintaan, penyaringan akses, dan izin per baris (RiskOwnershipPolicy).
 */
class KrsPdController extends Controller
{
    use HasOpdFillStatus;
    use MenyaringPeriodePenilaian;

    public function __construct(private HierarkiRisikoService $hierarki) {}

    public function index(Request $request)
    {
        $isAdmin = auth()->user()?->canViewAllOpd() ?? false;
        // KRS PD menurunkan Renstra, yang berlaku lima tahunan - jadi yang
        // menyekatnya Periode Penilaian, bukan tahun.
        $periode = $this->periodeTerpilih($request);

        // Baris hanya ditampilkan ke pemiliknya sendiri, kecuali admin/
        // super-admin yang melihat semua — konsisten dengan pembatasan
        // edit/hapus di RiskOwnershipPolicy. Pohon dan penomorannya dibangun
        // HANYA dari baris yang lolos saringan ini.
        $query = KrsPd::orderBy('id');
        if (! $isAdmin) {
            $query->where('user_id', auth()->id());
        }
        $this->saringPeriode($query, $periode);
        // Perangkat daerah sebuah baris diambil dari AKUN pemiliknya, bukan
        // dari kolom teks di dalam barisnya yang ejaannya berbeda-beda.
        $opdId = $this->opdTerpilih($request);
        $this->saringOpdPemilik($query, $opdId);
        $rows = $query->get();

        // Sasaran RPJMD di II_a adalah RUJUKAN ke I_a, dipilih dari daftar.
        $fieldOptions = $this->hierarki->opsiIsian($rows, HierarkiRisikoService::KOLOM_KRS_PD);
        $fieldOptions['SASARAN RPJMD'] = $this->hierarki->opsiRujukan(KrsPemda::query(), 'SASARAN RPJMD')->all();

        // Program Prioritas I_a untuk isi otomatis IK Program di form II_a.
        $program1a = $this->hierarki->petaProgram1a();
        $fieldOptions['PROGRAM PD'] = $this->hierarki->gabungSaranProgram($fieldOptions['PROGRAM PD'] ?? [], $program1a);

        return Inertia::render('krs_pd/Index', [
            'isuRisiko' => app(IsuRisikoService::class)->daftar($request->user(), 'pd', $opdId, $periode),
            'sasaranRpjmds' => $this->hierarki->pohonKrsPd($rows, $this->hierarki->kodeSasaranRpjmd()),
            'opdOptions' => Opd::orderBy('nama')->pluck('nama'),
            'opdList' => $isAdmin ? Opd::orderBy('nama')->get(['id', 'nama']) : [],
            'opdFillStatus' => $isAdmin ? $this->opdFillStatusByColumn(KrsPd::class, 'OPD PENANGGUNG JAWAB KEGIATAN') : [],
            'fieldOptions' => $fieldOptions,
            'program1aMap' => $program1a,
            'currentUserId' => auth()->id(),
            'isAdmin' => $isAdmin,
            'periode' => $periode,
            'opdId' => $opdId,
            'opdSaringanOptions' => $this->opdOptions($request),
            'periodeOptions' => $this->periodeOptions(KrsPd::class),
        ]);
    }

    private function validated(Request $request): array
    {
        $rules = [];
        $attributes = [];
        foreach (HierarkiRisikoService::KOLOM_KRS_PD as $field) {
            $rules[$field] = ['nullable', 'string'];
            $attributes[$field] = $field;
        }
        // SASARAN RPJMD boleh kosong: program NON-PRIORITAS (Tabel 4.1,
        // termasuk Kecamatan) memang tidak menurun dari Sasaran RPJMD. PROGRAM
        // PD & OPD tetap wajib supaya simpulnya punya label & penanggung jawab.
        $rules['SASARAN RPJMD'] = ['nullable', 'string'];
        $rules['PROGRAM PD'] = ['required', 'string'];
        $rules['SUBKEGIATAN PD'] = ['required', 'string'];
        $rules['OPD PENANGGUNG JAWAB KEGIATAN'] = ['required', 'string'];
        $attributes['OPD PENANGGUNG JAWAB KEGIATAN'] = 'OPD Penanggung Jawab Kegiatan';

        return $request->validate($rules, [], $attributes);
    }

    public function store(Request $request, KrsIrsPdSyncService $sync)
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        // Baris baru masuk ke periode yang sedang dilihat; kalau sedang
        // melihat seluruh periode, dipakai periode milik pengisinya sendiri.
        $data['PERIODE PENILAIAN'] = $this->periodeTerpilih($request)
            ?: $this->periodeBawaan($request);
        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('krs_pd', $data, $data['user_id']);
        KrsPd::create($data);
        $sync->sync();

        return redirect()->route('krs_pd.index')
            ->with('success', 'Data berhasil ditambahkan.'.$this->hierarki->pesanPenyamaan($disamakan));
    }

    public function update(Request $request, KrsPd $krs_pd, KrsIrsPdSyncService $sync)
    {
        $this->authorize('update', $krs_pd);

        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('krs_pd', $this->validated($request), $krs_pd->user_id, $krs_pd->id);
        $krs_pd->update($data);
        $sync->sync();

        return redirect()->route('krs_pd.index')
            ->with('success', 'Data berhasil diperbarui.'.$this->hierarki->pesanPenyamaan($disamakan));
    }

    /** Pemilik baris yang boleh disentuh: null = semua (admin). */
    private function hanyaMilik(): ?int
    {
        return (auth()->user()?->canViewAllOpd() ?? false) ? null : auth()->id();
    }

    /**
     * Edit satu simpul non-daun sekaligus. Non-admin hanya mengubah baris
     * miliknya, dan tiap baris tetap diperiksa policy-nya.
     */
    public function updateNode(Request $request, KrsIrsPdSyncService $sync)
    {
        $level = (string) $request->input('level');
        if (! $this->hierarki->tingkatDikenal('krs_pd', $level)) {
            abort(422, 'Level node tidak dikenal.');
        }

        $match = (array) $request->input('match', []);
        $values = (array) $request->input('values', []);

        $primaryField = $this->hierarki->kolomSimpul('krs_pd', $level)[0];
        if (trim((string) ($values[$primaryField] ?? '')) === '') {
            return back()->withErrors([$primaryField => "{$primaryField} tidak boleh kosong."]);
        }

        $rows = $this->hierarki->barisSimpul('krs_pd', $level, $match, $this->hanyaMilik());
        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        $this->hierarki->perbaruiSimpul('krs_pd', $level, $rows, $values,
            fn ($row) => $this->authorize('update', $row));
        $sync->sync();

        return redirect()->route('krs_pd.index')->with('success', 'Node berhasil diperbarui.');
    }

    /**
     * Menghapus SATU simpul non-daun (Tujuan/Sasaran PD/Program/Kegiatan)
     * beserta seluruh barisnya, satu batch supaya bisa dipulihkan sekelompok.
     */
    public function deleteNode(Request $request, KrsIrsPdSyncService $sync)
    {
        $level = (string) $request->input('level');
        if (! $this->hierarki->tingkatDikenal('krs_pd', $level)) {
            abort(422, 'Level node tidak dikenal.');
        }

        $rows = $this->hierarki->barisSimpul('krs_pd', $level, (array) $request->input('match', []), $this->hanyaMilik());
        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        $this->hierarki->hapusSimpul($rows, fn ($row) => $this->authorize('delete', $row));
        $sync->sync();

        return redirect()->route('krs_pd.index')->with('success', 'Node beserta seluruh isinya berhasil dihapus.');
    }

    public function destroy(KrsPd $krs_pd, KrsIrsPdSyncService $sync)
    {
        $this->authorize('delete', $krs_pd);

        $krs_pd->delete();
        $sync->sync();

        return redirect()->route('krs_pd.index')->with('success', 'Data berhasil dihapus.');
    }
}
