import { router } from '@inertiajs/react';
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

export default function ShopPaginationNav({
    pagination,
    filters,
}: ShopPaginationProps) {
    if (pagination.last_page <= 1) {
        return null;
    }

    function goTo(page: number) {
        if (page < 1 || page > pagination.last_page || page === pagination.current_page) {
            return;
        }

        router.get(
            shopIndex.url(),
            {
                q: filters.q || undefined,
                marca: filters.marca || undefined,
                tipo: filters.tipo || undefined,
                precio_min: filters.precio_min ?? undefined,
                precio_max: filters.precio_max ?? undefined,
                page: page > 1 ? page : undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    const pages = pageWindow(pagination.current_page, pagination.last_page);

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
                <button
                    type="button"
                    onClick={() => goTo(pagination.current_page - 1)}
                    disabled={pagination.current_page <= 1}
                    className="inline-flex size-10 items-center justify-center border border-black/15 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-40"
                    aria-label="Página anterior"
                >
                    <ChevronLeft className="size-4" />
                </button>

                {pages[0] > 1 ? (
                    <>
                        <button
                            type="button"
                            onClick={() => goTo(1)}
                            className="inline-flex size-10 items-center justify-center border border-black/15 text-sm font-semibold transition hover:border-brand hover:text-brand"
                        >
                            1
                        </button>
                        {pages[0] > 2 ? (
                            <span className="px-1 text-steel">…</span>
                        ) : null}
                    </>
                ) : null}

                {pages.map((page) => (
                    <button
                        key={page}
                        type="button"
                        onClick={() => goTo(page)}
                        className={cn(
                            'inline-flex size-10 items-center justify-center border text-sm font-semibold transition',
                            page === pagination.current_page
                                ? 'border-brand bg-brand text-white'
                                : 'border-black/15 hover:border-brand hover:text-brand',
                        )}
                        aria-current={
                            page === pagination.current_page ? 'page' : undefined
                        }
                    >
                        {page}
                    </button>
                ))}

                {pages[pages.length - 1] < pagination.last_page ? (
                    <>
                        {pages[pages.length - 1] < pagination.last_page - 1 ? (
                            <span className="px-1 text-steel">…</span>
                        ) : null}
                        <button
                            type="button"
                            onClick={() => goTo(pagination.last_page)}
                            className="inline-flex size-10 items-center justify-center border border-black/15 text-sm font-semibold transition hover:border-brand hover:text-brand"
                        >
                            {pagination.last_page}
                        </button>
                    </>
                ) : null}

                <button
                    type="button"
                    onClick={() => goTo(pagination.current_page + 1)}
                    disabled={pagination.current_page >= pagination.last_page}
                    className="inline-flex size-10 items-center justify-center border border-black/15 transition hover:border-brand hover:text-brand disabled:cursor-not-allowed disabled:opacity-40"
                    aria-label="Página siguiente"
                >
                    <ChevronRight className="size-4" />
                </button>
            </div>
        </nav>
    );
}
