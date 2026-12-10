import SeoHead from '@/components/seo-head';
import ContactCta from '@/components/storefront/contact-cta';
import ProductCard from '@/components/storefront/product-card';
import ShopFiltersPanel from '@/components/storefront/shop-filters';
import ShopPaginationNav from '@/components/storefront/shop-pagination';
import StorefrontLayout from '@/layouts/storefront-layout';
import type {
    FilterOptions,
    PageSeo,
    Product,
    ShopFilters,
    ShopPagination,
    StoreInfo,
} from '@/types/storefront';

type ShopIndexProps = {
    products: Product[];
    filters: ShopFilters;
    filterOptions: FilterOptions;
    total: number;
    catalogTotal: number;
    pagination: ShopPagination;
    catalogError: string | null;
    store: StoreInfo;
    seo: PageSeo;
};

export default function ShopIndex({
    products,
    filters,
    filterOptions,
    total,
    catalogTotal,
    pagination,
    catalogError,
    store,
    seo,
}: ShopIndexProps) {
    return (
        <StorefrontLayout store={store}>
            <SeoHead {...seo} />

            <section className="border-b border-black/5 bg-white">
                <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                    <p className="text-[11px] font-semibold tracking-[0.22em] text-brand uppercase">
                        Catálogo
                    </p>
                    <h1 className="mt-2 font-display text-5xl tracking-wide uppercase">
                        Modelos
                    </h1>
                    <p className="mt-3 max-w-2xl text-sm text-steel sm:text-base">
                        Explora el inventario, filtra por marca, categoría y
                        precio, y cotiza directo por WhatsApp.
                    </p>
                </div>
            </section>

            <section className="bg-[#f7f7f7] py-10 sm:py-12">
                <div className="mx-auto flex max-w-7xl flex-col gap-6 px-4 sm:px-6 lg:px-8">
                    <ShopFiltersPanel
                        filters={filters}
                        options={filterOptions}
                    />

                    <div className="flex flex-wrap items-center justify-between gap-3">
                        <p className="text-sm text-steel">
                            <span className="font-semibold text-ink">
                                {total}
                            </span>{' '}
                            {total === 1 ? 'modelo' : 'modelos'}
                            {catalogTotal > 0 ? (
                                <span>
                                    {' '}
                                    · {catalogTotal} en catálogo
                                </span>
                            ) : null}
                        </p>
                        {pagination.last_page > 1 ? (
                            <p className="text-sm text-steel">
                                Página {pagination.current_page} de{' '}
                                {pagination.last_page}
                            </p>
                        ) : null}
                    </div>

                    {catalogError ? (
                        <div className="border border-brand/20 bg-white px-4 py-5 text-sm text-steel">
                            {catalogError}
                        </div>
                    ) : null}

                    {products.length > 0 ? (
                        <div className="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            {products.map((product) => (
                                <ProductCard
                                    key={product.id}
                                    product={product}
                                    logo={store.logo_secondary}
                                />
                            ))}
                        </div>
                    ) : (
                        <div className="bg-white px-6 py-20 text-center">
                            <p className="font-display text-3xl tracking-wide uppercase">
                                Sin resultados
                            </p>
                            <p className="mt-2 text-sm text-steel">
                                Prueba otros filtros o contáctanos para revisar
                                stock actualizado.
                            </p>
                        </div>
                    )}

                    <ShopPaginationNav
                        pagination={pagination}
                        filters={filters}
                    />
                </div>
            </section>

            <ContactCta store={store} />
        </StorefrontLayout>
    );
}
