<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Menu yang boleh dilihat satu pengguna, menurut Settings > Menu Manager.
 *
 * Satu sumber untuk sidebar (middleware ShareMenus) dan pencarian Ctrl+K
 * (PencarianController), supaya judul, ikon, urutan, dan izin yang diatur di
 * Menu Manager berlaku sama di keduanya. Sebelumnya pencarian membaca tabel
 * menu tanpa memeriksa izin sama sekali, jadi menu yang tersembunyi di sidebar
 * tetap muncul di hasil cari dan berakhir 403 saat diklik.
 *
 * Akun bersama CEE_Survey dan LAPOR hanya diberi segelintir menu. Daftarnya
 * dulu dicocokkan lewat JUDUL menu, sehingga satu judul yang diganti di Menu
 * Manager diam-diam menghilangkan menu itu dari akun bersama. Sekarang
 * dicocokkan lewat RUTE menu, yang tidak ikut berubah saat judulnya diganti.
 * Grup (rute "#") ikut tampil selama punya anak yang tampil.
 */
class MenuPenggunaService
{
    /** Rute menu yang ditampilkan untuk akun bersama CEE_Survey (role cee-survey). */
    public const RUTE_CEE_SURVEY = ['/dashboard', '/panduan', '/edukasi', '/data-umum', '/cee/1a', '/cee/1b', '/cee/1c', '/cee/1d'];

    /** Rute menu yang ditampilkan untuk akun bersama LAPOR (role lapor-risiko). */
    public const RUTE_LAPOR_RISIKO = ['/dashboard', '/panduan', '/edukasi', '/lapor-kejadian'];

    /** Menu Kelola Pertanyaan CEE hanya untuk admin dan super-admin. */
    public const RUTE_KELOLA_PERTANYAAN_CEE = '/cee/pertanyaan';

    /**
     * Pohon menu yang tampil untuk $user: tiap simpul Menu berisi `children`.
     *
     * @return Collection<int, Menu>
     */
    public function pohon(User $user): Collection
    {
        $isCeeSurvey = $user->hasRole('cee-survey');
        $isLaporRisiko = $user->hasRole('lapor-risiko');
        $canManageCeeQuestions = $user->hasAnyRole(['admin', 'super-admin']);

        // Ambil semua menu secara flat dan hapus duplikat yang sama persis.
        // orderBy('order') SAJA (bukan orderBy('parent_id') dulu) — urutan
        // final antar-siblings ditentukan $bangun (filter per parent_id lalu
        // ->values()), jadi urutan SQL di sini hanya perlu menjamin tiap grup
        // sibling terurut oleh 'order'-nya sendiri. orderBy('parent_id')
        // duluan dulu membuat menu top-level tampil di sidebar TIDAK sinkron
        // dengan urutan yang diatur admin lewat drag-and-drop Menu Manager.
        $indexed = Menu::orderBy('order')
            ->get()
            ->unique(fn ($menu) => implode('|', [
                $menu->parent_id ?? 'root',
                $menu->title,
                $menu->route ?? '',
                $menu->icon ?? '',
                $menu->permission_name ?? '',
            ]))
            ->values()
            ->keyBy('id');

        $bangun = function ($parentId = null) use (&$bangun, $indexed, $user, $isCeeSurvey, $isLaporRisiko, $canManageCeeQuestions) {
            return $indexed
                ->filter(function ($menu) use ($parentId, $user, $isCeeSurvey, $isLaporRisiko, $canManageCeeQuestions) {
                    if ($menu->parent_id !== $parentId) {
                        return false;
                    }
                    if ($menu->permission_name && ! $user->can($menu->permission_name)) {
                        return false;
                    }
                    $rute = self::rute($menu->route);
                    if ($rute === self::RUTE_KELOLA_PERTANYAAN_CEE && ! $canManageCeeQuestions) {
                        return false;
                    }
                    // Grup tanpa tautan lolos di sini; ia dibuang di bawah bila
                    // tidak satu pun anaknya tampil.
                    if ($rute === null) {
                        return true;
                    }

                    return (! $isCeeSurvey || in_array($rute, self::RUTE_CEE_SURVEY, true))
                        && (! $isLaporRisiko || in_array($rute, self::RUTE_LAPOR_RISIKO, true));
                })
                ->map(function ($menu) use (&$bangun) {
                    $menu->setRelation('children', $bangun($menu->id)->values());

                    return $menu;
                })
                ->filter(fn ($menu) => ($menu->route && $menu->route !== '#') || $menu->children->isNotEmpty())
                ->values();
        };

        return $bangun();
    }

    /**
     * Menu bertautan (bukan grup) yang tampil untuk $user, datar.
     *
     * @return Collection<int, Menu>
     */
    public function daun(User $user): Collection
    {
        $hasil = collect();
        $jelajah = function (Collection $simpul) use (&$jelajah, $hasil) {
            foreach ($simpul as $menu) {
                if ($menu->route && $menu->route !== '#') {
                    $hasil->push($menu);
                }
                $jelajah($menu->children ?? collect());
            }
        };
        $jelajah($this->pohon($user));

        return $hasil;
    }

    /** Rute menu tanpa query string dan garis miring penutup; null untuk grup ("#") atau kosong. */
    public static function rute(?string $rute): ?string
    {
        $rute = trim((string) $rute);
        if ($rute === '' || $rute === '#') {
            return null;
        }
        $jalur = rtrim((string) strtok($rute, '?#'), '/');

        return $jalur === '' ? '/' : $jalur;
    }
}
