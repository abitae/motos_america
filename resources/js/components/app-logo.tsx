import { usePage } from '@inertiajs/react';
import type { StoreInfo } from '@/types/storefront';

type PageProps = {
    name: string;
    store?: StoreInfo;
};

export default function AppLogo() {
    const { name, store } = usePage<PageProps>().props;
    const brandName = store?.name ?? name;
    const logo = store?.logo_primary ?? '/images/logo.jpg';

    return (
        <>
            <div className="flex aspect-square size-8 items-center justify-center overflow-hidden rounded-md bg-white">
                <img
                    src={logo}
                    alt={brandName}
                    className="size-8 object-contain"
                />
            </div>
            <div className="ml-1 grid flex-1 text-left text-sm">
                <span className="mb-0.5 truncate leading-tight font-semibold">
                    {brandName}
                </span>
            </div>
        </>
    );
}
