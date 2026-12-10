import { Head, useForm, usePage } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react';
import { useEffect, useMemo } from 'react';
import SiteBannerController from '@/actions/App/Http/Controllers/Admin/SiteBannerController';
import HeroCarousel from '@/components/storefront/hero-carousel';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit as adminBannerEdit } from '@/routes/admin/site/banner';
import type { HomeBanner, HomeBannerSlide, StoreInfo } from '@/types/storefront';

type EditableSlide = HomeBannerSlide & {
    image_file: File | null;
    remove_image: boolean;
    preview_url?: string | null;
};

type Props = {
    banner: HomeBanner;
};

function createSlide(partial?: Partial<HomeBannerSlide>): EditableSlide {
    return {
        id: partial?.id ?? crypto.randomUUID(),
        image: partial?.image ?? '/images/banner.jpg',
        image_path: partial?.image_path ?? null,
        eyebrow: partial?.eyebrow ?? 'Huancayo · Perú',
        title: partial?.title ?? 'Tu moto',
        title_accent: partial?.title_accent ?? 'tu pasión',
        subtitle:
            partial?.subtitle ??
            'Tu mejor opción en motos y financiamiento. Envíos a todo el Perú.',
        cta_primary: partial?.cta_primary ?? 'Ver modelos',
        cta_secondary: partial?.cta_secondary ?? 'Cotizar por WhatsApp',
        image_file: null,
        remove_image: false,
        preview_url: null,
    };
}

export default function AdminSiteBanner({ banner }: Props) {
    const page = usePage();
    const store = (page.props as { store?: StoreInfo }).store ?? {
        name: 'América Motos',
        phones: [],
        whatsapp: '51931027270',
        facebook: '#',
        email: '',
        address: '',
        tagline: '',
        logo_primary: '/images/logo.jpg',
        logo_secondary: '/images/logo.jpg',
    };

    const { data, setData, post, processing, errors, progress } = useForm({
        slides: (banner.slides.length > 0
            ? banner.slides
            : [createSlide()]
        ).map((slide) => createSlide(slide)),
    });

    useEffect(() => {
        const urls = data.slides
            .map((slide) => slide.preview_url)
            .filter((url): url is string => Boolean(url));

        return () => {
            urls.forEach((url) => URL.revokeObjectURL(url));
        };
    }, [data.slides]);

    const previewSlides = useMemo(
        () =>
            data.slides.map((slide) => ({
                ...slide,
                image:
                    slide.preview_url ??
                    (slide.remove_image
                        ? '/images/banner.jpg'
                        : slide.image),
            })),
        [data.slides],
    );

    const updateSlide = (
        index: number,
        patch: Partial<EditableSlide>,
    ) => {
        const next = [...data.slides];
        next[index] = { ...next[index], ...patch };
        setData('slides', next);
    };

    const submit = (event: { preventDefault: () => void }) => {
        event.preventDefault();
        post(SiteBannerController.update.url(), {
            forceFormData: true,
            transform: (form) => ({
                slides: form.slides.map((slide) => ({
                    id: slide.id,
                    eyebrow: slide.eyebrow,
                    title: slide.title,
                    title_accent: slide.title_accent,
                    subtitle: slide.subtitle,
                    cta_primary: slide.cta_primary,
                    cta_secondary: slide.cta_secondary,
                    image_path: slide.image_path,
                    remove_image: slide.remove_image,
                    image: slide.image_file,
                })),
            }),
        });
    };

    return (
        <>
            <Head title="Banner principal">
                <meta name="robots" content="noindex, nofollow" />
            </Head>

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
                <div className="space-y-2">
                    <h1 className="text-2xl font-semibold tracking-tight">
                        Banner / Carrusel
                    </h1>
                    <p className="text-sm text-muted-foreground">
                        Administra varias diapositivas y previsualiza el hero
                        antes de guardar.
                    </p>
                </div>

                <section className="overflow-hidden rounded-xl border">
                    <div className="border-b px-4 py-3 text-sm font-medium">
                        Previsualización en vivo
                    </div>
                    <HeroCarousel
                        slides={previewSlides}
                        store={store}
                        compact
                        autoPlayMs={5000}
                    />
                </section>

                <form onSubmit={submit} className="grid gap-6">
                    <div className="flex items-center justify-between gap-3">
                        <h2 className="text-lg font-medium">Diapositivas</h2>
                        <Button
                            type="button"
                            size="sm"
                            variant="outline"
                            disabled={data.slides.length >= 8}
                            onClick={() =>
                                setData('slides', [
                                    ...data.slides,
                                    createSlide(),
                                ])
                            }
                        >
                            <Plus className="size-3.5" />
                            Agregar slide
                        </Button>
                    </div>

                    {data.slides.map((slide, index) => (
                        <section
                            key={slide.id}
                            className="grid gap-4 rounded-xl border p-4 sm:p-6"
                        >
                            <div className="flex items-center justify-between gap-3">
                                <h3 className="font-medium">
                                    Slide {index + 1}
                                </h3>
                                <Button
                                    type="button"
                                    size="icon"
                                    variant="outline"
                                    disabled={data.slides.length <= 1}
                                    onClick={() =>
                                        setData(
                                            'slides',
                                            data.slides.filter(
                                                (_, i) => i !== index,
                                            ),
                                        )
                                    }
                                    aria-label={`Eliminar slide ${index + 1}`}
                                >
                                    <Trash2 className="size-4" />
                                </Button>
                            </div>

                            <div className="grid gap-2">
                                <Label>Imagen</Label>
                                <div className="overflow-hidden rounded-lg border bg-muted/30">
                                    <img
                                        src={previewSlides[index]?.image}
                                        alt={`Slide ${index + 1}`}
                                        className="aspect-[16/7] w-full object-cover"
                                    />
                                </div>
                                <Input
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    onChange={(event) => {
                                        const file =
                                            event.target.files?.[0] ?? null;
                                        const preview_url = file
                                            ? URL.createObjectURL(file)
                                            : null;

                                        if (slide.preview_url) {
                                            URL.revokeObjectURL(
                                                slide.preview_url,
                                            );
                                        }

                                        updateSlide(index, {
                                            image_file: file,
                                            preview_url,
                                            remove_image: false,
                                        });
                                    }}
                                />
                                <InputError
                                    message={
                                        errors[`slides.${index}.image`] as
                                            | string
                                            | undefined
                                    }
                                />
                                {slide.image_path ? (
                                    <label className="flex items-center gap-3 text-sm">
                                        <Checkbox
                                            checked={slide.remove_image}
                                            onCheckedChange={(checked) =>
                                                updateSlide(index, {
                                                    remove_image:
                                                        checked === true,
                                                    image_file: null,
                                                    preview_url: null,
                                                })
                                            }
                                        />
                                        Usar imagen por defecto en este slide
                                    </label>
                                ) : null}
                            </div>

                            <div className="grid gap-4 sm:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label>Eyebrow</Label>
                                    <Input
                                        value={slide.eyebrow}
                                        onChange={(event) =>
                                            updateSlide(index, {
                                                eyebrow: event.target.value,
                                            })
                                        }
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label>Subtítulo</Label>
                                    <Input
                                        value={slide.subtitle}
                                        onChange={(event) =>
                                            updateSlide(index, {
                                                subtitle: event.target.value,
                                            })
                                        }
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label>Título</Label>
                                    <Input
                                        value={slide.title}
                                        onChange={(event) =>
                                            updateSlide(index, {
                                                title: event.target.value,
                                            })
                                        }
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label>Título acento</Label>
                                    <Input
                                        value={slide.title_accent}
                                        onChange={(event) =>
                                            updateSlide(index, {
                                                title_accent:
                                                    event.target.value,
                                            })
                                        }
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label>CTA principal</Label>
                                    <Input
                                        value={slide.cta_primary}
                                        onChange={(event) =>
                                            updateSlide(index, {
                                                cta_primary:
                                                    event.target.value,
                                            })
                                        }
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label>CTA secundario</Label>
                                    <Input
                                        value={slide.cta_secondary}
                                        onChange={(event) =>
                                            updateSlide(index, {
                                                cta_secondary:
                                                    event.target.value,
                                            })
                                        }
                                    />
                                </div>
                            </div>
                        </section>
                    ))}

                    <InputError message={errors.slides as string | undefined} />

                    {progress ? (
                        <p className="text-xs text-muted-foreground">
                            Subiendo… {progress.percentage}%
                        </p>
                    ) : null}

                    <div>
                        <Button type="submit" disabled={processing}>
                            Guardar carrusel
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}

AdminSiteBanner.layout = {
    breadcrumbs: [
        {
            title: 'Banner',
            href: adminBannerEdit(),
        },
    ],
};
