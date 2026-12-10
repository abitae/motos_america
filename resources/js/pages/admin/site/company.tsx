import { Head, useForm } from '@inertiajs/react';
import { Plus, Trash2 } from 'lucide-react';
import { useEffect, useMemo } from 'react';
import SiteCompanyController from '@/actions/App/Http/Controllers/Admin/SiteCompanyController';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { edit as adminCompanyEdit } from '@/routes/admin/site/company';

type CompanyForm = {
    name: string;
    phones: string[];
    whatsapp: string;
    facebook: string;
    email: string;
    address: string;
    tagline: string;
    logo_primary_url: string;
    logo_secondary_url: string;
    has_logo_primary: boolean;
    has_logo_secondary: boolean;
};

type Props = {
    company: CompanyForm;
};

function useObjectUrl(file: File | null): string | null {
    const url = useMemo(
        () => (file ? URL.createObjectURL(file) : null),
        [file],
    );

    useEffect(() => {
        return () => {
            if (url) {
                URL.revokeObjectURL(url);
            }
        };
    }, [url]);

    return url;
}

export default function AdminSiteCompany({ company }: Props) {
    const { data, setData, post, processing, errors, progress } = useForm({
        name: company.name,
        phones: company.phones.length > 0 ? company.phones : [''],
        whatsapp: company.whatsapp,
        facebook: company.facebook,
        email: company.email,
        address: company.address,
        tagline: company.tagline,
        logo_primary: null as File | null,
        logo_secondary: null as File | null,
        remove_logo_primary: false,
        remove_logo_secondary: false,
    });

    const primaryPreview =
        useObjectUrl(data.logo_primary) ??
        (data.remove_logo_primary
            ? '/images/logo.jpg'
            : company.logo_primary_url);
    const secondaryPreview =
        useObjectUrl(data.logo_secondary) ??
        (data.remove_logo_secondary
            ? '/images/logo.jpg'
            : company.logo_secondary_url);

    const submit = (event: { preventDefault: () => void }) => {
        event.preventDefault();
        post(SiteCompanyController.update.url(), {
            forceFormData: true,
        });
    };

    return (
        <>
            <Head title="Datos de la empresa">
                <meta name="robots" content="noindex, nofollow" />
            </Head>

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
                <div className="space-y-2">
                    <h1 className="text-2xl font-semibold tracking-tight">
                        Datos de la empresa
                    </h1>
                    <p className="text-sm text-muted-foreground">
                        Información de contacto, marca y logos visibles en la
                        tienda.
                    </p>
                </div>

                <form onSubmit={submit} className="grid max-w-3xl gap-8">
                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div>
                            <h2 className="text-lg font-medium">Logos</h2>
                            <p className="text-sm text-muted-foreground">
                                Principal para el header. Secundario para pie y
                                placeholders. JPG, PNG, WebP o SVG. Máx. 2 MB.
                            </p>
                        </div>

                        <div className="grid gap-6 sm:grid-cols-2">
                            <div className="grid gap-3">
                                <Label htmlFor="logo_primary">
                                    Logo principal
                                </Label>
                                <div className="flex aspect-square items-center justify-center rounded-lg border bg-muted/30 p-4">
                                    <img
                                        src={primaryPreview}
                                        alt="Logo principal"
                                        className="max-h-full max-w-full object-contain"
                                    />
                                </div>
                                <Input
                                    id="logo_primary"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,image/svg+xml"
                                    onChange={(event) => {
                                        setData(
                                            'logo_primary',
                                            event.target.files?.[0] ?? null,
                                        );
                                        setData('remove_logo_primary', false);
                                    }}
                                />
                                <InputError message={errors.logo_primary} />
                                {company.has_logo_primary ? (
                                    <label className="flex items-center gap-3 text-sm">
                                        <Checkbox
                                            checked={data.remove_logo_primary}
                                            onCheckedChange={(checked) =>
                                                setData(
                                                    'remove_logo_primary',
                                                    checked === true,
                                                )
                                            }
                                        />
                                        Restaurar logo por defecto
                                    </label>
                                ) : null}
                            </div>

                            <div className="grid gap-3">
                                <Label htmlFor="logo_secondary">
                                    Logo secundario
                                </Label>
                                <div className="flex aspect-square items-center justify-center rounded-lg border bg-[#111] p-4">
                                    <img
                                        src={secondaryPreview}
                                        alt="Logo secundario"
                                        className="max-h-full max-w-full object-contain"
                                    />
                                </div>
                                <Input
                                    id="logo_secondary"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp,image/svg+xml"
                                    onChange={(event) => {
                                        setData(
                                            'logo_secondary',
                                            event.target.files?.[0] ?? null,
                                        );
                                        setData(
                                            'remove_logo_secondary',
                                            false,
                                        );
                                    }}
                                />
                                <InputError message={errors.logo_secondary} />
                                {company.has_logo_secondary ? (
                                    <label className="flex items-center gap-3 text-sm">
                                        <Checkbox
                                            checked={
                                                data.remove_logo_secondary
                                            }
                                            onCheckedChange={(checked) =>
                                                setData(
                                                    'remove_logo_secondary',
                                                    checked === true,
                                                )
                                            }
                                        />
                                        Restaurar logo por defecto
                                    </label>
                                ) : null}
                            </div>
                        </div>

                        {progress ? (
                            <p className="text-xs text-muted-foreground">
                                Subiendo… {progress.percentage}%
                            </p>
                        ) : null}
                    </section>

                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div className="grid gap-2">
                            <Label htmlFor="name">Nombre comercial</Label>
                            <Input
                                id="name"
                                value={data.name}
                                onChange={(event) =>
                                    setData('name', event.target.value)
                                }
                            />
                            <InputError message={errors.name} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="tagline">Tagline</Label>
                            <Input
                                id="tagline"
                                value={data.tagline}
                                onChange={(event) =>
                                    setData('tagline', event.target.value)
                                }
                            />
                            <InputError message={errors.tagline} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="address">Dirección</Label>
                            <Input
                                id="address"
                                value={data.address}
                                onChange={(event) =>
                                    setData('address', event.target.value)
                                }
                            />
                            <InputError message={errors.address} />
                        </div>
                    </section>

                    <section className="grid gap-4 rounded-xl border p-4 sm:p-6">
                        <div className="flex items-center justify-between gap-3">
                            <div>
                                <h2 className="text-lg font-medium">
                                    Teléfonos
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Números mostrados en la tienda.
                                </p>
                            </div>
                            <Button
                                type="button"
                                size="sm"
                                variant="outline"
                                onClick={() =>
                                    setData('phones', [...data.phones, ''])
                                }
                            >
                                <Plus className="size-3.5" />
                                Agregar
                            </Button>
                        </div>

                        <div className="grid gap-3">
                            {data.phones.map((phone, index) => (
                                <div key={index} className="flex gap-2">
                                    <Input
                                        value={phone}
                                        placeholder="931027270"
                                        onChange={(event) => {
                                            const next = [...data.phones];
                                            next[index] = event.target.value;
                                            setData('phones', next);
                                        }}
                                    />
                                    <Button
                                        type="button"
                                        size="icon"
                                        variant="outline"
                                        disabled={data.phones.length <= 1}
                                        onClick={() =>
                                            setData(
                                                'phones',
                                                data.phones.filter(
                                                    (_, i) => i !== index,
                                                ),
                                            )
                                        }
                                        aria-label="Eliminar teléfono"
                                    >
                                        <Trash2 className="size-4" />
                                    </Button>
                                </div>
                            ))}
                            <InputError message={errors.phones} />
                        </div>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <div className="grid gap-2">
                                <Label htmlFor="whatsapp">
                                    WhatsApp (con código país)
                                </Label>
                                <Input
                                    id="whatsapp"
                                    value={data.whatsapp}
                                    onChange={(event) =>
                                        setData('whatsapp', event.target.value)
                                    }
                                />
                                <InputError message={errors.whatsapp} />
                            </div>
                            <div className="grid gap-2">
                                <Label htmlFor="email">Correo</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    value={data.email}
                                    onChange={(event) =>
                                        setData('email', event.target.value)
                                    }
                                />
                                <InputError message={errors.email} />
                            </div>
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="facebook">Facebook</Label>
                            <Input
                                id="facebook"
                                value={data.facebook}
                                onChange={(event) =>
                                    setData('facebook', event.target.value)
                                }
                            />
                            <InputError message={errors.facebook} />
                        </div>
                    </section>

                    <div>
                        <Button type="submit" disabled={processing}>
                            Guardar empresa
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}

AdminSiteCompany.layout = {
    breadcrumbs: [
        {
            title: 'Empresa',
            href: adminCompanyEdit(),
        },
    ],
};
