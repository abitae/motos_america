import { Link } from '@inertiajs/react';
import { ArrowLeft, MessageCircle } from 'lucide-react';
import SeoHead from '@/components/seo-head';
import ContactCta from '@/components/storefront/contact-cta';
import ProductPrice from '@/components/storefront/product-price';
import StorefrontLayout from '@/layouts/storefront-layout';
import { index as shopIndex } from '@/routes/shop';
import type { PageSeo, Product, StoreInfo } from '@/types/storefront';
import { whatsappUrl } from '@/lib/storefront';

type ShopShowProps = {
    product: Product;
    catalogError: string | null;
    store: StoreInfo;
    seo: PageSeo;
};

export default function ShopShow({
    product,
    catalogError,
    store,
    seo,
}: ShopShowProps) {
    const message = `Hola ${store.name}, me interesa la moto "${product.name}"${product.code ? ` (código ${product.code})` : ''}. ¿Sigue disponible?`;
    const characteristics = product.characteristics ?? [];
    const colors = product.colors ?? [];
    const imageAlt = [product.name, product.brand].filter(Boolean).join(' - ');

    return (
        <StorefrontLayout store={store}>
            <SeoHead {...seo} />

            <section className="bg-[#f7f7f7]">
                <div className="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                    <Link
                        href={shopIndex.url()}
                        className="mb-8 inline-flex items-center gap-2 text-[12px] font-semibold tracking-[0.14em] uppercase transition hover:text-brand"
                    >
                        <ArrowLeft className="size-4" />
                        Volver a modelos
                    </Link>

                    {catalogError ? (
                        <div className="mb-6 border border-brand/20 bg-white px-4 py-4 text-sm text-steel">
                            {catalogError}
                        </div>
                    ) : null}

                    <div className="grid gap-8 bg-white lg:grid-cols-[1.2fr_0.8fr]">
                        <div className="bg-[#f4f4f4]">
                            {product.image ? (
                                <img
                                    src={product.image}
                                    alt={imageAlt}
                                    width={960}
                                    height={768}
                                    className="aspect-[5/4] w-full object-contain p-8"
                                />
                            ) : (
                                <div className="flex aspect-[5/4] items-center justify-center">
                                    <img
                                        src={store.logo_secondary}
                                        alt=""
                                        className="h-28 w-28 object-contain opacity-70"
                                    />
                                </div>
                            )}
                        </div>

                        <div className="flex flex-col gap-5 px-6 py-8 sm:px-8">
                            <div>
                                <p className="mb-3 text-[11px] font-semibold tracking-[0.18em] text-steel uppercase">
                                    {[product.type, product.brand, product.code]
                                        .filter(Boolean)
                                        .join(' · ')}
                                </p>
                                <h1 className="font-display text-4xl tracking-wide uppercase sm:text-5xl">
                                    {product.name}
                                </h1>
                                <ProductPrice
                                    product={product}
                                    className="mt-4"
                                    previousClassName="text-xl"
                                />
                            </div>

                            {product.description ? (
                                <p className="text-base leading-relaxed text-steel">
                                    {product.description}
                                </p>
                            ) : (
                                <p className="text-base leading-relaxed text-steel">
                                    Consulta disponibilidad, financiamiento y
                                    envío a tu ciudad con el equipo de América
                                    Motos.
                                </p>
                            )}

                            {colors.length > 0 ? (
                                <div>
                                    <h2 className="mb-3 text-[11px] font-semibold tracking-[0.16em] text-steel uppercase">
                                        Colores disponibles
                                    </h2>
                                    <div className="flex flex-wrap gap-3">
                                        {colors.map((color) => (
                                            <div
                                                key={`${color.name}-${color.hex ?? 'none'}`}
                                                className="inline-flex items-center gap-2 border border-black/10 px-3 py-2 text-sm"
                                            >
                                                <span
                                                    className="size-4 rounded-full border border-black/15"
                                                    style={{
                                                        backgroundColor:
                                                            color.hex ??
                                                            '#d4d4d4',
                                                    }}
                                                    aria-hidden
                                                />
                                                {color.name}
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ) : null}

                            {characteristics.length > 0 ? (
                                <div>
                                    <h2 className="mb-3 text-[11px] font-semibold tracking-[0.16em] text-steel uppercase">
                                        Características
                                    </h2>
                                    <ul className="space-y-2 text-sm text-steel">
                                        {characteristics.map((item) => (
                                            <li
                                                key={item}
                                                className="flex gap-2"
                                            >
                                                <span className="mt-2 size-1.5 shrink-0 rounded-full bg-brand" />
                                                <span>{item}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            ) : null}

                            {product.stock !== null ? (
                                <p className="text-sm text-steel">
                                    Stock reportado:{' '}
                                    <span className="font-semibold text-ink">
                                        {product.stock}
                                    </span>
                                </p>
                            ) : null}

                            <div className="mt-2 flex flex-col gap-3 sm:flex-row">
                                <a
                                    href={whatsappUrl(store, message)}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="inline-flex items-center justify-center gap-2 bg-brand px-6 py-3.5 text-[12px] font-semibold tracking-[0.14em] text-white uppercase transition hover:bg-brand-dark"
                                >
                                    <MessageCircle className="size-4" />
                                    Cotizar por WhatsApp
                                </a>
                                <a
                                    href={store.facebook}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="inline-flex items-center justify-center gap-2 border border-black/15 px-6 py-3.5 text-[12px] font-semibold tracking-[0.14em] uppercase transition hover:border-brand hover:text-brand"
                                >
                                    Ver en Facebook
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <ContactCta
                store={store}
                title="¿Quieres esta moto?"
                subtitle="Te confirmamos stock, financiamiento y envío en minutos."
            />
        </StorefrontLayout>
    );
}
