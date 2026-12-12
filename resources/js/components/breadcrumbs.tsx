import { Breadcrumb, BreadcrumbItem, BreadcrumbLink, BreadcrumbList, BreadcrumbPage, BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { type BreadcrumbItem as BreadcrumbItemType } from '@/types';
import { usePage } from '@inertiajs/react';
import { Fragment, useMemo } from 'react';

interface SimpulMenu {
    title: string;
    route: string | null;
    children?: SimpulMenu[];
}

/**
 * Jalur halaman dari sebuah tautan: tanpa query string, hash, dan garis miring
 * penutup. Null untuk "#", tautan kosong, atau tautan ke situs lain.
 */
function jalurTautan(href: string | null | undefined): string | null {
    if (!href || href === '#') return null;
    let jalur = href;
    if (/^[a-z][a-z0-9+.-]*:/i.test(href)) {
        try {
            const url = new URL(href);
            if (typeof window !== 'undefined' && url.origin !== window.location.origin) return null;
            jalur = url.pathname;
        } catch {
            return null;
        }
    }
    jalur = jalur.split(/[?#]/)[0].replace(/\/+$/, '');
    return jalur === '' ? '/' : jalur;
}

/** Jalur -> judul menu, menurut urutan sidebar (menu pertama yang memakai rute itu menang). */
function petaJudulMenu(menus: SimpulMenu[]): Map<string, string> {
    const peta = new Map<string, string>();
    const jelajah = (simpul: SimpulMenu[]) => {
        for (const menu of simpul) {
            const jalur = jalurTautan(menu.route);
            if (jalur && !peta.has(jalur)) peta.set(jalur, menu.title);
            if (menu.children?.length) jelajah(menu.children);
        }
    };
    jelajah(menus);
    return peta;
}

/**
 * Jejak halaman di bilah atas. Butir yang menaut ke halaman yang juga menjadi
 * menu memakai judul menu dari Settings > Menu Manager, jadi mengganti judul
 * menu di sana ikut mengganti jejak halamannya. Judul yang ditulis halaman
 * hanya dipakai untuk butir yang bukan menu (halaman sunting, rincian, dsb).
 */
export function Breadcrumbs({ breadcrumbs }: { breadcrumbs: BreadcrumbItemType[] }) {
    const { menus } = usePage().props as { menus?: SimpulMenu[] };
    const judulMenu = useMemo(() => petaJudulMenu(Array.isArray(menus) ? menus : []), [menus]);
    const judul = (item: BreadcrumbItemType) => {
        const jalur = jalurTautan(item.href);
        return (jalur !== null && judulMenu.get(jalur)) || item.title;
    };

    return (
        <>
            {breadcrumbs.length > 0 && (
                <Breadcrumb>
                    <BreadcrumbList>
                        {breadcrumbs.map((item, index) => {
                            const isLast = index === breadcrumbs.length - 1;
                            return (
                                <Fragment key={index}>
                                    <BreadcrumbItem>
                                        {isLast ? (
                                            <BreadcrumbPage>{judul(item)}</BreadcrumbPage>
                                        ) : (
                                            <BreadcrumbLink href={item.href}>{judul(item)}</BreadcrumbLink>
                                        )}
                                    </BreadcrumbItem>
                                    {!isLast && <BreadcrumbSeparator />}
                                </Fragment>
                            );
                        })}
                    </BreadcrumbList>
                </Breadcrumb>
            )}
        </>
    );
}
