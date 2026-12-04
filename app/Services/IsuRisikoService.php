<?php

namespace App\Services;

use App\Models\IsuRisiko;
use App\Models\LaporanKejadianRisiko;
use App\Models\Opd;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

/**
 * Aturan "Isu, Masalah & Kejadian" di I_a KRS Pemda, II_a KRS PD, dan III_a KRO PD.
 *
 * Siapa melihat apa (keputusan pemilik 4 Desember 2026):
 *  - Admin, super-admin, dan peran lintas OPD (canViewAllOpd) melihat semua butir
 *    satu jenjang, disaring OPD yang dipilih di halaman bila ada.
 *  - PIC melihat butir OPD-nya sendiri saja. Di tingkat Pemda, butir tanpa OPD
 *    (isu RPJMD yang berlaku untuk seluruh daerah) juga terlihat.
 *
 * Siapa boleh menambah, mengubah, dan menghapus: admin dan super-admin untuk
 * semua butir; PIC untuk butir OPD-nya sendiri. Butir PIC selalu tercatat atas
 * OPD akunnya, dan PIC hanya boleh memilih sumber "Input sendiri", "Media",
 * "Renstra", atau "Renja" (bukan "Lapor Kejadian", yang diisi lewat penerusan).
 *
 * Kejadian dari Lapor Kejadian masuk lewat teruskanLaporan(): hanya laporan yang
 * sudah diverifikasi, oleh admin, tanpa identitas pelapor.
 */
class IsuRisikoService
{
    private const SUMBER_PIC = ['input_sendiri', 'media', 'renstra', 'renja'];

    public function bolehLihatSemua(User $user): bool
    {
        return $user->canViewAllOpd();
    }

    public function bolehKelolaSemua(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'super-admin']);
    }

    public function bolehUbah(User $user, IsuRisiko $isu): bool
    {
        if ($this->bolehKelolaSemua($user)) {
            return true;
        }

        return $user->opd_id !== null && $isu->opd_id !== null && (int) $isu->opd_id === (int) $user->opd_id
            && $isu->sumber !== 'lapor_kejadian';
    }

    /**
     * Butir satu jenjang untuk halaman.
     *
     * @return array{butir: list<array<string, mixed>>, opsi: array<string, mixed>}
     */
    public function daftar(User $user, string $tingkat, ?int $opdTerpilih = null, ?string $periode = null, ?int $tahun = null): array
    {
        $q = IsuRisiko::query()->with('opd:id,nama')->where('tingkat', $tingkat);
        $this->saringAkses($q, $user, $tingkat);
        if ($opdTerpilih !== null && $this->bolehLihatSemua($user)) {
            $q->where('opd_id', $opdTerpilih);
        }
        if ($tingkat === 'kro' && $tahun !== null) {
            $q->where(fn ($w) => $w->where('tahun', $tahun)->orWhereNull('tahun'));
        }
        if ($tingkat !== 'kro' && $periode !== null) {
            $q->where(fn ($w) => $w->where('periode', $periode)->orWhereNull('periode'));
        }

        $butir = $q->orderByRaw("FIELD(jenis, 'kejadian', 'isu_strategis', 'permasalahan', 'potensi')")
            ->orderByDesc('tanggal')->orderBy('id')->get()
            ->map(fn (IsuRisiko $i) => [
                'id' => $i->id,
                'opd_id' => $i->opd_id,
                'opd' => $i->opd?->nama,
                'jenis' => $i->jenis,
                'sumber' => $i->sumber,
                'uraian' => $i->uraian,
                'rujukan' => $i->rujukan,
                'keterangan' => $i->keterangan,
                'tautan' => $i->tautan,
                'tanggal' => $i->tanggal?->format('Y-m-d'),
                'sudah_jadi_risiko' => $i->sudah_jadi_risiko,
                'boleh_ubah' => $this->bolehUbah($user, $i),
            ])->values()->all();

        return [
            'butir' => $butir,
            'opsi' => [
                'jenis' => IsuRisiko::JENIS,
                'sumber' => IsuRisiko::SUMBER,
                'sumber_boleh' => $this->bolehKelolaSemua($user)
                    ? array_values(array_diff(array_keys(IsuRisiko::SUMBER), ['lapor_kejadian']))
                    : self::SUMBER_PIC,
                'boleh_tambah' => $this->bolehKelolaSemua($user) || $user->opd_id !== null,
                'pilih_opd' => $this->bolehKelolaSemua($user),
                'opd' => $this->bolehKelolaSemua($user) ? Opd::orderBy('nama')->get(['id', 'nama'])->all() : [],
            ],
        ];
    }

    /** @param  array<string, mixed>  $data  sudah divalidasi */
    public function simpan(User $user, string $tingkat, array $data): IsuRisiko
    {
        $isi = $this->isiYangBoleh($user, $tingkat, $data);

        return IsuRisiko::create($isi + ['tingkat' => $tingkat, 'dibuat_oleh' => $user->id]);
    }

    /** @param  array<string, mixed>  $data  sudah divalidasi */
    public function ubah(User $user, IsuRisiko $isu, array $data): IsuRisiko
    {
        $this->pastikanBolehUbah($user, $isu);
        $isu->update($this->isiYangBoleh($user, $isu->tingkat, $data, $isu));

        return $isu;
    }

    public function hapus(User $user, IsuRisiko $isu): void
    {
        $this->pastikanBolehUbah($user, $isu);
        $isu->delete();
    }

    /**
     * Meneruskan Lapor Kejadian yang sudah diverifikasi menjadi butir "kejadian".
     * Identitas pelapor (nama, surel, HP) sengaja tidak ikut.
     */
    public function teruskanLaporan(User $user, LaporanKejadianRisiko $laporan): IsuRisiko
    {
        if (! $this->bolehKelolaSemua($user)) {
            abort(403, 'Hanya Admin yang dapat meneruskan laporan ke daftar isu.');
        }
        if ($laporan->status === 'baru') {
            throw ValidationException::withMessages(['laporan' => 'Laporan harus diverifikasi lebih dulu sebelum diteruskan.']);
        }
        $ada = IsuRisiko::withTrashed()->where('laporan_kejadian_id', $laporan->id)->first();
        if ($ada) {
            if ($ada->trashed()) {
                $ada->restore();
            }

            return $ada;
        }

        $tingkat = match ($laporan->risiko_terdaftar_tipe) {
            'irs_pemda' => 'pemda',
            'iro_pd' => 'kro',
            default => 'pd',
        };
        $uraian = trim($laporan->kejadian);
        if ($laporan->tempat) {
            $uraian .= ' (tempat: '.trim($laporan->tempat).')';
        }

        return IsuRisiko::create([
            'tingkat' => $tingkat,
            'opd_id' => $laporan->opd_id,
            'periode' => $tingkat === 'kro' ? null : '2025-2029',
            'tahun' => $tingkat === 'kro' ? (int) $laporan->waktu_kejadian->format('Y') : null,
            'jenis' => 'kejadian',
            'sumber' => 'lapor_kejadian',
            'uraian' => $uraian,
            'rujukan' => $laporan->pemicu ? 'Pemicu: '.trim($laporan->pemicu) : null,
            'keterangan' => 'Lapor Kejadian Risiko no. '.$laporan->id.', status '.$laporan->status,
            'tanggal' => $laporan->waktu_kejadian,
            'laporan_kejadian_id' => $laporan->id,
            'dibuat_oleh' => $user->id,
        ]);
    }

    /** @param  Builder<IsuRisiko>  $q */
    private function saringAkses(Builder $q, User $user, string $tingkat): void
    {
        if ($this->bolehLihatSemua($user)) {
            return;
        }
        $opd = $user->opd_id;
        $q->where(function ($w) use ($opd, $tingkat) {
            $opd === null ? $w->whereRaw('1 = 0') : $w->where('opd_id', $opd);
            if ($tingkat === 'pemda') {
                $w->orWhereNull('opd_id');
            }
        });
    }

    private function pastikanBolehUbah(User $user, IsuRisiko $isu): void
    {
        if (! $this->bolehUbah($user, $isu)) {
            abort(403, 'Anda hanya dapat mengubah isu milik perangkat daerah Anda sendiri.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function isiYangBoleh(User $user, string $tingkat, array $data, ?IsuRisiko $lama = null): array
    {
        $kelola = $this->bolehKelolaSemua($user);
        if (! $kelola && $user->opd_id === null) {
            abort(403, 'Akun Anda belum ditautkan ke perangkat daerah mana pun. Hubungi Admin untuk menautkannya.');
        }
        $sumber = (string) $data['sumber'];
        $boleh = $kelola ? array_diff(array_keys(IsuRisiko::SUMBER), ['lapor_kejadian']) : self::SUMBER_PIC;
        if (! in_array($sumber, $boleh, true)) {
            throw ValidationException::withMessages(['sumber' => 'Sumber ini tidak dapat dipilih.']);
        }

        return [
            'opd_id' => $kelola ? ($data['opd_id'] ?? null) : ($lama?->opd_id ?? $user->opd_id),
            'periode' => $tingkat === 'kro' ? null : ($data['periode'] ?? $lama?->periode ?? '2025-2029'),
            'tahun' => $tingkat === 'kro' ? ($data['tahun'] ?? $lama?->tahun ?? (int) now()->format('Y')) : null,
            'jenis' => $data['jenis'],
            'sumber' => $sumber,
            'uraian' => trim((string) $data['uraian']),
            'rujukan' => $data['rujukan'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
            'tautan' => $data['tautan'] ?? null,
            'tanggal' => $data['tanggal'] ?? null,
            'sudah_jadi_risiko' => (bool) ($data['sudah_jadi_risiko'] ?? false),
        ];
    }
}
