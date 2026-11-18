import { Facebook, MapPin, MessageCircle } from 'lucide-react';
import type { StoreInfo } from '@/types/storefront';
import { whatsappUrl } from '@/lib/storefront';

type ContactCtaProps = {
    store: StoreInfo;
    title?: string;
    subtitle?: string;
};

export default function ContactCta({
    store,
    title = '¿Lista para tu próxima moto?',
    subtitle = 'Escríbenos por WhatsApp o visítanos en Huancayo. Financiamiento y envíos a todo el Perú.',
}: ContactCtaProps) {
    return (
        <section className="bg-[#111] text-white">
            <div className="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-16 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                <div className="max-w-xl">
                    <p className="mb-3 text-[11px] font-semibold tracking-[0.22em] text-brand uppercase">
                        Contacto
                    </p>
                    <h2 className="font-display text-4xl tracking-wide uppercase sm:text-5xl">
                        {title}
                    </h2>
                    <p className="mt-4 text-base text-white/65">{subtitle}</p>
                    <p className="mt-4 inline-flex items-center gap-2 text-sm text-white/55">
                        <MapPin className="size-4 text-brand" />
                        {store.address}
                    </p>
                </div>

                <div className="flex flex-col gap-3 sm:flex-row">
                    <a
                        href={whatsappUrl(store)}
                        target="_blank"
                        rel="noreferrer"
                        className="inline-flex items-center justify-center gap-2 bg-brand px-6 py-3.5 text-[12px] font-semibold tracking-[0.14em] text-white uppercase transition hover:bg-brand-dark"
                    >
                        <MessageCircle className="size-4" />
                        WhatsApp
                    </a>
                    <a
                        href={store.facebook}
                        target="_blank"
                        rel="noreferrer"
                        className="inline-flex items-center justify-center gap-2 border border-white/20 px-6 py-3.5 text-[12px] font-semibold tracking-[0.14em] uppercase transition hover:border-brand hover:text-brand"
                    >
                        <Facebook className="size-4" />
                        Facebook
                    </a>
                </div>
            </div>
        </section>
    );
}
