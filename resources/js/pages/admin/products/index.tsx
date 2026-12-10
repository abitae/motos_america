import { Form, Head, Link, router } from '@inertiajs/react';
import { ChevronLeft, ChevronRight, Package, Pencil } from 'lucide-react';
import { useState } from 'react';
import ProductPublicationController from '@/actions/App/Http/Controllers/Admin/ProductPublicationController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { formatPrice } from '@/lib/storefront';
import { cn } from '@/lib/utils';
import {
    edit as adminProductsEdit,
    index as adminProductsIndex,
} from '@/routes/admin/products';
import type { Product, ShopPagination } from '@/types/storefront';

type AdminProduct = Product & {
    is_published: boolean;
};

type AdminFilters = {
    q: string | null;
    status: string;
};

type AdminCounts = {
    total: number;
    published: number;
    draft: number;
};

type Props = {
    products: AdminProduct[];
    filters: AdminFilters;
    counts: AdminCounts;
    pagination: ShopPagination;
    catalogError: string | null;
};

const statusOptions = [
    { value: 'all', label: 'Todos' },
    { value: 'published', label: 'Publicados' },
    { value: 'draft', label: 'Borradores' },
] as const;

function pageWindow(current: number, last: number): number[] {
    const start = Math.max(1, current - 2);
    const end = Math.min(last, current + 2);

    return Array.from({ length: end - start + 1 }, (_, index) => start + index);
}

export default function AdminProductsIndex({
    products,
    filters,
    counts,
    pagination,
    catalogError,
}: Props) {
    const [search, setSearch] = useState(filters.q ?? '');

    const applyFilters = (next: Partial<AdminFilters & { page?: number }>) => {
        router.get(
            adminProductsIndex.url({
                query: {
                    q: next.q === undefined ? filters.q : next.q || undefined,
                    status:
                        next.status === undefined
                            ? filters.status
                            : next.status,
                    page:
                        next.page && next.page > 1 ? next.page : undefined,
                },
            }),
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    };

    const pages = pageWindow(pagination.current_page, pagination.last_page);

    return (
        <>
            <Head title="Productos">
                <meta name="robots" content="noindex, nofollow" />
            </Head>

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
                <div className="flex flex-col gap-2">
                    <h1 className="text-2xl font-semibold tracking-tight">
                        Productos
                    </h1>
                    <p className="text-sm text-muted-foreground">
                        Publica modelos, precios de oferta, colores y
                        características para la tienda.
                    </p>
                </div>

                <div className="flex flex-wrap gap-4 text-sm">
                    <div>
                        <span className="text-muted-foreground">Total API: </span>
                        <span className="font-medium">{counts.total}</span>
                    </div>
                    <div>
                        <span className="text-muted-foreground">
                            Publicados:{' '}
                        </span>
                        <span className="font-medium">{counts.published}</span>
                    </div>
                    <div>
                        <span className="text-muted-foreground">
                            Borradores:{' '}
                        </span>
                        <span className="font-medium">{counts.draft}</span>
                    </div>
                </div>

                {catalogError ? (
                    <div className="rounded-md border border-destructive/40 bg-destructive/10 px-4 py-3 text-sm text-destructive">
                        {catalogError}
                    </div>
                ) : null}

                <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <form
                        className="flex flex-1 gap-2"
                        onSubmit={(event) => {
                            event.preventDefault();
                            applyFilters({ q: search.trim() || null, page: 1 });
                        }}
                    >
                        <Input
                            value={search}
                            onChange={(event) => setSearch(event.target.value)}
                            placeholder="Buscar por nombre, SKU o marca…"
                            className="max-w-md"
                        />
                        <Button type="submit" variant="secondary">
                            Buscar
                        </Button>
                    </form>

                    <div className="flex flex-wrap gap-2">
                        {statusOptions.map((option) => (
                            <Button
                                key={option.value}
                                type="button"
                                size="sm"
                                variant={
                                    filters.status === option.value
                                        ? 'default'
                                        : 'outline'
                                }
                                onClick={() =>
                                    applyFilters({
                                        status: option.value,
                                        page: 1,
                                    })
                                }
                            >
                                {option.label}
                            </Button>
                        ))}
                    </div>
                </div>

                <div className="overflow-hidden rounded-xl border">
                    <div className="overflow-x-auto">
                        <table className="w-full min-w-[860px] text-left text-sm">
                            <thead className="border-b bg-muted/40">
                                <tr>
                                    <th className="px-4 py-3 font-medium">
                                        Producto
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Precio
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Estado
                                    </th>
                                    <th className="px-4 py-3 font-medium">
                                        Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {products.length === 0 ? (
                                    <tr>
                                        <td
                                            colSpan={4}
                                            className="px-4 py-10 text-center text-muted-foreground"
                                        >
                                            No hay productos para mostrar.
                                        </td>
                                    </tr>
                                ) : (
                                    products.map((product) => (
                                        <tr
                                            key={String(product.id)}
                                            className="border-b last:border-0"
                                        >
                                            <td className="px-4 py-3">
                                                <div className="flex items-center gap-3">
                                                    <div className="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-md border bg-muted/30">
                                                        {product.image ? (
                                                            <img
                                                                src={
                                                                    product.image
                                                                }
                                                                alt=""
                                                                className="size-full object-cover"
                                                            />
                                                        ) : (
                                                            <Package className="size-5 text-muted-foreground" />
                                                        )}
                                                    </div>
                                                    <div className="min-w-0">
                                                        <div className="truncate font-medium">
                                                            {product.name}
                                                        </div>
                                                        <div className="text-xs text-muted-foreground">
                                                            {[
                                                                product.code,
                                                                product.brand,
                                                                product.type,
                                                            ]
                                                                .filter(Boolean)
                                                                .join(' · ') ||
                                                                `ID ${product.id}`}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex flex-col gap-1">
                                                    {product.is_offer &&
                                                    product.previous_price !=
                                                        null ? (
                                                        <span className="text-xs text-muted-foreground line-through">
                                                            {formatPrice(
                                                                product.previous_price,
                                                            )}
                                                        </span>
                                                    ) : null}
                                                    <span className="font-medium">
                                                        {formatPrice(
                                                            product.price,
                                                        )}
                                                    </span>
                                                    {product.is_offer ? (
                                                        <Badge
                                                            variant="secondary"
                                                            className="w-fit"
                                                        >
                                                            Oferta
                                                        </Badge>
                                                    ) : null}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                <Badge
                                                    variant={
                                                        product.is_published
                                                            ? 'default'
                                                            : 'secondary'
                                                    }
                                                >
                                                    {product.is_published
                                                        ? 'Publicado'
                                                        : 'Borrador'}
                                                </Badge>
                                            </td>
                                            <td className="px-4 py-3">
                                                <div className="flex flex-wrap items-center gap-2">
                                                    <Button
                                                        asChild
                                                        size="sm"
                                                        variant="outline"
                                                    >
                                                        <Link
                                                            href={adminProductsEdit.url(
                                                                product.id,
                                                            )}
                                                        >
                                                            <Pencil className="size-3.5" />
                                                            Editar
                                                        </Link>
                                                    </Button>
                                                    <Form
                                                        {...ProductPublicationController.update.form(
                                                            product.id,
                                                        )}
                                                        options={{
                                                            preserveScroll: true,
                                                        }}
                                                    >
                                                        {({ processing }) => (
                                                            <>
                                                                <input
                                                                    type="hidden"
                                                                    name="is_published"
                                                                    value={
                                                                        product.is_published
                                                                            ? '0'
                                                                            : '1'
                                                                    }
                                                                />
                                                                <Button
                                                                    type="submit"
                                                                    size="sm"
                                                                    variant={
                                                                        product.is_published
                                                                            ? 'outline'
                                                                            : 'default'
                                                                    }
                                                                    disabled={
                                                                        processing
                                                                    }
                                                                >
                                                                    {product.is_published
                                                                        ? 'Despublicar'
                                                                        : 'Publicar'}
                                                                </Button>
                                                            </>
                                                        )}
                                                    </Form>
                                                </div>
                                            </td>
                                        </tr>
                                    ))
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>

                {pagination.last_page > 1 ? (
                    <nav
                        className="flex flex-col items-center justify-between gap-4 sm:flex-row"
                        aria-label="Paginación de productos"
                    >
                        <p className="text-sm text-muted-foreground">
                            Mostrando {pagination.from ?? 0}-{pagination.to ?? 0}{' '}
                            de {pagination.total}
                        </p>
                        <div className="flex items-center gap-2">
                            <Button
                                type="button"
                                size="icon"
                                variant="outline"
                                disabled={pagination.current_page <= 1}
                                onClick={() =>
                                    applyFilters({
                                        page: pagination.current_page - 1,
                                    })
                                }
                                aria-label="Página anterior"
                            >
                                <ChevronLeft className="size-4" />
                            </Button>
                            {pages.map((page) => (
                                <Button
                                    key={page}
                                    type="button"
                                    size="icon"
                                    variant={
                                        page === pagination.current_page
                                            ? 'default'
                                            : 'outline'
                                    }
                                    className={cn(
                                        page === pagination.current_page &&
                                            'pointer-events-none',
                                    )}
                                    onClick={() => applyFilters({ page })}
                                >
                                    {page}
                                </Button>
                            ))}
                            <Button
                                type="button"
                                size="icon"
                                variant="outline"
                                disabled={
                                    pagination.current_page >=
                                    pagination.last_page
                                }
                                onClick={() =>
                                    applyFilters({
                                        page: pagination.current_page + 1,
                                    })
                                }
                                aria-label="Página siguiente"
                            >
                                <ChevronRight className="size-4" />
                            </Button>
                        </div>
                    </nav>
                ) : null}
            </div>
        </>
    );
}

AdminProductsIndex.layout = {
    breadcrumbs: [
        {
            title: 'Productos',
            href: adminProductsIndex(),
        },
    ],
};
