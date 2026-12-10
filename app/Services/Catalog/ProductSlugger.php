<?php

namespace App\Services\Catalog;

use App\Data\ProductData;
use App\Models\ProductPublication;
use Illuminate\Support\Str;

class ProductSlugger
{
    public function baseSlug(ProductData|array $product): string
    {
        if ($product instanceof ProductData) {
            $brand = $product->brand;
            $name = $product->name;
            $id = (string) $product->id;
        } else {
            $brand = $product['brand'] ?? null;
            $name = (string) ($product['name'] ?? 'producto');
            $id = (string) ($product['id'] ?? Str::random(6));
        }

        $parts = array_filter([
            filled($brand) ? (string) $brand : null,
            $name,
        ]);

        $slug = Str::slug(implode(' ', $parts));

        if ($slug === '') {
            $slug = 'producto-'.$id;
        }

        return $slug;
    }

    public function uniqueSlug(ProductData|array $product, ?string $ignoreApiProductId = null): string
    {
        $base = $this->baseSlug($product);
        $slug = $base;
        $suffix = 2;

        while ($this->slugExists($slug, $ignoreApiProductId)) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    public function ensureSlug(ProductPublication $publication, ProductData|array $product): string
    {
        if (filled($publication->slug)) {
            return (string) $publication->slug;
        }

        $slug = $this->uniqueSlug($product, (string) $publication->api_product_id);

        $publication->forceFill(['slug' => $slug])->save();

        return $slug;
    }

    private function slugExists(string $slug, ?string $ignoreApiProductId = null): bool
    {
        $query = ProductPublication::query()->where('slug', $slug);

        if ($ignoreApiProductId !== null) {
            $query->where('api_product_id', '!=', $ignoreApiProductId);
        }

        return $query->exists();
    }
}
