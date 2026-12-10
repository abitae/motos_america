<?php

namespace App\Services\Catalog;

use App\Data\ProductData;
use App\Models\ProductPublication;
use Illuminate\Support\Collection;

class CatalogVisibility
{
    /**
     * @return Collection<int, string>
     */
    public function publishedIds(): Collection
    {
        return ProductPublication::query()
            ->where('is_published', true)
            ->pluck('api_product_id')
            ->map(fn (mixed $id): string => (string) $id)
            ->values();
    }

    /**
     * @param  Collection<int, ProductData>  $products
     * @return Collection<int, ProductData>
     */
    public function filterPublished(Collection $products): Collection
    {
        $publishedIds = $this->publishedIds()->flip();

        return $products
            ->filter(fn (ProductData $product): bool => $publishedIds->has((string) $product->id))
            ->values();
    }

    public function isPublished(string $apiProductId): bool
    {
        return ProductPublication::query()
            ->where('api_product_id', $apiProductId)
            ->where('is_published', true)
            ->exists();
    }

    public function setPublished(string $apiId, bool $published): void
    {
        ProductPublication::query()->updateOrCreate(
            ['api_product_id' => $apiId],
            ['is_published' => $published],
        );
    }

    /**
     * @param  Collection<int, ProductData>  $products
     */
    public function syncMissing(Collection $products): void
    {
        $existingIds = ProductPublication::query()
            ->pluck('api_product_id')
            ->map(fn (mixed $id): string => (string) $id)
            ->flip();

        $now = now();

        $rows = $products
            ->reject(fn (ProductData $product): bool => $existingIds->has((string) $product->id))
            ->unique(fn (ProductData $product): string => (string) $product->id)
            ->map(fn (ProductData $product): array => [
                'api_product_id' => (string) $product->id,
                'is_published' => false,
                'is_offer' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ])
            ->values()
            ->all();

        if ($rows !== []) {
            ProductPublication::query()->insert($rows);
        }
    }

    /**
     * @param  Collection<int, ProductData>|list<string|int>  $productsOrIds
     * @return Collection<string, ProductPublication>
     */
    public function publicationsByApiId(Collection|array $productsOrIds): Collection
    {
        $ids = collect($productsOrIds)
            ->map(function (mixed $item): string {
                if ($item instanceof ProductData) {
                    return (string) $item->id;
                }

                return (string) $item;
            })
            ->unique()
            ->values()
            ->all();

        if ($ids === []) {
            return collect();
        }

        return ProductPublication::query()
            ->whereIn('api_product_id', $ids)
            ->get()
            ->keyBy(fn (ProductPublication $publication): string => (string) $publication->api_product_id);
    }

    public function effectivePrice(ProductData $product, ?ProductPublication $publication): ?float
    {
        if ($publication?->publication_price !== null) {
            return (float) $publication->publication_price;
        }

        return $product->price;
    }

    public function withEffectivePrice(ProductData $product, ?ProductPublication $publication): ProductData
    {
        $effectivePrice = $this->effectivePrice($product, $publication);

        if ($effectivePrice === $product->price) {
            return $product;
        }

        return new ProductData(
            id: $product->id,
            name: $product->name,
            brand: $product->brand,
            type: $product->type,
            price: $effectivePrice,
            image: $product->image,
            stock: $product->stock,
            description: $product->description,
            code: $product->code,
            raw: $product->raw,
        );
    }

    /**
     * @return array{
     *     id: string|int,
     *     name: string,
     *     brand: ?string,
     *     type: ?string,
     *     price: ?float,
     *     api_price: ?float,
     *     previous_price: ?float,
     *     is_offer: bool,
     *     image: ?string,
     *     stock: ?float,
     *     description: ?string,
     *     code: ?string,
     *     slug: ?string,
     *     seo_title: ?string,
     *     seo_description: ?string,
     *     characteristics: list<string>,
     *     colors: list<array{name: string, hex: string|null}>
     * }
     */
    public function toStorefrontArray(ProductData $product, ?ProductPublication $publication = null): array
    {
        $isOffer = (bool) ($publication?->is_offer ?? false);
        $previousPrice = $publication?->previous_price !== null
            ? (float) $publication->previous_price
            : null;

        /** @var list<string> $characteristics */
        $characteristics = array_values(array_filter(
            $publication?->characteristics ?? [],
            fn (mixed $item): bool => is_string($item) && trim($item) !== '',
        ));

        /** @var list<array{name: string, hex: string|null}> $colors */
        $colors = collect($publication?->colors ?? [])
            ->filter(fn (mixed $color): bool => is_array($color) && filled($color['name'] ?? null))
            ->map(fn (array $color): array => [
                'name' => trim((string) $color['name']),
                'hex' => filled($color['hex'] ?? null) ? (string) $color['hex'] : null,
            ])
            ->values()
            ->all();

        return [
            ...$product->toArray(),
            'api_price' => $product->price,
            'price' => $this->effectivePrice($product, $publication),
            'previous_price' => $isOffer ? $previousPrice : null,
            'is_offer' => $isOffer,
            'slug' => $publication?->slug,
            'seo_title' => $publication?->seo_title,
            'seo_description' => $publication?->seo_description,
            'characteristics' => $characteristics,
            'colors' => $colors,
        ];
    }
}
