<?php

namespace App\Http\Middleware;

use App\Services\MenuPenggunaService;
use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membagikan pohon menu sidebar ke setiap halaman Inertia.
 *
 * Isi pohonnya (judul, ikon, urutan, izin, dan daftar putih akun bersama
 * CEE_Survey dan LAPOR) dirakit MenuPenggunaService, yang juga dipakai
 * pencarian Ctrl+K. Daftar putih akun bersama hanya menyembunyikan menu;
 * penolakan sesungguhnya tetap di RestrictCeeSurveyRole dan
 * RestrictLaporRisikoRole.
 */
class ShareMenus
{
    public function __construct(private MenuPenggunaService $menuPengguna) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        Inertia::share('menus', function () use ($user) {
            if (! $user) {
                return [];
            }

            return $this->menuPengguna->pohon($user);
        });

        return $next($request);
    }
}
