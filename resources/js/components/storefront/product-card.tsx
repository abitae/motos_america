import { Link } from '@inertiajs/react';
import ProductPrice from '@/components/storefront/product-price';
import { show } from '@/routes/shop';
import type { Product } from '@/types/storefront';

type ProductCardProps = {
    product: Product;
    logo?: string;
};

export default function ProductCard({
    product,
    logo = '/images/logo.jpg',
}: ProductCardProps) {
    const href = show.url(product.slug || product.id);
    const imageAlt = [product.name, product.brand].filter(Boolean).join(' - ');

    return (
        <Link
            href={href}
            prefetch
            className="group flex flex-col bg-white transition duration-300 hover:-translate-y-0.5"
        >
            <div className="relative aspect-[5/4] overflow-hidden bg-[#f4f4f4]">
                {product.is_offer ? (
                    <span className="absolute top-3 left-3 z-10 bg-brand px-2.5 py-1 text-[10px] font-semibold tracking-[0.16em] text-white uppercase">
                        Oferta
                    </span>
                ) : null}
                {product.image ? (
                    <img
                        src={product.image}
                        alt={imageAlt}
                        width={640}
                        height={512}
                        className="size-full object-contain p-6 transition duration-500 group-hover:scale-[1.03]"
                        loading="lazy"
                    />
                ) : (
                    <div className="flex size-full items-center justify-center bg-[#f4f4f4]">
                        <img
                            src={logo}
                            alt=""
                            width={80}
                            height={80}
                            className="h-20 w-20 object-contain opacity-70"
                        />
                    </div>
                )}
            </div>

            <div className="flex flex-1 flex-col gap-2 border border-t-0 border-black/5 px-4 pt-4 pb-5">
                {product.type || product.brand ? (
                    <p className="text-[11px] font-semibold tracking-[0.16em] text-steel uppercase">
                        {[product.type, product.brand].filter(Boolean).join(' · ')}
                    </p>
                ) : null}
                <h3 className="font-display text-[1.35rem] leading-tight tracking-wide uppercase">
                    {product.name}
                </h3>
                <div className="mt-auto flex items-end justify-between gap-3 pt-3">
                    <ProductPrice product={product} />
                    <span className="text-[11px] font-semibold tracking-[0.16em] text-ink uppercase transition group-hover:text-brand">
                        Ver más
                    </span>
                </div>
            </div>
        </Link>
    );
}
