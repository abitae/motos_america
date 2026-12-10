import { Link } from '@inertiajs/react';
import { ArrowRight, CreditCard, MapPin, Wrench } from 'lucide-react';
import SeoHead from '@/components/seo-head';
import ContactCta from '@/components/storefront/contact-cta';
import HeroCarousel from '@/components/storefront/hero-carousel';
import ProductCard from '@/components/storefront/product-card';
import StorefrontLayout from '@/layouts/storefront-layout';
import { index as shopIndex } from '@/routes/shop';
import type {
    HomeBanner,
    PageSeo,
    Product,
    StoreInfo,
} from '@/types/storefront';

type HomeProps = {
    featured: Product[];
    catalogError: string | null;
    store: StoreInfo;
    banner: HomeBanner;
    seo: PageSeo;
};

export default function Home({
    featured,
    catalogError,
    store,
    banner,
    seo,
}: HomeProps) {
    return (
        <StorefrontLayout store={store}>
            <SeoHead {...seo} />

            <HeroCarousel slides={banner.slides} store={store} />

            <section className="border-b border-black/5 bg-white">
                <div className="mx-auto grid max-w-7xl gap-0 px-4 sm:px-6 md:grid-cols-3 lg:px-8">
                    {[
                        {
                            icon: CreditCard,
                            title: 'Crédito fácil',
                            text: 'Financiamiento claro para llevarte tu moto.',
                        },
                        {
                            icon: Wrench,
                            title: 'Servicio técnico',
                            text: 'Repuestos y mantenimiento con respaldo.',
                        },
                        {
                            icon: MapPin,
                            title: 'Huancayo',
                            text: store.address,
                        },
                    ].map((item, index) => (
                        <div
                            key={item.title}
                            className={[
                                'reveal-up flex gap-4 border-b border-black/5 px-2 py-8 md:border-r md:border-b-0 md:px-6 md:py-10 last:md:border-r-0',
                                index === 0
                                    ? 'reveal-delay-1'
                                    : index === 1
                                      ? 'reveal-delay-2'
                                      : 'reveal-delay-3',
                            ].join(' ')}
                        >
                            <item.icon className="mt-1 size-5 shrink-0 text-brand" />
                            <div>
                                <h2 className="text-sm font-semibold tracking-[0.14em] uppercase">
                                    {item.title}
                                </h2>
                                <p className="mt-2 text-sm text-steel">
                                    {item.text}
                                </p>
                            </div>
                        </div>
                    ))}
                </div>
            </section>

            <section className="bg-[#f7f7f7] py-16 sm:py-20">
                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="reveal-up mb-10 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p className="text-[11px] font-semibold tracking-[0.22em] text-brand uppercase">
                                Modelos
                            </p>
                            <h2 className="mt-2 font-display text-4xl tracking-wide uppercase sm:text-5xl">
                                Destacadas
                            </h2>
                        </div>
                        <Link
                            href={shopIndex.url()}
                            prefetch
                            className="inline-flex items-center gap-2 text-[12px] font-semibold tracking-[0.16em] uppercase transition hover:text-brand"
                        >
                            Ver todos los modelos
                            <ArrowRight className="size-4" />
                        </Link>
                    </div>

                    {catalogError ? (
                        <div className="mb-6 border border-brand/20 bg-white px-4 py-5 text-sm text-steel">
                            {catalogError} Contáctanos por WhatsApp y te
                            ayudamos con el stock disponible.
                        </div>
                    ) : null}

                    {featured.length > 0 ? (
                        <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            {featured.map((product, index) => (
                                <div
                                    key={product.id}
                                    className={[
                                        'reveal-up',
                                        index % 3 === 0
                                            ? 'reveal-delay-1'
                                            : index % 3 === 1
                                              ? 'reveal-delay-2'
                                              : 'reveal-delay-3',
                                    ].join(' ')}
                                >
                                    <ProductCard
                                        product={product}
                                        logo={store.logo_secondary}
                                    />
                                </div>
                            ))}
                        </div>
                    ) : !catalogError ? (
                        <p className="text-sm text-steel">
                            Pronto verás aquí las motos del inventario.
                        </p>
                    ) : null}
                </div>
            </section>

            <div className="reveal-up">
                <ContactCta store={store} />
            </div>
        </StorefrontLayout>
    );
}
