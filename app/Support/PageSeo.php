<?php

namespace App\Support;

class PageSeo
{
    /**
     * @param  array<string, mixed>|list<array<string, mixed>>|null  $jsonLd
     * @return array{
     *     title: string,
     *     description: string,
     *     canonical: string,
     *     image: string,
     *     type: string,
     *     robots: string,
     *     siteName: string,
     *     locale: string,
     *     jsonLd: array<string, mixed>|list<array<string, mixed>>|null
     * }
     */
    public static function make(
        string $title,
        string $description,
        string $path = '/',
        ?string $image = null,
        string $type = 'website',
        string $robots = 'index,follow',
        array|null $jsonLd = null,
    ): array {
        $siteName = (string) config('app.name', 'América Motos');
        $defaultImage = url('/images/logo.jpg');

        $resolvedImage = $image;
        if ($resolvedImage === null || $resolvedImage === '') {
            $resolvedImage = $defaultImage;
        } elseif (! str_starts_with($resolvedImage, 'http://') && ! str_starts_with($resolvedImage, 'https://')) {
            $resolvedImage = url($resolvedImage);
        }

        return [
            'title' => $title,
            'description' => self::truncate($description, 160),
            'canonical' => url($path),
            'image' => $resolvedImage,
            'type' => $type,
            'robots' => $robots,
            'siteName' => $siteName,
            'locale' => 'es_PE',
            'jsonLd' => $jsonLd,
        ];
    }

    /**
     * @param  array{
     *     name: string,
     *     phones: list<string>,
     *     whatsapp: string,
     *     facebook: string,
     *     email: string,
     *     address: string,
     *     tagline: string,
     *     logo_primary: string,
     *     logo_secondary: string
     * }  $store
     * @return array<string, mixed>
     */
    public static function localBusinessJsonLd(array $store): array
    {
        $phones = array_values(array_filter($store['phones'] ?? []));

        return [
            '@context' => 'https://schema.org',
            '@type' => 'MotorcycleDealer',
            'name' => $store['name'],
            'description' => $store['tagline'],
            'url' => url('/'),
            'logo' => $store['logo_primary'],
            'image' => $store['logo_primary'],
            'email' => $store['email'],
            'telephone' => $phones[0] ?? null,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $store['address'],
                'addressLocality' => 'Huancayo',
                'addressRegion' => 'Junín',
                'addressCountry' => 'PE',
            ],
            'sameAs' => array_values(array_filter([
                $store['facebook'] ?? null,
            ])),
        ];
    }

    /**
     * @param  array{
     *     id: string|int,
     *     name: string,
     *     brand: ?string,
     *     type: ?string,
     *     price: ?float,
     *     image: ?string,
     *     stock: ?float,
     *     description: ?string,
     *     code: ?string,
     *     slug?: ?string,
     *     seo_description?: ?string
     * }  $product
     * @param  array{name: string}  $store
     * @return array<string, mixed>
     */
    public static function productJsonLd(array $product, array $store, string $canonicalPath): array
    {
        $availability = ($product['stock'] ?? null) !== null && (float) $product['stock'] <= 0
            ? 'https://schema.org/OutOfStock'
            : 'https://schema.org/InStock';

        $offer = [
            '@type' => 'Offer',
            'url' => url($canonicalPath),
            'priceCurrency' => 'PEN',
            'availability' => $availability,
            'seller' => [
                '@type' => 'Organization',
                'name' => $store['name'],
            ],
        ];

        if ($product['price'] !== null) {
            $offer['price'] = number_format((float) $product['price'], 2, '.', '');
        }

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product['name'],
            'description' => self::truncate(
                (string) ($product['seo_description'] ?? $product['description'] ?? $product['name']),
                300,
            ),
            'sku' => $product['code'] ?? (string) $product['id'],
            'image' => array_values(array_filter([$product['image'] ?? null])),
            'offers' => $offer,
        ];

        if (filled($product['brand'] ?? null)) {
            $data['brand'] = [
                '@type' => 'Brand',
                'name' => $product['brand'],
            ];
        }

        if (filled($product['type'] ?? null)) {
            $data['category'] = $product['type'];
        }

        return $data;
    }

    public static function truncate(string $text, int $limit): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);

        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return rtrim(mb_substr($text, 0, $limit - 1)).'…';
    }
}
