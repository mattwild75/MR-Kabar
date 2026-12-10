<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Akun bersama CEE_Survey (peran 'cee-survey') dan LAPOR (peran
 * 'lapor-risiko') dipakai bergantian lewat kode QR, sering di perangkat yang
 * berpindah tangan: ponsel yang diedarkan di aula, laptop di meja tamu.
 * Kalau sesinya dibiarkan hidup sesudah orang pertama selesai, orang
 * berikutnya mewarisi sesi itu, termasuk daftar responden di halaman 1a
 * yang memuat jawaban orang sebelumnya.
 *
 * Karena itu setiap kiriman yang berhasil dari akun bersama langsung
 * mengakhiri sesinya, lalu pengirim diarahkan ke halaman terima kasih
 * publik. Akun pribadi (PIC, Admin, Super Admin) tidak terpengaruh: mereka
 * tetap masuk sebagai dirinya sendiri.
 */
trait MengakhiriSesiAkunBersama
{
    /** Peran akun bersama yang sesinya berakhir setelah satu kiriman. */
    private const PERAN_AKUN_BERSAMA = ['cee-survey', 'lapor-risiko'];

    protected function akunBersama(Request $request): bool
    {
        return (bool) $request->user()?->hasAnyRole(self::PERAN_AKUN_BERSAMA);
    }

    /**
     * Keluarkan akun bersama, lalu arahkan ke halaman terima kasih.
     *
     * $titipan dititipkan ke sesi BARU, sesudah sesi lama dihapus. Ini
     * penting untuk laporan kecurangan: nomor tiket dan kode aksesnya hanya
     * muncul sekali, dan harus tetap terbaca di halaman terima kasih.
     *
     * @param  'cee'|'lapor'  $jenis
     * @param  array<string, mixed>  $titipan
     */
    protected function keluarkanAkunBersama(Request $request, string $jenis, array $titipan): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('terima-kasih', ['jenis' => $jenis])->with($titipan);
    }
}
