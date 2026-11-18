<?php

namespace App\Services\Facturalaya;

use App\Data\ProductData;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ProductMapper
{
    /**
     * @param  array<string, mixed>  $payload
     * @return Collection<int, ProductData>
     */
    public function mapMany(array $payload): Collection
    {
        return collect($this->extractItems($payload))
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item): ProductData => $this->mapOne($item))
            ->values();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function mapOneFromPayload(array $payload): ?ProductData
    {
        $item = $this->extractSingle($payload);

        if ($item === null) {
            return null;
        }

        return $this->mapOne($item);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public function mapOne(array $item): ProductData
    {
        $name = $this->stringValue($item, [
            'titulo',
            'nombre',
            'descripcion',
            'name',
            'producto',
            'nom_prod',
        ]) ?? 'Producto sin nombre';

        $brand = $this->brandValue($item);
        $type = $this->stringValue($item, [
            'category.name',
            'categoria',
            'tipo',
            'type',
            'categoria_nombre',
            'nom_categoria',
            'familia',
        ]);

        if ($brand === null) {
            $brand = $this->guessBrandFromName($name);
        }

        if ($type === null) {
            $type = $this->guessTypeFromName($name);
        }

        return new ProductData(
            id: $this->scalarValue($item, ['id', 'id_producto', 'producto_id', 'ide']) ?? Str::slug($name),
            name: $name,
            brand: $brand,
            type: $type,
            price: $this->priceValue($item),
            image: $this->imageValue($item),
            stock: $this->floatValue($item, [
                'stock',
                'cantidad',
                'existencia',
                'stock_actual',
            ]),
            description: $this->stringValue($item, [
                'longDescription',
                'shortDescription',
                'detalle',
                'descripcion_larga',
                'observacion',
                'observaciones',
                'description',
            ]),
            code: $this->stringValue($item, [
                'sku',
                'ean',
                'codigo',
                'codigo_interno',
                'cod_prod',
                'barcode',
            ]),
            raw: $item,
        );
    }

    /**
     * @param  Collection<int, ProductData>  $products
     * @return Collection<int, ProductData>
     */
    public function filter(
        Collection $products,
        ?string $brand = null,
        ?string $type = null,
        ?float $minPrice = null,
        ?float $maxPrice = null,
        ?string $query = null,
    ): Collection {
        return $products
            ->when($brand, fn (Collection $items) => $items->filter(
                fn (ProductData $product): bool => Str::lower((string) $product->brand) === Str::lower($brand)
            ))
            ->when($type, fn (Collection $items) => $items->filter(
                fn (ProductData $product): bool => Str::lower((string) $product->type) === Str::lower($type)
            ))
            ->when($minPrice !== null, fn (Collection $items) => $items->filter(
                fn (ProductData $product): bool => $product->price !== null && $product->price >= $minPrice
            ))
            ->when($maxPrice !== null, fn (Collection $items) => $items->filter(
                fn (ProductData $product): bool => $product->price !== null && $product->price <= $maxPrice
            ))
            ->when($query, function (Collection $items) use ($query): Collection {
                $needle = Str::lower($query);

                return $items->filter(function (ProductData $product) use ($needle): bool {
                    return Str::contains(Str::lower($product->name), $needle)
                        || Str::contains(Str::lower((string) $product->brand), $needle)
                        || Str::contains(Str::lower((string) $product->type), $needle)
                        || Str::contains(Str::lower((string) $product->code), $needle);
                });
            })
            ->values();
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return list<array<string, mixed>>
     */
    private function extractItems(array $payload): array
    {
        foreach (['data', 'productos', 'items', 'resultado', 'results'] as $key) {
            $value = Arr::get($payload, $key);

            if (is_array($value) && array_is_list($value)) {
                return $value;
            }

            if (is_array($value) && isset($value['data']) && is_array($value['data']) && array_is_list($value['data'])) {
                return $value['data'];
            }
        }

        if (array_is_list($payload)) {
            return $payload;
        }

        return [];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>|null
     */
    private function extractSingle(array $payload): ?array
    {
        foreach (['data', 'producto', 'item', 'resultado'] as $key) {
            $value = Arr::get($payload, $key);

            if (is_array($value) && ! array_is_list($value)) {
                return $value;
            }

            if (is_array($value) && array_is_list($value) && isset($value[0]) && is_array($value[0])) {
                return $value[0];
            }
        }

        if (! array_is_list($payload) && (
            isset($payload['id'])
            || isset($payload['nombre'])
            || isset($payload['descripcion'])
            || isset($payload['titulo'])
        )) {
            return $payload;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function brandValue(array $item): ?string
    {
        $brand = Arr::get($item, 'brand');

        if (is_array($brand)) {
            foreach (['name', 'nombre', 'titulo'] as $key) {
                if (isset($brand[$key]) && is_string($brand[$key]) && trim($brand[$key]) !== '') {
                    return trim($brand[$key]);
                }
            }

            if (array_is_list($brand) && isset($brand[0])) {
                if (is_string($brand[0]) && trim($brand[0]) !== '') {
                    return trim($brand[0]);
                }

                if (is_array($brand[0])) {
                    return $this->stringValue($brand[0], ['name', 'nombre', 'titulo']);
                }
            }
        }

        return $this->stringValue($item, [
            'marca',
            'brand',
            'nom_marca',
            'marca_nombre',
        ]);
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function priceValue(array $item): ?float
    {
        foreach (['price.sellPrice', 'price.listPrice'] as $key) {
            $value = Arr::get($item, $key);

            if (is_numeric($value)) {
                return (float) $value;
            }
        }

        return $this->floatValue($item, [
            'precio',
            'precio_venta',
            'precio_unitario',
            'price',
            'pventa',
            'valor',
        ]);
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  list<string>  $keys
     */
    private function stringValue(array $item, array $keys): ?string
    {
        foreach ($keys as $key) {
            $value = Arr::get($item, $key);

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }

            if (is_numeric($value)) {
                return (string) $value;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  list<string>  $keys
     */
    private function scalarValue(array $item, array $keys): string|int|null
    {
        foreach ($keys as $key) {
            $value = Arr::get($item, $key);

            if (is_int($value) || (is_string($value) && $value !== '')) {
                return $value;
            }

            if (is_numeric($value)) {
                return (string) $value;
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $item
     * @param  list<string>  $keys
     */
    private function floatValue(array $item, array $keys): ?float
    {
        foreach ($keys as $key) {
            $value = Arr::get($item, $key);

            if (is_numeric($value)) {
                return (float) $value;
            }

            if (is_string($value)) {
                $normalized = str_replace([',', ' '], ['', ''], $value);

                if (is_numeric($normalized)) {
                    return (float) $normalized;
                }
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function imageValue(array $item): ?string
    {
        $images = Arr::get($item, 'images');

        if (is_array($images) && isset($images[0])) {
            $first = $images[0];

            if (is_string($first) && trim($first) !== '') {
                return trim($first);
            }

            if (is_array($first)) {
                $nested = $this->stringValue($first, ['url', 'src', 'path', 'imagen']);

                if ($nested !== null) {
                    return $nested;
                }
            }
        }

        $candidates = [
            'imagen',
            'image',
            'foto',
            'url_imagen',
            'imagen_url',
            'path_imagen',
            'foto_url',
        ];

        foreach ($candidates as $key) {
            $value = Arr::get($item, $key);

            if (! is_string($value) || trim($value) === '') {
                continue;
            }

            $value = trim($value);

            if (Str::startsWith($value, ['http://', 'https://', '/'])) {
                return $value;
            }

            return 'https://mycompany.pe/'.$value;
        }

        return null;
    }

    private function guessBrandFromName(string $name): ?string
    {
        $brands = [
            'Ronco', 'Shalom', 'Honda', 'Yamaha', 'Suzuki', 'Kawasaki', 'Bajaj', 'TVS', 'KTM',
            'Hero', 'Italika', 'Loncin', 'RTM', 'Motomel', 'Benelli', 'CFMoto',
            'Ducati', 'BMW', 'Harley', 'Victory', 'Zontes', 'Keeway',
        ];

        foreach ($brands as $brand) {
            if (Str::contains(Str::lower($name), Str::lower($brand))) {
                return $brand;
            }
        }

        return null;
    }

    private function guessTypeFromName(string $name): ?string
    {
        $types = [
            'deportiva' => 'Deportiva',
            'naked' => 'Naked',
            'scooter' => 'Scooter',
            'enduro' => 'Enduro',
            'motocross' => 'Motocross',
            'trail' => 'Trail',
            'touring' => 'Touring',
            'custom' => 'Custom',
            'chopper' => 'Custom',
            'urbana' => 'Urbana',
            'doble proposito' => 'Doble propósito',
            'doble propósito' => 'Doble propósito',
            'automatica' => 'Automática',
            'automática' => 'Automática',
        ];

        $lower = Str::lower($name);

        foreach ($types as $needle => $label) {
            if (Str::contains($lower, $needle)) {
                return $label;
            }
        }

        return null;
    }
}
