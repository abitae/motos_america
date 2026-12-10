import { Head } from '@inertiajs/react';

export type PageSeoProps = {
    title: string;
    description?: string;
    canonical?: string;
    image?: string;
    type?: string;
    robots?: string;
    siteName?: string;
    locale?: string;
    jsonLd?: Record<string, unknown> | Array<Record<string, unknown>> | null;
};

type SeoHeadProps = PageSeoProps & {
    children?: React.ReactNode;
};

export default function SeoHead({
    title,
    description,
    canonical,
    image,
    type = 'website',
    robots = 'index,follow',
    siteName = 'América Motos',
    locale = 'es_PE',
    jsonLd = null,
    children,
}: SeoHeadProps) {
    const socialTitle = `${title} | ${siteName}`;

    return (
        <Head title={title}>
            {description ? (
                <meta
                    head-key="description"
                    name="description"
                    content={description}
                />
            ) : null}
            {robots ? (
                <meta head-key="robots" name="robots" content={robots} />
            ) : null}
            {canonical ? (
                <link head-key="canonical" rel="canonical" href={canonical} />
            ) : null}

            <meta head-key="og:type" property="og:type" content={type} />
            <meta
                head-key="og:site_name"
                property="og:site_name"
                content={siteName}
            />
            <meta head-key="og:locale" property="og:locale" content={locale} />
            <meta
                head-key="og:title"
                property="og:title"
                content={socialTitle}
            />
            {description ? (
                <meta
                    head-key="og:description"
                    property="og:description"
                    content={description}
                />
            ) : null}
            {canonical ? (
                <meta head-key="og:url" property="og:url" content={canonical} />
            ) : null}
            {image ? (
                <meta head-key="og:image" property="og:image" content={image} />
            ) : null}

            <meta
                head-key="twitter:card"
                name="twitter:card"
                content="summary_large_image"
            />
            <meta
                head-key="twitter:title"
                name="twitter:title"
                content={socialTitle}
            />
            {description ? (
                <meta
                    head-key="twitter:description"
                    name="twitter:description"
                    content={description}
                />
            ) : null}
            {image ? (
                <meta
                    head-key="twitter:image"
                    name="twitter:image"
                    content={image}
                />
            ) : null}

            {jsonLd ? (
                <script type="application/ld+json">
                    {JSON.stringify(jsonLd)}
                </script>
            ) : null}

            {children}
        </Head>
    );
}
