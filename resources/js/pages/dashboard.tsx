import { Head, Link } from '@inertiajs/react';
import {
    BadgePercent,
    Image,
    Package,
    PackageCheck,
    PackageX,
    Tags,
} from 'lucide-react';
import BarChart from '@/components/admin/charts/bar-chart';
import DonutChart from '@/components/admin/charts/donut-chart';
import GroupedBarChart from '@/components/admin/charts/grouped-bar-chart';
import { Button } from '@/components/ui/button';
import { index as adminProducts } from '@/routes/admin/products';
import { edit as adminBanner } from '@/routes/admin/site/banner';
import { edit as adminCompany } from '@/routes/admin/site/company';
import { dashboard } from '@/routes';

type SeriesItem = {
    label: string;
    value: number;
};

type StatusItem = SeriesItem & {
    color: string;
};

type ActivityItem = {
    label: string;
    published: number;
    drafts: number;
};

type Props = {
    stats: {
        catalog_total: number;
        published: number;
        draft: number;
        offers: number;
        with_custom_price: number;
        banner_slides: number;
    };
    publication_status: StatusItem[];
    brands: SeriesItem[];
    types: SeriesItem[];
    price_ranges: SeriesItem[];
    recent_publications: ActivityItem[];
    catalog_error: string | null;
};

function StatCard({
    title,
    value,
    hint,
    icon: Icon,
}: {
    title: string;
    value: number;
    hint: string;
    icon: typeof Package;
}) {
    return (
        <div className="rounded-xl border border-sidebar-border/70 bg-card p-4 dark:border-sidebar-border">
            <div className="flex items-start justify-between gap-3">
                <div>
                    <p className="text-sm text-muted-foreground">{title}</p>
                    <p className="mt-2 text-3xl font-semibold tracking-tight tabular-nums">
                        {value}
                    </p>
                    <p className="mt-1 text-xs text-muted-foreground">{hint}</p>
                </div>
                <div className="rounded-lg bg-muted p-2.5">
                    <Icon className="size-4 text-muted-foreground" />
                </div>
            </div>
        </div>
    );
}

export default function Dashboard({
    stats,
    publication_status,
    brands,
    types,
    price_ranges,
    recent_publications,
    catalog_error,
}: Props) {
    return (
        <>
            <Head title="Dashboard">
                <meta name="robots" content="noindex, nofollow" />
            </Head>

            <div className="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">
                            Dashboard
                        </h1>
                        <p className="text-sm text-muted-foreground">
                            Resumen del catálogo API, publicaciones y contenido
                            del sitio.
                        </p>
                    </div>
                    <div className="flex flex-wrap gap-2">
                        <Button asChild size="sm" variant="outline">
                            <Link href={adminProducts.url()}>Productos</Link>
                        </Button>
                        <Button asChild size="sm" variant="outline">
                            <Link href={adminBanner.url()}>Banner</Link>
                        </Button>
                        <Button asChild size="sm" variant="outline">
                            <Link href={adminCompany.url()}>Empresa</Link>
                        </Button>
                    </div>
                </div>

                {catalog_error ? (
                    <div className="rounded-xl border border-destructive/30 bg-destructive/10 px-4 py-3 text-sm text-destructive">
                        {catalog_error}
                    </div>
                ) : null}

                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <StatCard
                        title="Catálogo API"
                        value={stats.catalog_total}
                        hint="Productos sincronizados"
                        icon={Package}
                    />
                    <StatCard
                        title="Publicados"
                        value={stats.published}
                        hint="Visibles en la tienda"
                        icon={PackageCheck}
                    />
                    <StatCard
                        title="Borradores"
                        value={stats.draft}
                        hint="Aún no publicados"
                        icon={PackageX}
                    />
                    <StatCard
                        title="Ofertas"
                        value={stats.offers}
                        hint="Marcados como oferta"
                        icon={BadgePercent}
                    />
                    <StatCard
                        title="Precio custom"
                        value={stats.with_custom_price}
                        hint="Con precio de publicación"
                        icon={Tags}
                    />
                    <StatCard
                        title="Slides banner"
                        value={stats.banner_slides}
                        hint="Carrusel de inicio"
                        icon={Image}
                    />
                </div>

                <div className="grid gap-4 xl:grid-cols-2">
                    <section className="rounded-xl border border-sidebar-border/70 bg-card p-4 dark:border-sidebar-border sm:p-6">
                        <div className="mb-5">
                            <h2 className="text-lg font-medium">
                                Estado de publicación
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Distribución actual del inventario local.
                            </p>
                        </div>
                        <DonutChart data={publication_status} />
                    </section>

                    <section className="rounded-xl border border-sidebar-border/70 bg-card p-4 dark:border-sidebar-border sm:p-6">
                        <div className="mb-5">
                            <h2 className="text-lg font-medium">
                                Actividad reciente
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Actualizaciones de fichas por semana.
                            </p>
                        </div>
                        <GroupedBarChart data={recent_publications} />
                    </section>
                </div>

                <div className="grid gap-4 xl:grid-cols-3">
                    <section className="rounded-xl border border-sidebar-border/70 bg-card p-4 dark:border-sidebar-border sm:p-6">
                        <div className="mb-5">
                            <h2 className="text-lg font-medium">
                                Marcas publicadas
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Top marcas visibles en tienda.
                            </p>
                        </div>
                        <BarChart
                            data={brands}
                            emptyLabel="Publica productos para ver marcas."
                        />
                    </section>

                    <section className="rounded-xl border border-sidebar-border/70 bg-card p-4 dark:border-sidebar-border sm:p-6">
                        <div className="mb-5">
                            <h2 className="text-lg font-medium">
                                Tipos publicados
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Categorías con stock publicado.
                            </p>
                        </div>
                        <BarChart
                            data={types}
                            color="#1565c0"
                            emptyLabel="Publica productos para ver tipos."
                        />
                    </section>

                    <section className="rounded-xl border border-sidebar-border/70 bg-card p-4 dark:border-sidebar-border sm:p-6">
                        <div className="mb-5">
                            <h2 className="text-lg font-medium">
                                Rangos de precio
                            </h2>
                            <p className="text-sm text-muted-foreground">
                                Solo productos publicados.
                            </p>
                        </div>
                        <BarChart
                            data={price_ranges}
                            color="#c9a227"
                            emptyLabel="Sin precios publicados."
                        />
                    </section>
                </div>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};
