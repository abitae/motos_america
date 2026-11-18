import { formatPrice } from '@/lib/storefront';
import type { Product } from '@/types/storefront';
import { cn } from '@/lib/utils';

type ProductPriceProps = {
    product: Pick<Product, 'price' | 'previous_price' | 'is_offer'>;
    className?: string;
    previousClassName?: string;
};

export default function ProductPrice({
    product,
    className,
    previousClassName,
}: ProductPriceProps) {
    const showPrevious =
        Boolean(product.is_offer) && product.previous_price != null;

    return (
        <div className={cn('flex flex-wrap items-baseline gap-2', className)}>
            {showPrevious ? (
                <span
                    className={cn(
                        'text-base font-medium text-steel line-through',
                        previousClassName,
                    )}
                >
                    {formatPrice(product.previous_price ?? null)}
                </span>
            ) : null}
            <span className="text-lg font-semibold text-brand">
                {formatPrice(product.price)}
            </span>
            {product.is_offer ? (
                <span className="text-[11px] font-semibold tracking-[0.14em] text-brand uppercase">
                    Oferta
                </span>
            ) : null}
        </div>
    );
}
