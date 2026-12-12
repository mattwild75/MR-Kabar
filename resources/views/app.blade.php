<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $setting = $page['props']['setting'] ?? null;
        // Halaman publik (panduan publik, edukasi tanpa login, terima kasih)
        // dan halaman galat tidak menerima prop `setting`. Favicon, SEO, dan
        // deskripsinya tetap diambil dari Settings > App Settings di sisi
        // server — ketiganya memang untuk umum, dan tidak ada kolom lain yang
        // ikut ke HTML. Basis data yang terputus (halaman galat) jatuh ke
        // nilai bawaan, bukan menggagalkan halaman.
        if (! is_array($setting)) {
            try {
                $baris = \App\Models\SettingApp::cached();
                $setting = $baris ? $baris->only(['nama_app', 'deskripsi', 'favicon', 'seo']) : null;
            } catch (\Throwable) {
                $setting = null;
            }
        }
        $appName = ($page['props']['identitas']['nama'] ?? null) ?: (($setting['nama_app'] ?? null) ?: config('app.name', 'Laravel'));
        $favicon = $setting['favicon'] ?? null;
    @endphp

    @php
        $seo = is_array($setting['seo'] ?? null) ? $setting['seo'] : [];
        $deskripsi = ($seo['description'] ?? null) ?: (($setting['deskripsi'] ?? null) ?: 'MR Kabar (Manajemen Risiko terKabar) — sistem manajemen risiko Pemerintah Kabupaten Aceh Barat: identifikasi, analisis, dan pemantauan risiko 49 perangkat daerah oleh Inspektorat. Risiko terKabar, Daerah Terjaga.');
        $publik = in_array(request()->path(), ['login', 'panduan-publik', 'edukasi'], true);
    @endphp

    <title inertia>{{ $appName }}</title>
    <meta name="description" content="{{ $deskripsi }}">
    @if(!empty($seo['keywords']))<meta name="keywords" content="{{ $seo['keywords'] }}">@endif
    {{-- Halaman di balik login tidak untuk mesin pencari; robots.txt sudah
         melarangnya, tag ini memastikannya walau halaman sempat terjangkau. --}}
    <meta name="robots" content="{{ $publik ? 'index, follow' : 'noindex, nofollow' }}">
    <meta name="google-site-verification" content="NcqvasuBZ9fxoHtlgqwt4fy_ITa4fzdnO1YAxczZwbw">
    <meta property="og:site_name" content="{{ $appName }}">
    <meta property="og:title" content="{{ ($seo['title'] ?? null) ?: $appName }}">
    <meta property="og:description" content="{{ $deskripsi }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($publik)<link rel="canonical" href="{{ url()->current() }}">@endif

    {{-- Apply the stored appearance preference before first paint, so the
         page never flashes the wrong theme while React boots and runs
         initializeTheme(). Mirrors the light/dark/system logic in
         resources/js/hooks/use-appearance.tsx. --}}
    <script>
        (function () {
            try {
                var stored = localStorage.getItem('appearance');
                var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                var isDark = stored === 'dark' || (stored !== 'light' && prefersDark);
                if (isDark) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {
                // localStorage/matchMedia unavailable — fall back to light.
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @if (!empty($favicon))
        <link rel="icon" href="{{ asset('storage/' . $favicon) }}" type="image/png">
    @else
        <link rel="icon" href="/favicon.ico" type="image/x-icon">
    @endif


    {{--
        Daftar rute Ziggy TIDAK dikirim ke /panduan-publik dan /edukasi. Halaman itu terbuka
        tanpa login, dan @routes tanpa penyaring menuliskan SELURUH 260 definisi
        rute ke dalam HTML — termasuk seluruh permukaan administrasi seperti
        roles.destroy dan users.reset-password. Rutenya sendiri tetap terkunci
        middleware, tetapi peta lengkap aplikasi jadi tersedia gratis bagi
        siapa pun yang membuka view-source. Ditemukan pada audit PASS 1.

        Halaman itu memang tidak memerlukannya: Public.tsx sengaja menulis
        '/login' apa adanya, bukan route('login'), karena Ziggy hanya tersedia
        di peramban (lihat komentarnya di berkas itu).
    --}}
    {{-- /terima-kasih juga: tujuan akun bersama sesudah sesinya diakhiri. --}}
    @unless (request()->routeIs('panduan.public', 'terima-kasih') || (request()->routeIs('edukasi', 'edukasi.tes.*') && ! auth()->check()))
        @routes
    @endunless
    @viteReactRefresh
    @vite(['resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
