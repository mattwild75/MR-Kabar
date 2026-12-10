<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MenyaringPeriodePenilaian;
use App\Models\KrsPemda;
use App\Models\Opd;
use App\Services\HierarkiRisikoService;
use App\Services\IsuRisikoService;
use App\Services\KrsIrsSyncService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KrsPemdaController extends Controller
{
    use MenyaringPeriodePenilaian;

    public function __construct(private HierarkiRisikoService $hierarki) {}

    public function index(Request $request)
    {
        // KRS Pemda menurunkan RPJMD, yang berlaku lima tahunan - jadi yang
        // menyekatnya Periode Penilaian, bukan tahun.
        $periode = $this->periodeTerpilih($request);

        // I_a TIDAK punya user_id: ia satu kertas kerja tingkat Pemda yang
        // sama bagi semua, diturunkan dari RPJMD. Jadi penyaring perangkat
        // daerahnya bekerja pada kolom nama penanggung jawab indikator dan
        // program - satu baris bisa menyebut beberapa perangkat daerah
        // sekaligus, dan barisnya tampil kalau salah satunya cocok.
        $opdId = $this->opdTerpilih($request);
        $query = $this->saringPeriode(KrsPemda::orderBy('id'), $periode);
        $this->saringOpdLewatNama($query, $opdId, [
            'OPD IK TUJUAN RPJMD',
            'OPD IK SASARAN RPJMD',
            'OPD IK PROGRAM',
            'OPD PENANGGUNGJAWAB PROGRAM',
        ]);
        $rows = $query->get();

        return Inertia::render('krs/Index', [
            'isuRisiko' => app(IsuRisikoService::class)->daftar($request->user(), 'pemda', $opdId, $periode),
            'periode' => $periode,
            'opdId' => $opdId,
            'opdSaringanOptions' => $this->opdOptions($request),
            'periodeOptions' => $this->periodeOptions(KrsPemda::class),
            'visis' => $this->hierarki->pohonKrsPemda($rows),
            'opdOptions' => Opd::orderBy('nama')->pluck('nama'),
            'fieldOptions' => $this->hierarki->opsiIsian($rows, HierarkiRisikoService::KOLOM_KRS_PEMDA),
            'isAdmin' => auth()->user()?->canViewAllOpd() ?? false,
        ]);
    }

    private function validated(Request $request): array
    {
        $rules = [];
        $attributes = [];
        foreach (HierarkiRisikoService::KOLOM_KRS_PEMDA as $field) {
            $rules[$field] = ['nullable', 'string'];
            $attributes[$field] = $field;
        }
        // Program adalah unit terkecil hierarki (1 baris tabel = 1 Program),
        // jadi wajib diisi agar tidak muncul node kosong tanpa label di tree.
        $rules['PROGRAM PRIORITAS'] = ['required', 'string'];
        $rules['OPD PENANGGUNGJAWAB PROGRAM'] = ['required', 'string'];
        $attributes['OPD PENANGGUNGJAWAB PROGRAM'] = 'OPD Penanggung Jawab Program';

        return $request->validate($rules, [], $attributes);
    }

    /**
     * KRS_Pemda (I_a) lintas-OPD/RPJMD — bukan milik satu PIC, jadi
     * dibatasi per-ROLE (admin/super-admin saja), bukan row-level seperti
     * IRS_Pemda/KRS_PD/IRS_PD/KRO_PD/IRO_PD (lihat RiskOwnershipPolicy).
     */
    private function ensureCanManage(Request $request): void
    {
        if (! $request->user()->canViewAllOpd()) {
            abort(403, 'Hanya Admin/Super Admin yang dapat mengelola data Risiko Strategis Pemda.');
        }
    }

    public function store(Request $request, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $data = $this->validated($request);
        // Baris baru masuk ke periode yang sedang dilihat; kalau sedang
        // melihat seluruh periode, dipakai periode dari Data Umum.
        $data['PERIODE PENILAIAN'] = $this->periodeTerpilih($request)
            ?: $this->periodeBawaan($request);
        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('krs_pemda', $data);
        KrsPemda::create($data);
        $sync->sync();

        return redirect()->route('krs_pemda.index')
            ->with('success', 'Data berhasil ditambahkan.'.$this->hierarki->pesanPenyamaan($disamakan));
    }

    public function update(Request $request, KrsPemda $krs_pemda, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        [$data, $disamakan] = $this->hierarki->samakanTeksSimpul('krs_pemda', $this->validated($request), null, $krs_pemda->id);

        // Kartu program non-prioritas menggabungkan banyak baris — satu baris
        // per pasangan indikator dan perangkat daerah. Menyimpannya sebagai
        // satu baris akan menumpuk seluruh daftar ke dalam satu sel dan
        // meninggalkan baris lain apa adanya, sehingga datanya rangkap.
        $ringkas = $this->hierarki->selaraskanProgramNonPrioritas($krs_pemda, $data);
        if ($ringkas === null) {
            $krs_pemda->update($data);
        }
        $sync->sync();

        return redirect()->route('krs_pemda.index')
            ->with('success', 'Data berhasil diperbarui.'.($ringkas ? ' '.$ringkas : '').$this->hierarki->pesanPenyamaan($disamakan));
    }

    /**
     * Meng-edit SATU simpul non-daun (Visi/Misi/Tujuan/Sasaran) utuh: tabelnya
     * datar, jadi seluruh baris pembentuk simpul diubah sekaligus — lihat
     * HierarkiRisikoService::barisSimpul().
     */
    public function updateNode(Request $request, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $level = (string) $request->input('level');
        if (! $this->hierarki->tingkatDikenal('krs_pemda', $level)) {
            abort(422, 'Level node tidak dikenal.');
        }

        $match = (array) $request->input('match', []);   // nilai LAMA per kolom pengenal
        $values = (array) $request->input('values', []); // nilai BARU per kolom tingkat

        // Kolom utama tingkat tidak boleh kosong supaya simpul tidak tak berlabel.
        $primaryField = $this->hierarki->kolomSimpul('krs_pemda', $level)[0];
        if (trim((string) ($values[$primaryField] ?? '')) === '') {
            return back()->withErrors([$primaryField => "{$primaryField} tidak boleh kosong."]);
        }

        $rows = $this->hierarki->barisSimpul('krs_pemda', $level, $match);
        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        $this->hierarki->perbaruiSimpul('krs_pemda', $level, $rows, $values);
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Node berhasil diperbarui.');
    }

    /**
     * Menghapus SATU simpul non-daun beserta SELURUH baris di bawahnya,
     * satu batch supaya bisa dipulihkan sekelompok.
     */
    public function deleteNode(Request $request, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $level = (string) $request->input('level');
        if (! $this->hierarki->tingkatDikenal('krs_pemda', $level)) {
            abort(422, 'Level node tidak dikenal.');
        }

        $rows = $this->hierarki->barisSimpul('krs_pemda', $level, (array) $request->input('match', []));
        if ($rows->isEmpty()) {
            return back()->withErrors(['node' => 'Node tidak ditemukan (mungkin sudah berubah). Muat ulang halaman.']);
        }

        $this->hierarki->hapusSimpul($rows);
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Node beserta seluruh isinya berhasil dihapus.');
    }

    public function destroy(Request $request, KrsPemda $krs_pemda, KrsIrsSyncService $sync)
    {
        $this->ensureCanManage($request);

        $krs_pemda->delete();
        $sync->sync();

        return redirect()->route('krs_pemda.index')->with('success', 'Data berhasil dihapus.');
    }
}
