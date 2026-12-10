import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import { index as shopIndex } from '@/routes/shop';
import type { ShopFilters, ShopPagination } from '@/types/storefront';
import { cn } from '@/lib/utils';

type ShopPaginationProps = {
    pagination: ShopPagination;
    filters: ShopFilters;
};

function pageWindow(current: number, last: number): number[] {
    const start = Math.max(1, current - 2);
    const end = Math.min(last, current + 2);

    return Array.from({ length: end - start + 1 }, (_, index) => start + index);
}

function pageHref(page: number, filters: ShopFilters): string {
    return shopIndex.url({
        query: {
            q: filters.q || undefined,
            marca: filters.marca || undefined,
            tipo: filters.tipo || undefined,
            precio_min: filters.precio_min ?? undefined,
            precio_max: filters.precio_max ?? undefined,
            page: page > 1 ? page : undefined,
        },
    });
}

export default function ShopPaginationNav({
    pagination,
    filters,
}: ShopPaginationProps) {
    if (pagination.last_page <= 1) {
        return null;
    }

    const pages = pageWindow(pagination.current_page, pagination.last_page);
    const linkClass =
        'inline-flex size-10 items-center justify-center border border-black/15 text-sm font-semibold transition hover:border-brand hover:text-brand';

    return (
        <nav
            className="flex flex-col items-center justify-between gap-4 bg-white px-4 py-5 sm:flex-row"
            aria-label="Paginación de tienda"
        >
            <p className="text-sm text-steel">
                Mostrando{' '}
                <span className="font-semibold text-ink">
                    {pagination.from ?? 0}-{pagination.to ?? 0}
                </span>{' '}
                de{' '}
                <span className="font-semibold text-ink">{pagination.total}</span>
            </p>

            <div className="flex items-center gap-2">
                {pagination.current_page <= 1 ? (
                    <span
                        className={cn(linkClass, 'cursor-not-allowed opacity-40')}
                        aria-disabled="true"
                        aria-label="Página anterior"
                    >
                        <ChevronLeft className="size-4" />
                    </span>
                ) : (
                    <Link
                        href={pageHref(pagination.current_page - 1, filters)}
                        preserveScroll
                        className={linkClass}
                        aria-label="Página anterior"
                    >
                        <ChevronLeft className="size-4" />
                    </Link>
                )}

                {pages[0] > 1 ? (
                    <>
                        <Link
                            href={pageHref(1, filters)}
                            preserveScroll
                            className={linkClass}
                        >
                            1
                        </Link>
                        {pages[0] > 2 ? (
                            <span className="px-1 text-steel">…</span>
                        ) : null}
                    </>
                ) : null}

                {pages.map((page) =>
                    page === pagination.current_page ? (
                        <span
                            key={page}
                            className="inline-flex size-10 items-center justify-center border border-brand bg-brand text-sm font-semibold text-white"
                            aria-current="page"
                        >
                            {page}
                        </span>
                    ) : (
                        <Link
                            key={page}
                            href={pageHref(page, filters)}
                            preserveScroll
                            className={linkClass}
                        >
                            {page}
                        </Link>
                    ),
                )}

                {pages[pages.length - 1] < pagination.last_page ? (
                    <>
                        {pages[pages.length - 1] < pagination.last_page - 1 ? (
                            <span className="px-1 text-steel">…</span>
                        ) : null}
                        <Link
                            href={pageHref(pagination.last_page, filters)}
                            preserveScroll
                            className={linkClass}
                        >
                            {pagination.last_page}
                        </Link>
                    </>
                ) : null}

                {pagination.current_page >= pagination.last_page ? (
                    <span
                        className={cn(linkClass, 'cursor-not-allowed opacity-40')}
                        aria-disabled="true"
                        aria-label="Página siguiente"
                    >
                        <ChevronRight className="size-4" />
                    </span>
                ) : (
                    <Link
                        href={pageHref(pagination.current_page + 1, filters)}
                        preserveScroll
                        className={linkClass}
                        aria-label="Página siguiente"
                    >
                        <ChevronRight className="size-4" />
                    </Link>
                )}
            </div>
        </nav>
    );
}
