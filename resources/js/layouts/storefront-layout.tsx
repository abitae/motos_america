import { Link, usePage } from '@inertiajs/react';
import { Facebook, Menu, MessageCircle, Search, X } from 'lucide-react';
import { useState, type ReactNode } from 'react';
import { home } from '@/routes';
import { index as shopIndex } from '@/routes/shop';
import type { StoreInfo } from '@/types/storefront';
import { cn } from '@/lib/utils';
import { whatsappUrl } from '@/lib/storefront';

type StorefrontLayoutProps = {
    children: ReactNode;
    store?: StoreInfo;
};

const defaultStore: StoreInfo = {
    name: 'América Motos',
    phones: ['931027270', '924650600'],
    whatsapp: '51931027270',
    facebook: 'https://www.facebook.com/p/America-Motos-61577388906133/',
    email: 'americamoto777@gmail.com',
    address: 'Jr. Arequipa #1345, Huancayo',
    tagline: 'Tu mejor opción en motos y financiamiento.',
    logo_primary: '/images/logo.jpg',
    logo_secondary: '/images/logo.jpg',
};

export default function StorefrontLayout({
    children,
    store,
}: StorefrontLayoutProps) {
    const page = usePage();
    const resolvedStore =
        store ??
        ((page.props as { store?: StoreInfo }).store ?? defaultStore);
    const [open, setOpen] = useState(false);
    const path = page.url.split('?')[0];

    const links = [
        { href: home.url(), label: 'Inicio', active: path === '/' },
        {
            href: shopIndex.url(),
            label: 'Modelos',
            active: path.startsWith('/tienda'),
        },
    ];

    return (
        <div className="min-h-screen bg-white text-ink antialiased">
            <header className="sticky top-0 z-40 border-b border-black/5 bg-white/95 backdrop-blur">
                <div className="mx-auto flex h-[4.25rem] max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
                    <Link href={home.url()} className="flex items-center gap-3">
                        <img
                            src={resolvedStore.logo_primary}
                            alt={resolvedStore.name}
                            className="h-11 w-11 object-contain"
                        />
                        <div className="hidden leading-none sm:block">
                            <p className="text-[11px] font-semibold tracking-[0.22em] text-steel uppercase">
                                América
                            </p>
                            <p className="font-display text-xl tracking-[0.08em] text-brand uppercase">
                                Motos
                            </p>
                        </div>
                    </Link>

                    <nav className="hidden items-center gap-7 lg:flex">
                        {links.map((link) => (
                            <Link
                                key={link.href}
                                href={link.href}
                                prefetch
                                className={cn(
                                    'text-[13px] font-semibold tracking-[0.14em] uppercase transition-colors',
                                    link.active
                                        ? 'text-brand'
                                        : 'text-ink hover:text-brand',
                                )}
                            >
                                {link.label}
                            </Link>
                        ))}
                        <a
                            href={`tel:+51${resolvedStore.phones[0]}`}
                            className="text-[13px] font-semibold tracking-[0.14em] text-ink uppercase transition hover:text-brand"
                        >
                            Contacto
                        </a>
                    </nav>

                    <div className="hidden items-center gap-3 md:flex">
                        <Link
                            href={shopIndex.url()}
                            className="inline-flex items-center gap-2 border-b border-black/20 px-1 py-1 text-[12px] font-semibold tracking-[0.16em] text-steel uppercase transition hover:border-brand hover:text-brand"
                        >
                            <Search className="size-3.5" />
                            Buscar
                        </Link>
                        <a
                            href={whatsappUrl(resolvedStore)}
                            target="_blank"
                            rel="noreferrer"
                            className="inline-flex items-center gap-2 bg-brand px-4 py-2.5 text-[12px] font-semibold tracking-[0.14em] text-white uppercase transition hover:bg-brand-dark"
                        >
                            <MessageCircle className="size-3.5" />
                            WhatsApp
                        </a>
                    </div>

                    <button
                        type="button"
                        className="inline-flex size-10 items-center justify-center border border-black/10 lg:hidden"
                        onClick={() => setOpen((value) => !value)}
                        aria-label="Abrir menú"
                    >
                        {open ? (
                            <X className="size-5" />
                        ) : (
                            <Menu className="size-5" />
                        )}
                    </button>
                </div>

                {open ? (
                    <div className="border-t border-black/5 bg-white px-4 py-5 lg:hidden">
                        <div className="flex flex-col gap-1">
                            {links.map((link) => (
                                <Link
                                    key={link.href}
                                    href={link.href}
                                    onClick={() => setOpen(false)}
                                    className={cn(
                                        'py-3 text-sm font-semibold tracking-[0.14em] uppercase',
                                        link.active ? 'text-brand' : 'text-ink',
                                    )}
                                >
                                    {link.label}
                                </Link>
                            ))}
                            <a
                                href={whatsappUrl(resolvedStore)}
                                target="_blank"
                                rel="noreferrer"
                                className="mt-2 bg-brand px-4 py-3 text-center text-sm font-semibold tracking-[0.14em] text-white uppercase"
                            >
                                WhatsApp
                            </a>
                        </div>
                    </div>
                ) : null}
            </header>

            <main>{children}</main>

            <footer className="border-t border-black/5 bg-[#111] text-white">
                <div className="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-4 lg:px-8">
                    <div className="md:col-span-1">
                        <img
                            src={resolvedStore.logo_secondary}
                            alt={resolvedStore.name}
                            className="mb-4 h-14 w-14 object-contain"
                        />
                        <p className="font-display text-2xl tracking-wide uppercase">
                            {resolvedStore.name}
                        </p>
                        <p className="mt-2 text-sm text-white/60">
                            {resolvedStore.tagline}
                        </p>
                    </div>

                    <div className="flex flex-col gap-2 text-sm text-white/70">
                        <p className="mb-1 text-xs font-semibold tracking-[0.18em] text-white uppercase">
                            Mapa del sitio
                        </p>
                        <Link href={home.url()} className="hover:text-brand">
                            Inicio
                        </Link>
                        <Link
                            href={shopIndex.url()}
                            className="hover:text-brand"
                        >
                            Modelos
                        </Link>
                        <a
                            href={whatsappUrl(resolvedStore)}
                            target="_blank"
                            rel="noreferrer"
                            className="hover:text-brand"
                        >
                            Contacto
                        </a>
                    </div>

                    <div className="flex flex-col gap-2 text-sm text-white/70">
                        <p className="mb-1 text-xs font-semibold tracking-[0.18em] text-white uppercase">
                            Contactos
                        </p>
                        {resolvedStore.phones.map((phone) => (
                            <a
                                key={phone}
                                href={`tel:+51${phone}`}
                                className="hover:text-brand"
                            >
                                {phone}
                            </a>
                        ))}
                        <a
                            href={`mailto:${resolvedStore.email}`}
                            className="hover:text-brand"
                        >
                            {resolvedStore.email}
                        </a>
                        <p>{resolvedStore.address}</p>
                    </div>

                    <div className="flex flex-col gap-3 text-sm text-white/70">
                        <p className="mb-1 text-xs font-semibold tracking-[0.18em] text-white uppercase">
                            Redes
                        </p>
                        <a
                            href={resolvedStore.facebook}
                            target="_blank"
                            rel="noreferrer"
                            className="inline-flex items-center gap-2 hover:text-brand"
                        >
                            <Facebook className="size-4" />
                            Facebook
                        </a>
                    </div>
                </div>
                <div className="border-t border-white/10 px-4 py-4 text-center text-xs text-white/40">
                    © {new Date().getFullYear()} América Motos · Huancayo, Perú
                </div>
            </footer>
        </div>
    );
}
