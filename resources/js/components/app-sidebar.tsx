import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    useSidebar,
} from '@/components/ui/sidebar';

import { NavUser } from '@/components/nav-user';
import { bukaPencarianGlobal } from '@/components/pencarian-global';
import { iconMapper, onIconMapReady, preloadIconMap } from '@/lib/iconMapper';
import { cn } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/react';
import type { LucideIcon } from 'lucide-react';
import { ChevronDown, ChevronRight, Search } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';
import AppLogo from './app-logo';

// Ikon menu dimuat SATU PER SATU, hanya yang benar-benar dipakai.
//
// Dulu di sini dimuat icon-list.ts — satu bongkahan 759 KB berisi 3.500+ ikon
// — di SETIAP halaman, karena sidebar ada di setiap halaman. Menu hanya
// memakai 55 ikon; 98% unduhan itu tidak pernah terpakai.
//
// Preload-nya kini butuh daftar nama, dan daftar itu baru ada setelah props
// menu terbaca — jadi dipanggil dari dalam komponen (lihat useEffect di
// AppSidebar), bukan dari scope modul seperti dulu.

// Layout memicu router.reload({ only: ['menus'] }) di setiap navigasi
// (lihat app-sidebar-layout.tsx) supaya menu ikut permission terbaru —
// efek sampingnya, elemen scroll SidebarContent ikut re-render dan posisi
// scroll-nya reset ke atas. Simpan & pulihkan manual supaya posisi terakhir
// yang diklik user tetap terlihat, tidak "geser" ke atas.
const SIDEBAR_SCROLL_KEY = 'sidebar-scroll-top';

// Accordion tunggal: hanya SATU menu per level sibling yang boleh terbuka
// sekaligus (activeMenu = id menu itu, atau null kalau semua tertutup).
// Disimpan di sessionStorage per LEVEL (bukan React state biasa) supaya
// tidak ikut reset ketika router.reload({ only: ['menus'] }) di atas
// memicu re-render AppSidebar setiap navigasi. Key sessionStorage dibubuhi
// nomor level supaya submenu level-1 di bawah grup A tidak saling
// menutup dgn submenu level-1 di bawah grup B (tiap RenderMenu instance
// = satu level sibling = satu slot activeMenu sendiri, diidentifikasi
// oleh gabungan level + id induk terdekat yg lagi dirender).
// v2: dinaikkan dari 'sidebar-active-menu' krn skema lama pernah menyimpan
// scopeKey submenu sbg "open" yg tidak pernah dibersihkan sebelum fix
// unmount-saat-closed diterapkan — data lama itu bikin submenu (mis. CEE)
// tampak otomatis terbuka lagi meski baru saja diklik pertama kali.
const SIDEBAR_ACTIVE_MENU_KEY = 'sidebar-active-menu-v2';

function readActiveMenus(): Record<string, number | null> {
    try {
        return JSON.parse(sessionStorage.getItem(SIDEBAR_ACTIVE_MENU_KEY) ?? '{}');
    } catch {
        return {};
    }
}

function writeActiveMenus(map: Record<string, number | null>) {
    sessionStorage.setItem(SIDEBAR_ACTIVE_MENU_KEY, JSON.stringify(map));
}

interface MenuItem {
    id: number;
    title: string;
    route: string | null;
    icon: string;
    children?: MenuItem[];
}

function matchesUrl(route: string | null, currentUrl: string): boolean {
    // Cocokkan path persis, atau sebagai sub-path (diikuti "/" atau "?")
    // — bukan sekadar prefix string, karena itu salah mengenali
    // "/krs_irs_pemda_visualisasi" sebagai aktif untuk menu dengan
    // route "/krs_irs_pemda" (prefix-nya kebetulan sama).
    return !!route && (currentUrl === route || currentUrl.startsWith(`${route}/`) || currentUrl.startsWith(`${route}?`));
}

function containsActiveRoute(menu: MenuItem, currentUrl: string): boolean {
    if (matchesUrl(menu.route, currentUrl)) return true;
    return (menu.children ?? []).some((child) => child && containsActiveRoute(child, currentUrl));
}

// Warna unik per grup menu level-0 (Dashboard, Utilities, dll) — dipilih
// deterministik dari id menu supaya stabil antar render/reload tanpa perlu
// kolom warna baru di DB. Dipakai pada ikon grup (selalu, agar sidebar
// mudah dipindai) & aksen border/teks saat grup itu aktif.
/**
 * Warna ikon per grup menu. Dua rona karena latarnya dua: menu utama berdiri
 * langsung di atas biru tua sidebar (perlu rona muda, 300), sub menu berada
 * di kartu terang (perlu rona tua, 700; di tema gelap kartunya gelap, jadi
 * kembali ke rona muda).
 */
const GROUP_COLORS = [
    { atasBiru: 'text-sky-300', kartu: 'text-sky-700 dark:text-sky-300' },
    { atasBiru: 'text-emerald-300', kartu: 'text-emerald-700 dark:text-emerald-300' },
    { atasBiru: 'text-amber-300', kartu: 'text-amber-700 dark:text-amber-300' },
    { atasBiru: 'text-violet-300', kartu: 'text-violet-700 dark:text-violet-300' },
    { atasBiru: 'text-rose-300', kartu: 'text-rose-700 dark:text-rose-300' },
    { atasBiru: 'text-cyan-300', kartu: 'text-cyan-700 dark:text-cyan-300' },
    { atasBiru: 'text-orange-300', kartu: 'text-orange-700 dark:text-orange-300' },
    { atasBiru: 'text-fuchsia-300', kartu: 'text-fuchsia-700 dark:text-fuchsia-300' },
    { atasBiru: 'text-lime-300', kartu: 'text-lime-700 dark:text-lime-300' },
    { atasBiru: 'text-indigo-300', kartu: 'text-indigo-700 dark:text-indigo-300' },
];

/**
 * Gaya per tingkat menu (11 Des 2026). Tiap tingkat punya latar sendiri
 * supaya kelihatan bertingkat sekilas pandang:
 *
 *   tingkat 0  menu utama      huruf putih tebal langsung di atas biru tua
 *   tingkat 1  sub menu        kartu putih, huruf gelap
 *   tingkat 2  sub-sub menu    kartu biru muda bergaris tepi biru
 *   tingkat 3+ sub-sub-sub     kartu krem bergaris tepi emas
 *
 * Tiga keadaan, sama di semua tingkat:
 *   - sorot kursor: huruf dan ikon kuning, menu dikotakkan garis kuning; di
 *     kartu terang latarnya sekaligus jadi biru gelap, sebab kuning di atas
 *     putih tidak terbaca;
 *   - menu laman yang sedang terbuka: latar kuning penuh, huruf biru tua;
 *   - grup yang memuat laman terbuka: hurufnya kuning (di kartu: kuning tua),
 *     supaya jalur menuju laman itu terlihat.
 */
const KARTU_TINGKAT: Record<number, string> = {
    1: 'bg-white text-slate-900 shadow-md ring-1 ring-black/5 dark:bg-[hsl(224,42%,25%)] dark:text-white dark:ring-white/10',
    2: 'border-l-4 border-sky-500 bg-sky-50 text-slate-900 dark:border-sky-400 dark:bg-[hsl(224,38%,31%)] dark:text-white',
    3: 'border-l-4 border-amber-500 bg-[#f4ecd8] text-slate-900 dark:border-amber-400 dark:bg-[hsl(224,34%,37%)] dark:text-white',
};

function kartuTingkat(level: number): string {
    return KARTU_TINGKAT[Math.min(level, 3)];
}

const SOROT_KURSOR =
    'hover:!text-yellow-300 hover:ring-2 hover:ring-yellow-300 focus-visible:!text-yellow-300 focus-visible:ring-2 focus-visible:ring-yellow-300';

function gayaTombol(level: number, terbuka: boolean, memuatTerbuka: boolean): string {
    const ukuran =
        level === 0 ? 'text-[0.95rem] font-semibold' : level === 1 ? 'text-[0.9rem] font-medium' : level === 2 ? 'text-[0.85rem]' : 'text-[0.8rem]';
    if (terbuka) {
        return cn(
            ukuran,
            '!bg-yellow-400 font-bold !text-blue-950 shadow-sm hover:!bg-yellow-300 hover:ring-2 hover:ring-white focus-visible:ring-2 focus-visible:ring-white',
        );
    }
    if (level === 0) {
        return cn(ukuran, 'hover:!bg-white/10', SOROT_KURSOR, memuatTerbuka ? '!text-yellow-300' : 'text-white');
    }
    return cn(
        ukuran,
        'hover:!bg-blue-950 dark:hover:!bg-[hsl(224,60%,10%)]',
        SOROT_KURSOR,
        memuatTerbuka ? 'font-semibold !text-amber-700 dark:!text-yellow-300' : 'text-inherit',
    );
}

function groupColor(menuId: number) {
    return GROUP_COLORS[menuId % GROUP_COLORS.length];
}

/**
 * Flyout cascading murni React (TANPA Radix Popover) — dipakai grup menu
 * level-0 saat sidebar collapsed. Radix Popover (dicoba sebelumnya)
 * menampilkan konten dgn benar tapi klik di dalamnya tidak terdaftar
 * (kemungkinan konflik focus-trap/dismissable-layer internal yg sulit
 * didiagnosis tanpa akses browser langsung) — jadi diganti implementasi
 * manual yg predictable: posisi dihitung dari getBoundingClientRect()
 * trigger, di-render via createPortal ke document.body (fixed positioned,
 * lolos dari overflow/stacking-context sidebar), ditutup otomatis saat
 * pointerdown di luar (listener document, sama pola dgn menu Start
 * Windows lama: klik menu -> submenu muncul di samping -> klik item ->
 * langsung navigasi & menu tertutup).
 */
function SidebarFlyout({
    getAnchor,
    open,
    onClose,
    children,
}: {
    getAnchor: () => HTMLElement | null;
    open: boolean;
    onClose: () => void;
    children: React.ReactNode;
}) {
    const flyoutRef = useRef<HTMLDivElement>(null);
    const [pos, setPos] = useState<{ top: number; left: number } | null>(null);

    useEffect(() => {
        if (!open) {
            setPos(null);
            return;
        }
        let rafId = 0;
        const updatePos = () => {
            const rect = getAnchor()?.getBoundingClientRect();
            if (rect) {
                setPos({ top: rect.top, left: rect.right + 8 });
            } else {
                // Anchor belum ter-mount saat effect pertama jalan (race antara
                // ref-callback & effect ordering) — coba sekali lagi di frame
                // berikutnya sebelum menyerah, supaya flyout tetap muncul di posisi
                // yang benar dan bukan hilang diam-diam.
                rafId = requestAnimationFrame(updatePos);
            }
        };
        updatePos();
        window.addEventListener('scroll', updatePos, true);
        window.addEventListener('resize', updatePos);
        return () => {
            if (rafId) cancelAnimationFrame(rafId);
            window.removeEventListener('scroll', updatePos, true);
            window.removeEventListener('resize', updatePos);
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [open]);

    useEffect(() => {
        if (!open) return;
        const handlePointerDown = (e: PointerEvent) => {
            const target = e.target as Node;
            if (flyoutRef.current?.contains(target)) return;
            if (getAnchor()?.contains(target)) return;
            onClose();
        };
        const handleKeyDown = (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
        };
        document.addEventListener('pointerdown', handlePointerDown);
        document.addEventListener('keydown', handleKeyDown);
        return () => {
            document.removeEventListener('pointerdown', handlePointerDown);
            document.removeEventListener('keydown', handleKeyDown);
        };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [open, onClose]);

    if (!open || !pos) return null;

    return createPortal(
        <div
            ref={flyoutRef}
            style={{ position: 'fixed', top: pos.top, left: pos.left, zIndex: 50 }}
            className="bg-popover text-popover-foreground w-64 rounded-md border shadow-md"
        >
            {children}
        </div>,
        document.body,
    );
}

function RenderMenu({
    items,
    level = 0,
    groupColorOverride,
    scopeKey = 'root',
}: {
    items: MenuItem[];
    level?: number;
    /** Warna grup level-0 yg diteruskan ke anak2nya (submenu ikut warna induk). */
    groupColorOverride?: ReturnType<typeof groupColor>;
    /** Kunci unik utk slot accordion level ini — tiap grup induk membuka
     * scope activeMenu-nya sendiri (satu terbuka per level SIBLING, bukan
     * satu terbuka utk SELURUH sidebar) sesuai id induk terdekat + level. */
    scopeKey?: string;
}) {
    const { url: currentUrl } = usePage();
    const { state: sidebarState } = useSidebar();
    const [activeMenus, setActiveMenus] = useState<Record<string, number | null>>(readActiveMenus);
    const activeMenuId = activeMenus[scopeKey] ?? null;
    // Flyout cascading (bukan accordion inline) HANYA utk grup menu level-0
    // saat sidebar collapsed (mode ikon) — accordion inline yg mendorong
    // lebar konten ke samping tidak masuk akal di kolom sempit ikon-only
    // (lihat pola sidebar myut.ut.ac.id / menu Start Windows lama: klik grup
    // saat collapsed -> submenu muncul melayang di samping, bukan mendorong
    // layout). Level > 0 (submenu di dalam flyout) tetap accordion inline
    // biasa krn ruang flyout-nya sendiri sudah cukup lebar.
    const usesFlyout = level === 0 && sidebarState === 'collapsed';
    // ID menu yg flyout-nya SEDANG terbuka — satu instance RenderMenu
    // me-render BANYAK item sibling via .map(), jadi state ini WAJIB
    // menyimpan id (bukan boolean tunggal), kalau tidak semua item level-0
    // akan berbagi 1 status buka/tutup yg sama (bug: klik grup A ikut
    // membuka/menutup grup B krn keduanya baca boolean yg sama).
    const [openFlyoutId, setOpenFlyoutId] = useState<number | null>(null);
    const anchorRefs = useRef<Map<number, HTMLElement>>(new Map());

    // Layout memicu router.reload({ only: ['menus'] }) tiap navigasi, mengganti
    // referensi array `items` — reset flyout yang sedang terbuka supaya tidak
    // tersisa menunjuk anchor lama yang sudah ter-unmount (dead anchor).
    useEffect(() => {
        setOpenFlyoutId(null);
    }, [items]);

    if (!Array.isArray(items)) return null;

    // Klik menu yg belum aktif -> buka menu itu (otomatis menutup sibling
    // lain krn cuma ada 1 slot activeMenu per scope). Klik menu yg sudah
    // aktif -> tutup (toggle ke null). Setiap kali menu di-toggle, SEMUA
    // scopeKey turunannya (submenu, sub-submenu, dst — level berapa pun di
    // bawahnya) ikut dihapus dari state tersimpan. Tanpa ini, scopeKey anak
    // yg pernah dibuka sebelumnya (mis. "Form Input:CEE" atau
    // "Form Input:CEE:1a") tetap tersimpan "open" di sessionStorage dan akan
    // langsung muncul terbuka lagi begitu induknya (Form Input) dibuka
    // ulang — padahal seharusnya hanya SATU tingkat di bawah induk yg
    // ditampilkan, sisanya tertutup sampai diklik manual satu per satu.
    const toggleGroup = (id: number) => {
        setActiveMenus((prev) => {
            const currentlyOpen = (prev[scopeKey] ?? null) === id;
            const next: Record<string, number | null> = { ...prev, [scopeKey]: currentlyOpen ? null : id };

            // Hapus SEMUA scopeKey turunan menu ini — termasuk scopeKey milik
            // menu itu SENDIRI sbg induk (mis. "root:FormInputId"), BUKAN cuma
            // turunan-dari-turunannya. Sebelumnya hanya prefix
            // "scopeKey:id:" yg dibersihkan (turunan level+2 ke bawah), padahal
            // scopeKey level+1 milik menu ini sendiri ("scopeKey:id" TANPA titik
            // dua akhir) tidak ikut kehapus — itulah kenapa submenu yg PERNAH
            // dibuka sebelumnya (mis. CEE dgn scopeKey "root:FormInputId") tetap
            // "ingat" statusnya & langsung tampak terbuka lagi begitu Form Input
            // dibuka ulang, padahal seharusnya SEMUA level di bawah induk yg baru
            // dibuka wajib mulai dari keadaan tertutup.
            const descendantPrefix = `${scopeKey}:${id}`;
            for (const key of Object.keys(next)) {
                if (key === descendantPrefix || key.startsWith(`${descendantPrefix}:`)) {
                    delete next[key];
                }
            }

            writeActiveMenus(next);
            return next;
        });
    };

    return (
        <>
            {items.map((menu) => {
                if (!menu) return null;
                const Icon = iconMapper(menu.icon || 'Folder') as LucideIcon;
                const children = Array.isArray(menu.children) ? menu.children.filter(Boolean) : [];
                const hasChildren = children.length > 0;
                // Menu leaf (tanpa anak) hanya aktif kalau PATH-nya PERSIS sama
                // (query string diabaikan) — bukan sub-path — supaya menu tetangga
                // yang route-nya kebetulan jadi prefix (mis. "/backup" vs
                // "/backup/excel") tidak ikut tersorot. Aturan sub-path
                // (matchesUrl) tetap dipakai utk menu yang PUNYA anak (grup),
                // karena grup memang harus tetap tersorot saat salah satu anaknya
                // aktif.
                const currentPath = currentUrl.split('?')[0];
                const isActive = hasChildren ? matchesUrl(menu.route, currentUrl) : currentPath === menu.route;

                // Grup level-0 dapat warna barunya sendiri (deterministik per id);
                // submenu di bawahnya mewarisi warna induk supaya tetap terasa satu
                // grup saat sidebar di-scan sekilas.
                const color = level === 0 ? groupColor(menu.id) : (groupColorOverride ?? groupColor(menu.id));

                const memuatTerbuka = hasChildren && containsActiveRoute(menu, currentUrl);
                const activeClass = gayaTombol(level, isActive, memuatTerbuka && !isActive);
                // Ikon ikut kuning saat disorot; di menu terbuka (latar kuning)
                // ikonnya biru tua agar tetap terlihat.
                const warnaIkon = isActive ? '!text-blue-950' : cn(level === 0 ? color.atasBiru : color.kartu, 'group-hover/menu:!text-yellow-300');

                // Aksen border kiri kuning pada menu utama HANYA saat ia (atau
                // isinya) laman yang sedang terbuka.
                const accentBorderClass =
                    level === 0 ? `border-l-[3px] ${isActive || memuatTerbuka ? 'border-yellow-300' : 'border-transparent'}` : '';

                if (!menu.route && !hasChildren) return null;

                if (hasChildren) {
                    // Default terbuka kalau belum ada preferensi tersimpan DAN grup
                    // ini sedang berisi halaman aktif — HANYA di level-0 (grup
                    // paling atas), supaya saat pertama kali buka aplikasi, grup
                    // yang relevan langsung kelihatan tanpa perlu diklik. Level di
                    // bawahnya (submenu) TIDAK ikut auto-open berantai — harus
                    // diklik manual, sesuai logika accordion murni (satu per satu).
                    const isOpen = activeMenuId != null ? activeMenuId === menu.id : level === 0 && containsActiveRoute(menu, currentUrl);

                    const isFlyoutOpen = openFlyoutId === menu.id;

                    const triggerButton = (
                        <SidebarMenuButton
                            ref={
                                usesFlyout
                                    ? (el) => {
                                          if (el) anchorRefs.current.set(menu.id, el);
                                          else anchorRefs.current.delete(menu.id);
                                      }
                                    : undefined
                            }
                            type="button"
                            onClick={usesFlyout ? () => setOpenFlyoutId((v) => (v === menu.id ? null : menu.id)) : () => toggleGroup(menu.id)}
                            data-state={isOpen ? 'open' : 'closed'}
                            className={cn(
                                'group/menu !h-auto w-full min-w-0 !items-start justify-between gap-2 overflow-visible rounded-md transition-colors',
                                activeClass,
                                accentBorderClass,
                                level === 0 ? 'my-1 px-4 py-3' : 'px-3 py-2',
                                // Sidebar collapsible="icon" (lihat AppSidebar di bawah):
                                // saat collapsed, batalkan padding kiri/kanan & accent
                                // border (yg dihitung utk lebar penuh) supaya ikon
                                // benar2 center di kolom sempit ikon-only, bukan geser
                                // krn sisa padding/border dari mode expanded.
                                'group-data-[collapsible=icon]:!my-0.5 group-data-[collapsible=icon]:!justify-center group-data-[collapsible=icon]:!border-l-0 group-data-[collapsible=icon]:!p-2',
                            )}
                        >
                            <div className="flex min-w-0 items-start group-data-[collapsible=icon]:min-w-0">
                                <Icon
                                    className={cn(
                                        'mt-0.5 mr-3 size-4 shrink-0 group-data-[collapsible=icon]:mt-0 group-data-[collapsible=icon]:mr-0',
                                        warnaIkon,
                                    )}
                                />
                                <span className="overflow-visible text-left break-words text-clip whitespace-normal group-data-[collapsible=icon]:hidden">
                                    {menu.title}
                                </span>
                            </div>
                            <ChevronDown
                                className={cn(
                                    'mt-0.5 size-4 shrink-0 opacity-70 transition-transform duration-[250ms] ease-in-out group-hover/menu:opacity-100 group-data-[collapsible=icon]:hidden',
                                    isOpen && 'rotate-180',
                                )}
                            />
                        </SidebarMenuButton>
                    );

                    // Sidebar collapsed: klik grup -> flyout cascading muncul di
                    // samping sidebar (pola myut.ut.ac.id / menu Start Windows lama),
                    // BUKAN accordion inline yg mendorong lebar kolom ikon-only.
                    // Klik item di dalamnya langsung navigasi (Link biasa) & flyout
                    // tertutup otomatis krn Inertia me-navigate ke halaman baru;
                    // klik di luar flyout jg menutup (lihat SidebarFlyout).
                    if (usesFlyout) {
                        return (
                            <SidebarMenuItem key={menu.id}>
                                {triggerButton}
                                <SidebarFlyout
                                    getAnchor={() => anchorRefs.current.get(menu.id) ?? null}
                                    open={isFlyoutOpen}
                                    onClose={() => setOpenFlyoutId(null)}
                                >
                                    <div className={cn('border-b px-3 py-2 text-xs font-semibold tracking-wide uppercase', color.kartu)}>
                                        {menu.title}
                                    </div>
                                    <div className="max-h-[70vh] overflow-y-auto p-1.5">
                                        <SidebarMenu>
                                            <RenderMenu
                                                items={children}
                                                level={level + 1}
                                                groupColorOverride={color}
                                                scopeKey={`${scopeKey}:${menu.id}`}
                                            />
                                        </SidebarMenu>
                                    </div>
                                </SidebarFlyout>
                            </SidebarMenuItem>
                        );
                    }

                    return (
                        <SidebarMenuItem key={menu.id}>
                            {triggerButton}
                            {/* Accordion smooth open/close via grid-template-rows 0fr<->1fr
                  (bukan height:auto/max-height fixed) — transisi tetap mulus
                  utk konten dgn tinggi bervariasi (jumlah submenu berbeda2
                  per grup), tanpa perlu ukur tinggi manual pakai JS. */}
                            <div
                                className="grid overflow-hidden transition-[grid-template-rows] duration-[250ms] ease-in-out"
                                style={{ gridTemplateRows: isOpen ? '1fr' : '0fr' }}
                            >
                                <div className="min-h-0">
                                    {/* Kartu pembungkus submenu — latarnya berbeda per tingkat
                      (kartuTingkat), supaya sub menu, sub-sub menu, dan
                      seterusnya terbedakan sekilas pandang dari biru sidebar. */}
                                    <div className={cn('my-1.5 ml-2 rounded-md p-1.5', kartuTingkat(level + 1))}>
                                        {/* RenderMenu turunan HANYA di-mount saat isOpen — kalau
                        selalu dimount (cuma disembunyikan via CSS), state
                        activeMenus miliknya sendiri (React state terpisah
                        per instance) akan tetap "ingat" submenu yg pernah
                        dibuka sebelumnya, sehingga saat induknya dibuka
                        ulang, anak-cucu ikut terbuka lagi tanpa diklik.
                        Unmount+remount memaksa submenu selalu mulai dari
                        keadaan tertutup (satu tingkat saja) tiap kali induk
                        dibuka, sesuai logika accordion murni. */}
                                        {isOpen && (
                                            <SidebarMenu>
                                                <RenderMenu
                                                    items={children}
                                                    level={level + 1}
                                                    groupColorOverride={color}
                                                    scopeKey={`${scopeKey}:${menu.id}`}
                                                />
                                            </SidebarMenu>
                                        )}
                                    </div>
                                </div>
                            </div>
                        </SidebarMenuItem>
                    );
                }

                return (
                    <SidebarMenuItem key={menu.id}>
                        <SidebarMenuButton
                            asChild
                            className={cn(
                                'group/menu !h-auto w-full min-w-0 !items-start overflow-visible rounded-md transition-colors',
                                activeClass,
                                accentBorderClass,
                                level === 0 ? 'my-1 px-4 py-3' : 'px-3 py-2',
                                // Sama seperti tombol grup di atas — center-kan ikon saat
                                // sidebar collapsed, jangan warisi padding/border mode expanded.
                                'group-data-[collapsible=icon]:!my-0.5 group-data-[collapsible=icon]:!justify-center group-data-[collapsible=icon]:!border-l-0 group-data-[collapsible=icon]:!p-2',
                            )}
                        >
                            <Link href={menu.route || '#'}>
                                {/* Ikon + teks dibungkus dalam satu flex, sama seperti menu
                    bergrup di atas — supaya jarak ikon→teks (mr-3) konsisten.
                    Tanpa pembungkus ini, ikon jadi anak langsung tombol dan
                    ikut kena gap-2 bawaan SidebarMenuButton di ATAS mr-3,
                    membuat jaraknya lebih lebar dari menu lain (mis. Dashboard). */}
                                <div className="flex min-w-0 items-start group-data-[collapsible=icon]:min-w-0">
                                    <Icon
                                        className={cn(
                                            'mt-0.5 mr-3 size-4 shrink-0 group-data-[collapsible=icon]:mt-0 group-data-[collapsible=icon]:mr-0',
                                            warnaIkon,
                                        )}
                                    />
                                    <span className="!truncate-none text-left break-words whitespace-normal group-data-[collapsible=icon]:hidden">
                                        {menu.title}
                                    </span>
                                </div>
                                {level > 0 && (
                                    <ChevronRight className="mt-0.5 ml-auto size-4 shrink-0 opacity-50 group-hover/menu:opacity-100 group-data-[collapsible=icon]:hidden" />
                                )}
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                );
            })}
        </>
    );
}

export function AppSidebar() {
    const { menus = [] } = usePage().props as { menus?: MenuItem[] };
    const contentRef = useRef<HTMLDivElement>(null);
    // Paksa satu re-render setelah peta ikon (dimuat async, lihat
    // preloadIconMap() di atas) siap, supaya ikon menu yg sempat fallback ke
    // LayoutGrid pada render pertama langsung terganti ikon aslinya — hanya
    // relevan pada kunjungan pertama sebelum chunk ke-cache browser.
    const [, forceRerenderAfterIconsReady] = useState(0);
    useEffect(() => onIconMapReady(() => forceRerenderAfterIconsReady((n) => n + 1)), []);

    // Mulai mengunduh ikon yang dipakai menu ini, termasuk anak-anaknya.
    // Dijalankan ulang setiap daftar menu berubah — menu yang baru
    // ditambahkan Admin ikut terunduh tanpa perlu memuat ulang halaman.
    useEffect(() => {
        const kumpulkan = (daftar: MenuItem[]): (string | null | undefined)[] => daftar.flatMap((m) => [m.icon, ...kumpulkan(m.children ?? [])]);

        preloadIconMap(kumpulkan(menus));
    }, [menus]);

    // Pulihkan posisi scroll HANYA SEKALI saat mount (dependency array kosong)
    // — sebelumnya effect ini tidak punya dependency array sama sekali,
    // jadi berjalan ulang di SETIAP render (termasuk saat props `menus`
    // berubah akibat navigasi Inertia biasa), memaksa scrollTop kembali ke
    // posisi tersimpan setiap kali dan bisa "melawan" scroll manual
    // pengguna yang sedang berlangsung. Listener scroll (menyimpan posisi
    // terkini ke sessionStorage) tetap aktif selama komponen ter-mount,
    // tidak perlu di-reset ulang tiap render.
    useEffect(() => {
        const el = contentRef.current;
        if (!el) return;

        const saved = sessionStorage.getItem(SIDEBAR_SCROLL_KEY);
        if (saved) {
            el.scrollTop = Number(saved);
        }

        const handleScroll = () => {
            sessionStorage.setItem(SIDEBAR_SCROLL_KEY, String(el.scrollTop));
        };
        el.addEventListener('scroll', handleScroll);
        return () => el.removeEventListener('scroll', handleScroll);
    }, []);

    return (
        <Sidebar
            collapsible="icon"
            variant="inset"
            className="border-sidebar-border bg-sidebar/95 supports-[backdrop-filter]:bg-sidebar/60 border-r backdrop-blur"
        >
            {/* border-sidebar-border (bukan border-b polos yg jatuh ke token
          --border global) — supaya garis pemisah header/menu ikut warna
          sidebar sendiri & tetap kontras di dark mode, bukan warna netral
          yg didesain utk konteks halaman biasa. */}
            {/* group-data-[collapsible=icon]:px-2 — px-4 bawaan (16px kiri+kanan)
          ditambah lebar logo 32px melebihi lebar sidebar collapsed (3rem/
          48px), membuat logo terlihat terpotong/terdesak oleh overflow
          container saat sidebar di-collapse ke mode ikon. */}
            {/* strip gradient tipis warna identitas Aceh di tepi atas
          header — wrapper relative LOKAL di dalam SidebarHeader saja
          (bukan pada elemen Sidebar terluar yg fixed), supaya tidak
          mengganggu positioning fixed sidebar. */}
            <SidebarHeader className="border-sidebar-border relative overflow-hidden border-b px-4 py-3 group-data-[collapsible=icon]:px-2">
                <div
                    className="from-primary via-primary/70 to-primary/20 pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r"
                    aria-hidden="true"
                />
                <div className="from-primary/[0.08] pointer-events-none absolute inset-0 bg-gradient-to-b to-transparent" aria-hidden="true" />
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild className="hover:bg-transparent">
                            <Link href="/dashboard" prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
                {/* Pencarian Ctrl+K di puncak sidebar (dulu di topbar). Membuka
                    dialog milik PencarianGlobal lewat peristiwa, jadi pintasan
                    papan ketiknya tetap satu. */}
                <button
                    type="button"
                    onClick={bukaPencarianGlobal}
                    title="Cari (Ctrl+K)"
                    aria-label="Cari (Ctrl+K)"
                    className="relative mt-3 flex w-full items-center gap-2 rounded-md border border-white/30 bg-white/10 px-3 py-2 text-sm font-medium text-white transition-colors group-data-[collapsible=icon]:mt-2 group-data-[collapsible=icon]:justify-center group-data-[collapsible=icon]:px-0 hover:bg-white/15 hover:text-yellow-300 hover:ring-2 hover:ring-yellow-300 focus-visible:ring-2 focus-visible:ring-yellow-300 focus-visible:outline-none"
                >
                    <Search className="size-4 shrink-0" />
                    <span className="flex-1 text-left group-data-[collapsible=icon]:hidden">Cari menu…</span>
                    <kbd className="rounded border border-white/40 bg-white/15 px-1.5 py-0.5 text-[10px] font-semibold group-data-[collapsible=icon]:hidden">
                        Ctrl K
                    </kbd>
                </button>
            </SidebarHeader>

            {/* motif kerawang khas pintu Aceh (belah ketupat + titik)
          sbg tekstur latar area menu — wrapper relative LOKAL di dalam
          SidebarContent (yg sudah scrollable overflow-y-auto bawaan,
          BUKAN elemen fixed), aman dari masalah containing-block. */}
            {/* motif kerawang dipasang LANGSUNG sbg background-image milik
          SidebarContent sendiri (bukan elemen <div absolute inset-0> anak)
          dgn backgroundAttachment 'local' — supaya background ikut SCROLL
          bersama konten, bukan menempel statis relatif viewport container.
          Percobaan sebelumnya (svg / div absolute anak) selalu terpotong
          setinggi jendela scroll SidebarContent (yg fixed oleh flex-1
          min-h-0), tidak ikut memanjang saat submenu expand membuat
          scrollHeight konten jauh lebih tinggi dari jendela tsb. */}
            <SidebarContent
                ref={contentRef}
                className="relative px-2 py-4"
                style={{
                    // Opacity di-encode langsung ke stroke/fill svg (fill-opacity /
                    // stroke-opacity), BUKAN properti CSS `opacity` di style ini —
                    // `opacity` di sini akan menembus ke SELURUH konten SidebarContent
                    // (termasuk teks menu), bukan cuma background-image-nya.
                    backgroundImage: `url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='28' height='28'%3E%3Cpath d='M14 2 L26 14 L14 26 L2 14 Z' fill='none' stroke='%23888' stroke-width='1.25' stroke-opacity='0.12'/%3E%3Ccircle cx='14' cy='14' r='2.25' fill='%23888' fill-opacity='0.12'/%3E%3C/svg%3E")`,
                    backgroundRepeat: 'repeat',
                    backgroundAttachment: 'local',
                }}
            >
                <div
                    className="pointer-events-none absolute inset-y-0 right-0 w-20 opacity-[0.16] dark:opacity-[0.22]"
                    style={{ background: 'linear-gradient(90deg, transparent, var(--primary))' }}
                    aria-hidden="true"
                />
                <SidebarMenu className="relative">
                    <RenderMenu items={menus} />
                </SidebarMenu>
            </SidebarContent>
            <SidebarFooter className="border-sidebar-border border-t px-4 py-3">
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
