import type { StoreInfo } from '@/types/storefront';

export function formatPrice(price: number | null): string {
    if (price === null || Number.isNaN(price)) {
        return 'Consultar';
    }

    return new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN',
        maximumFractionDigits: 0,
    }).format(price);
}

export function whatsappUrl(
    store: StoreInfo,
    message?: string,
): string {
    const text = encodeURIComponent(
        message ??
            `Hola ${store.name}, me interesa información sobre sus motos.`,
    );

    return `https://wa.me/${store.whatsapp}?text=${text}`;
}
