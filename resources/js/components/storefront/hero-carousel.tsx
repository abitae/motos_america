import { Link } from '@inertiajs/react';
import { ArrowRight, ChevronLeft, ChevronRight } from 'lucide-react';
import { useEffect, useState } from 'react';
import { index as shopIndex } from '@/routes/shop';
import type { HomeBannerSlide, StoreInfo } from '@/types/storefront';
import { whatsappUrl } from '@/lib/storefront';
import { cn } from '@/lib/utils';

type HeroCarouselProps = {
    slides: HomeBannerSlide[];
    store: StoreInfo;
    autoPlayMs?: number;
    className?: string;
    compact?: boolean;
};

export default function HeroCarousel({
    slides,
    store,
    autoPlayMs = 6500,
    className,
    compact = false,
}: HeroCarouselProps) {
    const safeSlides = slides.length > 0 ? slides : [];
    const [index, setIndex] = useState(0);

    useEffect(() => {
        setIndex(0);
    }, [safeSlides.length]);

    useEffect(() => {
        if (safeSlides.length <= 1 || autoPlayMs <= 0) {
            return;
        }

        const timer = window.setInterval(() => {
            setIndex((current) => (current + 1) % safeSlides.length);
        }, autoPlayMs);

        return () => window.clearInterval(timer);
    }, [safeSlides.length, autoPlayMs]);

    if (safeSlides.length === 0) {
        return null;
    }

    const slide = safeSlides[Math.min(index, safeSlides.length - 1)];

    const goTo = (next: number) => {
        const total = safeSlides.length;
        setIndex(((next % total) + total) % total);
    };

    return (
        <section
            className={cn(
                'relative isolate overflow-hidden bg-black text-white',
                compact ? 'min-h-[320px]' : 'min-h-[72vh] sm:min-h-[82vh]',
                className,
            )}
        >
            {safeSlides.map((item, slideIndex) => {
                const alt = [item.title, item.title_accent]
                    .filter(Boolean)
                    .join(' ')
                    .trim();

                return (
                    <div
                        key={item.id}
                        className={cn(
                            'absolute inset-0 transition-opacity duration-700',
                            slideIndex === index
                                ? 'banner-zoom opacity-100'
                                : 'opacity-0',
                        )}
                        aria-hidden={slideIndex !== index}
                    >
                        <img
                            src={item.image}
                            alt={alt || store.name}
                            width={1920}
                            height={1080}
                            className="size-full object-cover object-center"
                            loading={slideIndex === 0 ? 'eager' : 'lazy'}
                            fetchPriority={slideIndex === 0 ? 'high' : 'auto'}
                        />
                    </div>
                );
            })}

            <div className="absolute inset-0 bg-gradient-to-r from-black/75 via-black/35 to-black/20" />
            <div className="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-black/70 to-transparent" />

            <div
                className={cn(
                    'relative mx-auto flex max-w-7xl flex-col justify-end px-4 sm:px-6 lg:px-8',
                    compact
                        ? 'min-h-[320px] py-10'
                        : 'min-h-[72vh] py-16 sm:min-h-[82vh] lg:py-20',
                )}
            >
                <div className="max-w-2xl" key={slide.id}>
                    <p className="reveal-up mb-4 text-[11px] font-semibold tracking-[0.28em] text-white/80 uppercase">
                        {slide.eyebrow}
                    </p>
                    <h1
                        className={cn(
                            'reveal-up reveal-delay-1 font-display leading-[0.92] tracking-wide uppercase',
                            compact
                                ? 'text-3xl sm:text-4xl'
                                : 'text-5xl sm:text-7xl',
                        )}
                    >
                        {slide.title}
                        <span className="block text-brand">
                            {slide.title_accent}
                        </span>
                    </h1>
                    <p className="reveal-up reveal-delay-2 mt-5 max-w-lg text-base text-white/75 sm:text-lg">
                        {slide.subtitle}
                    </p>
                    <div className="reveal-up reveal-delay-3 mt-8 flex flex-wrap gap-3">
                        <Link
                            href={shopIndex.url()}
                            prefetch
                            className="inline-flex items-center gap-2 bg-brand px-6 py-3.5 text-[12px] font-semibold tracking-[0.14em] text-white uppercase transition hover:bg-brand-dark"
                        >
                            {slide.cta_primary}
                            <ArrowRight className="size-4" />
                        </Link>
                        <a
                            href={whatsappUrl(store)}
                            target="_blank"
                            rel="noreferrer"
                            className="inline-flex items-center gap-2 border border-white/35 px-6 py-3.5 text-[12px] font-semibold tracking-[0.14em] uppercase transition hover:border-white hover:bg-white/5"
                        >
                            {slide.cta_secondary}
                        </a>
                    </div>
                </div>
            </div>

            {safeSlides.length > 1 ? (
                <>
                    <button
                        type="button"
                        onClick={() => goTo(index - 1)}
                        className="absolute top-1/2 left-3 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center border border-white/30 bg-black/30 text-white transition hover:bg-black/50"
                        aria-label="Slide anterior"
                    >
                        <ChevronLeft className="size-5" />
                    </button>
                    <button
                        type="button"
                        onClick={() => goTo(index + 1)}
                        className="absolute top-1/2 right-3 z-10 inline-flex size-10 -translate-y-1/2 items-center justify-center border border-white/30 bg-black/30 text-white transition hover:bg-black/50"
                        aria-label="Slide siguiente"
                    >
                        <ChevronRight className="size-5" />
                    </button>
                    <div className="absolute bottom-5 left-1/2 z-10 flex -translate-x-1/2 gap-2">
                        {safeSlides.map((item, dotIndex) => (
                            <button
                                key={item.id}
                                type="button"
                                onClick={() => goTo(dotIndex)}
                                className={cn(
                                    'h-2.5 rounded-full transition',
                                    dotIndex === index
                                        ? 'w-8 bg-brand'
                                        : 'w-2.5 bg-white/50 hover:bg-white',
                                )}
                                aria-label={`Ir al slide ${dotIndex + 1}`}
                            />
                        ))}
                    </div>
                </>
            ) : null}
        </section>
    );
}
