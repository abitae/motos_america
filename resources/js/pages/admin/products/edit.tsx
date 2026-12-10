import { Head, Link, setLayoutProps, useForm } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react';
import ProductPublicationController from '@/actions/App/Http/Controllers/Admin/ProductPublicationController';
import ColorSwatchField from '@/components/admin/color-swatch-field';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

import { formatPrice } from '@/lib/storefront';
import {
    edit as adminProductsEdit,
    index as adminProductsIndex,
} from '@/routes/admin/products';
import type { Product, ProductColor } from '@/types/storefront';


type PublicationForm = {
    api_product_id: string;
    slug: string | null;
    is_published: boolean;
    publication_price: number | null;
    previous_price: number | null;
    is_offer: boolean;
    characteristics: string[];
    colors: ProductColor[];
    seo_title: string | null;
    seo_description: string | null;
};

type Props = {
    product: Product;
    publication: PublicationForm;
};

export default function AdminProductsEdit({ product, publication }: Props) {
    setLayoutProps({
        breadcrumbs: [
            {
                title: 'Productos',
                href: adminProductsIndex(),
            },
            {
                title: product.name,
                href: adminProductsEdit(product.id),
            },
        ],
    });

    const { data, setData, put, processing, errors } = useForm({
        is_published: publication.is_published,
        publication_price:
            publication.publication_price?.toString() ??
            product.api_price?.toString() ??
            '',
        previous_price: publication.previous_price?.toString() ?? '',
        is_offer: publication.is_offer,
        slug: publication.slug ?? '',
        seo_title: publication.seo_title ?? '',
        seo_description: publication.seo_description ?? '',
        characteristics:
            publication.characteristics.length > 0
                ? publication.characteristics
                : [''],
        colors:
            publication.colors.length > 0
                ? publication.colors
                : [{ name: '', hex: '#111111' }],
    });

    const submit = (event: { preventDefault: () => void }) => {
        event.preventDefault();
        put(ProductPublicationController.updateDetails.url(product.id));
    };

    return (
        <>
            <Head title={`Editar ${product.name}`}>
                <meta name="robots" content="noindex, nofollow" />
            </Head>

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div className="space-y-2">
                        <div className="flex flex-wrap items-center gap-2">
                            <h1 className="text-2xl font-semibold tracking-tight">
                                {product.name}
                            </h1>
                            <Badge
                                variant={
                                    data.is_published ? 'default' : 'secondary'
                                }
                            >
                                {data.is_published ? 'Publicado' : 'Borrador'}
                            </Badge>
                        </div>
                        <p className="text-sm text-muted-foreground">
                            Precio API:{' '}
                            {formatPrice(product.api_price ?? product.price)} ·
                            ID {product.id}
                            {product.code ? ` · SKU ${product.code}` : ''}
                        </p>
                    </div>
                    <Button asChild variant="outline">
                        <Link href={adminProductsIndex.url()}>Volver al listado</Link>
                    </Button>
                </div>

                <form onSubmit={submit} className="grid max-w-3xl gap-8">
                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <h2 className="text-lg font-medium">Publicación</h2>
                        <label className="flex items-center gap-3 text-sm">
                            <Checkbox
                                checked={data.is_published}
                                onCheckedChange={(checked) =>
                                    setData('is_published', checked === true)
                                }
                            />
                            Visible en la tienda pública
                        </label>
                    </section>

                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div>
                            <h2 className="text-lg font-medium">Precios</h2>
                            <p className="text-sm text-muted-foreground">
                                El precio de publicación reemplaza al del API en
                                la web. Si es oferta, se muestra el precio
                                anterior tachado.
                            </p>
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="grid gap-2">
                                <Label htmlFor="publication_price">
                                    Precio actual / publicación
                                </Label>
                                <Input
                                    id="publication_price"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    value={data.publication_price}
                                    onChange={(event) =>
                                        setData(
                                            'publication_price',
                                            event.target.value,
                                        )
                                    }
                                />
                                <InputError
                                    message={errors.publication_price}
                                />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="previous_price">
                                    Precio anterior
                                </Label>
                                <Input
                                    id="previous_price"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    value={data.previous_price}
                                    onChange={(event) =>
                                        setData(
                                            'previous_price',
                                            event.target.value,
                                        )
                                    }
                                    disabled={!data.is_offer}
                                />
                                <InputError message={errors.previous_price} />
                            </div>
                        </div>

                        <label className="flex items-center gap-3 text-sm">
                            <Checkbox
                                checked={data.is_offer}
                                onCheckedChange={(checked) =>
                                    setData('is_offer', checked === true)
                                }
                            />
                            Marcar como oferta
                        </label>
                    </section>

                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div>
                            <h2 className="text-lg font-medium">SEO</h2>
                            <p className="text-sm text-muted-foreground">
                                Opcional. Si lo dejas vacío se usa el nombre y
                                la descripción automática del producto.
                            </p>
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="slug">Slug URL</Label>
                            <Input
                                id="slug"
                                value={data.slug}
                                placeholder="yamaha-fz-25"
                                onChange={(event) =>
                                    setData('slug', event.target.value)
                                }
                            />
                            <p className="text-xs text-muted-foreground">
                                URL pública: /tienda/{data.slug || '…'}
                            </p>
                            <InputError message={errors.slug} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="seo_title">Meta title</Label>
                            <Input
                                id="seo_title"
                                value={data.seo_title}
                                maxLength={70}
                                placeholder={product.name}
                                onChange={(event) =>
                                    setData('seo_title', event.target.value)
                                }
                            />
                            <InputError message={errors.seo_title} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="seo_description">
                                Meta description
                            </Label>
                            <textarea
                                id="seo_description"
                                value={data.seo_description}
                                maxLength={180}
                                rows={3}
                                placeholder="Breve descripción para buscadores"
                                onChange={(event) =>
                                    setData(
                                        'seo_description',
                                        event.target.value,
                                    )
                                }
                                className="border-input bg-transparent placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 flex min-h-[80px] w-full rounded-md border px-3 py-2 text-sm shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px]"
                            />
                            <InputError message={errors.seo_description} />
                        </div>
                    </section>

                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div className="flex items-center justify-between gap-3">
                            <div>
                                <h2 className="text-lg font-medium">
                                    Características
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Ej. cilindrada, frenos, transmisión.
                                </p>
                            </div>
                            <Button
                                type="button"
                                size="sm"
                                variant="outline"
                                onClick={() =>
                                    setData('characteristics', [
                                        ...data.characteristics,
                                        '',
                                    ])
                                }
                            >
                                <Plus className="size-3.5" />
                                Agregar
                            </Button>
                        </div>

                        <div className="grid gap-3">
                            {data.characteristics.map((item, index) => (
                                <div key={index} className="flex gap-2">
                                    <Input
                                        value={item}
                                        placeholder={`Característica ${index + 1}`}
                                        onChange={(event) => {
                                            const next = [
                                                ...data.characteristics,
                                            ];
                                            next[index] = event.target.value;
                                            setData('characteristics', next);
                                        }}
                                    />
                                    <Button
                                        type="button"
                                        size="icon"
                                        variant="outline"
                                        onClick={() =>
                                            setData(
                                                'characteristics',
                                                data.characteristics.filter(
                                                    (_, i) => i !== index,
                                                ),
                                            )
                                        }
                                        disabled={
                                            data.characteristics.length <= 1
                                        }
                                        aria-label="Eliminar característica"
                                    >
                                        <Trash2 className="size-4" />
                                    </Button>
                                </div>
                            ))}
                            <InputError message={errors.characteristics} />
                        </div>
                    </section>

                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div className="flex items-center justify-between gap-3">
                            <div>
                                <h2 className="text-lg font-medium">
                                    Colores disponibles
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Elige con el selector, presets o hex
                                    (#RRGGBB).
                                </p>
                            </div>
                            <Button
                                type="button"
                                size="sm"
                                variant="outline"
                                onClick={() =>
                                    setData('colors', [
                                        ...data.colors,
                                        { name: '', hex: '#111111' },
                                    ])
                                }
                            >
                                <Plus className="size-3.5" />
                                Agregar
                            </Button>
                        </div>

                        <div className="grid gap-4">
                            {data.colors.map((color, index) => (
                                <div
                                    key={index}
                                    className="flex items-start gap-2 rounded-lg border border-border/70 p-3"
                                >
                                    <ColorSwatchField
                                        className="flex-1"
                                        name={color.name}
                                        hex={color.hex}
                                        onNameChange={(name) => {
                                            const next = [...data.colors];
                                            next[index] = {
                                                ...next[index],
                                                name,
                                            };
                                            setData('colors', next);
                                        }}
                                        onHexChange={(hex) => {
                                            const next = [...data.colors];
                                            next[index] = {
                                                ...next[index],
                                                hex,
                                            };
                                            setData('colors', next);
                                        }}
                                    />
                                    <Button
                                        type="button"
                                        size="icon"
                                        variant="outline"
                                        onClick={() =>
                                            setData(
                                                'colors',
                                                data.colors.filter(
                                                    (_, i) => i !== index,
                                                ),
                                            )
                                        }
                                        disabled={data.colors.length <= 1}
                                        aria-label="Eliminar color"
                                    >
                                        <Trash2 className="size-4" />
                                    </Button>
                                </div>
                            ))}
                            <InputError message={errors.colors} />
                        </div>
                    </section>

                    <div className="flex flex-wrap gap-3">
                        <Button type="submit" disabled={processing}>
                            Guardar ficha
                        </Button>
                        <Button asChild type="button" variant="outline">
                            <Link href={adminProductsIndex.url()}>Cancelar</Link>
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}

AdminProductsEdit.layout = {
    breadcrumbs: [
        {
            title: 'Productos',
            href: adminProductsIndex(),
        },
    ],
};
