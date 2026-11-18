import { router } from '@inertiajs/react';
import { Search, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { index as shopIndex } from '@/routes/shop';
import type { FilterOptions, ShopFilters } from '@/types/storefront';
import { formatPrice } from '@/lib/storefront';

type ShopFiltersProps = {
    filters: ShopFilters;
    options: FilterOptions;
};

type FilterState = {
    q: string;
    marca: string;
    tipo: string;
    precioMin: number;
    precioMax: number;
};

function roundPrice(value: number): number {
    return Math.round(value);
}

export default function ShopFiltersPanel({
    filters,
    options,
}: ShopFiltersProps) {
    const absoluteMin = roundPrice(options.priceMin ?? 0);
    const absoluteMax = roundPrice(
        options.priceMax ?? Math.max(absoluteMin + 1000, 10000),
    );
    const span = Math.max(absoluteMax - absoluteMin, 1);

    const [state, setState] = useState<FilterState>({
        q: filters.q ?? '',
        marca: filters.marca ?? '',
        tipo: filters.tipo ?? '',
        precioMin: filters.precio_min ?? absoluteMin,
        precioMax: filters.precio_max ?? absoluteMax,
    });

    const stateRef = useRef(state);
    const skipNextSync = useRef(false);

    useEffect(() => {
        stateRef.current = state;
    }, [state]);

    useEffect(() => {
        if (skipNextSync.current) {
            skipNextSync.current = false;

            return;
        }

        setState({
            q: filters.q ?? '',
            marca: filters.marca ?? '',
            tipo: filters.tipo ?? '',
            precioMin: filters.precio_min ?? absoluteMin,
            precioMax: filters.precio_max ?? absoluteMax,
        });
    }, [filters, absoluteMin, absoluteMax]);

    function visit(next: FilterState) {
        skipNextSync.current = true;

        const precioMin =
            next.precioMin > absoluteMin ? next.precioMin : undefined;
        const precioMax =
            next.precioMax < absoluteMax ? next.precioMax : undefined;

        router.get(
            shopIndex.url(),
            {
                q: next.q.trim() || undefined,
                marca: next.marca || undefined,
                tipo: next.tipo || undefined,
                precio_min: precioMin,
                precio_max: precioMax,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    useEffect(() => {
        if (state.q === (filters.q ?? '')) {
            return;
        }

        const timer = window.setTimeout(() => {
            visit(stateRef.current);
        }, 350);

        return () => window.clearTimeout(timer);
    }, [state.q, filters.q]);

    function update(partial: Partial<FilterState>, applyNow = true) {
        setState((current) => {
            const next = { ...current, ...partial };
            stateRef.current = next;

            if (applyNow) {
                visit(next);
            }

            return next;
        });
    }

    function clear() {
        const reset: FilterState = {
            q: '',
            marca: '',
            tipo: '',
            precioMin: absoluteMin,
            precioMax: absoluteMax,
        };

        setState(reset);
        stateRef.current = reset;
        skipNextSync.current = true;
        router.get(
            shopIndex.url(),
            {},
            { preserveState: true, preserveScroll: true, replace: true },
        );
    }

    function setPrice(bound: 'min' | 'max', raw: number) {
        const value = roundPrice(raw);

        setState((current) => {
            const next =
                bound === 'min'
                    ? {
                          ...current,
                          precioMin: Math.min(value, current.precioMax),
                      }
                    : {
                          ...current,
                          precioMax: Math.max(value, current.precioMin),
                      };

            stateRef.current = next;

            return next;
        });
    }

    function commitPrice() {
        visit(stateRef.current);
    }

    const hasFilters = Boolean(
        filters.q ||
            filters.marca ||
            filters.tipo ||
            filters.precio_min ||
            filters.precio_max,
    );

    const minPercent = ((state.precioMin - absoluteMin) / span) * 100;
    const maxPercent = ((state.precioMax - absoluteMin) / span) * 100;

    return (
        <div className="flex flex-col gap-5 bg-white">
            <div className="grid gap-3 border border-black/8 bg-white p-3 lg:grid-cols-[0.9fr_0.9fr_1.3fr_1.2fr]">
                <label className="flex flex-col gap-1.5 text-[10px] font-semibold tracking-[0.16em] text-steel uppercase">
                    Marca
                    <select
                        value={state.marca}
                        onChange={(event) =>
                            update({ marca: event.target.value })
                        }
                        className="h-11 border-0 border-b border-black/15 bg-transparent px-0 text-sm font-semibold tracking-wide text-ink uppercase outline-none transition focus:border-brand"
                    >
                        <option value="">Todas</option>
                        {options.brands.map((brand) => (
                            <option key={brand} value={brand}>
                                {brand}
                            </option>
                        ))}
                    </select>
                </label>

                <label className="flex flex-col gap-1.5 text-[10px] font-semibold tracking-[0.16em] text-steel uppercase">
                    Categoría
                    <select
                        value={state.tipo}
                        onChange={(event) =>
                            update({ tipo: event.target.value })
                        }
                        className="h-11 border-0 border-b border-black/15 bg-transparent px-0 text-sm font-semibold tracking-wide text-ink uppercase outline-none transition focus:border-brand"
                    >
                        <option value="">Todas</option>
                        {options.types.map((type) => (
                            <option key={type} value={type}>
                                {type}
                            </option>
                        ))}
                    </select>
                </label>

                <label className="flex flex-col gap-1.5 text-[10px] font-semibold tracking-[0.16em] text-steel uppercase">
                    Buscar por nombre
                    <span className="relative">
                        <Search className="pointer-events-none absolute top-1/2 left-0 size-4 -translate-y-1/2 text-steel" />
                        <input
                            value={state.q}
                            onChange={(event) =>
                                update({ q: event.target.value }, false)
                            }
                            placeholder="BUSCAR POR NOMBRE"
                            className="h-11 w-full border-0 border-b border-black/15 bg-transparent pr-2 pl-6 text-sm font-semibold tracking-wide text-ink uppercase outline-none transition placeholder:text-steel/70 focus:border-brand"
                        />
                    </span>
                </label>

                <div className="flex flex-col gap-2 px-1">
                    <div className="flex items-end justify-between gap-3">
                        <p className="text-[10px] font-semibold tracking-[0.16em] text-steel uppercase">
                            Precio
                        </p>
                        <p className="text-sm font-semibold text-brand">
                            {formatPrice(state.precioMin)} –{' '}
                            {formatPrice(state.precioMax)}
                        </p>
                    </div>

                    <div className="relative h-8">
                        <div className="absolute top-1/2 right-0 left-0 h-1 -translate-y-1/2 rounded-full bg-black/10" />
                        <div
                            className="absolute top-1/2 h-1 -translate-y-1/2 rounded-full bg-brand"
                            style={{
                                left: `${minPercent}%`,
                                width: `${Math.max(maxPercent - minPercent, 0)}%`,
                            }}
                        />
                        <input
                            type="range"
                            min={absoluteMin}
                            max={absoluteMax}
                            step={50}
                            value={state.precioMin}
                            onChange={(event) =>
                                setPrice('min', Number(event.target.value))
                            }
                            onPointerUp={commitPrice}
                            onKeyUp={commitPrice}
                            className="price-range-thumb absolute inset-0 z-20 m-0 h-8 w-full appearance-none bg-transparent"
                            aria-label="Precio mínimo"
                        />
                        <input
                            type="range"
                            min={absoluteMin}
                            max={absoluteMax}
                            step={50}
                            value={state.precioMax}
                            onChange={(event) =>
                                setPrice('max', Number(event.target.value))
                            }
                            onPointerUp={commitPrice}
                            onKeyUp={commitPrice}
                            className="price-range-thumb absolute inset-0 z-30 m-0 h-8 w-full appearance-none bg-transparent"
                            aria-label="Precio máximo"
                        />
                    </div>
                </div>
            </div>

            {hasFilters ? (
                <div className="flex flex-wrap items-center gap-2">
                    {filters.marca ? (
                        <span className="bg-[#f4f4f4] px-2.5 py-1 text-[11px] font-semibold tracking-wide uppercase">
                            {filters.marca}
                        </span>
                    ) : null}
                    {filters.tipo ? (
                        <span className="bg-[#f4f4f4] px-2.5 py-1 text-[11px] font-semibold tracking-wide uppercase">
                            {filters.tipo}
                        </span>
                    ) : null}
                    {filters.q ? (
                        <span className="bg-[#f4f4f4] px-2.5 py-1 text-[11px] font-semibold tracking-wide uppercase">
                            “{filters.q}”
                        </span>
                    ) : null}
                    <button
                        type="button"
                        onClick={clear}
                        className="inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-[0.14em] text-steel uppercase transition hover:text-brand"
                    >
                        <X className="size-3.5" />
                        Limpiar
                    </button>
                </div>
            ) : null}
        </div>
    );
}
