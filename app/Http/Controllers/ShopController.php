<?php

namespace App\Http\Controllers;

use App\Data\ProductData;
use App\Models\ProductPublication;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Catalog\ProductSlugger;
use App\Services\Facturalaya\FacturalayaClient;
use App\Services\Facturalaya\ProductMapper;
use App\Services\Storefront\SiteContent;
use App\Support\PageSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ShopController extends Controller
{
    public function index(
        Request $request,
        FacturalayaClient $client,
        ProductMapper $mapper,
        CatalogVisibility $visibility,
        ProductSlugger $slugger,
        SiteContent $siteContent,
    ): Response {
        $result = $client->allProducts();
        $published = $visibility->filterPublished($result['products']);
        $publications = $visibility->publicationsByApiId($published);

        $originalById = $published->keyBy(fn (ProductData $product): string => (string) $product->id);

        $products = $published->map(
            fn (ProductData $product): ProductData => $visibility->withEffectivePrice(
                $product,
                $publications->get((string) $product->id),
            )
        );

        $catalogTotal = $products->count();

        $filters = [
            'marca' => $request->string('marca')->trim()->toString() ?: null,
            'tipo' => $request->string('tipo')->trim()->toString() ?: null,
            'precio_min' => $request->filled('precio_min') ? (float) $request->input('precio_min') : null,
            'precio_max' => $request->filled('precio_max') ? (float) $request->input('precio_max') : null,
            'q' => $request->string('q')->trim()->toString() ?: null,
        ];

        $filtered = $mapper->filter(
            $products,
            $filters['marca'],
            $filters['tipo'],
            $filters['precio_min'],
            $filters['precio_max'],
            $filters['q'],
        );

        $perPage = max(1, (int) config('storefront.per_page', 9));
        $page = max(1, (int) $request->integer('page', 1));
        $total = $filtered->count();
        $lastPage = max(1, (int) ceil($total / $perPage));

        if ($page > $lastPage) {
            $page = $lastPage;
        }

        $pageItems = $filtered
            ->forPage($page, $perPage)
            ->values();

        $paginator = new LengthAwarePaginator(
            $pageItems,
            $total,
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        $brands = $products
            ->pluck('brand')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        $types = $products
            ->pluck('type')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();

        $prices = $products
            ->pluck('price')
            ->filter(fn ($price): bool => $price !== null)
            ->values();

        $store = $siteContent->store();
        $hasFilters = collect($filters)->filter(fn ($value) => $value !== null && $value !== '')->isNotEmpty();

        $description = $hasFilters
            ? 'Resultados filtrados del catálogo de motos de América Motos en Huancayo.'
            : 'Catálogo de motos nuevas y usadas con financiamiento en Huancayo. Filtra por marca, tipo y precio.';

        return Inertia::render('shop/index', [
            'products' => $pageItems
                ->map(function (ProductData $product) use ($visibility, $originalById, $publications, $slugger): array {
                    $publication = $publications->get((string) $product->id);

                    if ($publication !== null) {
                        $slugger->ensureSlug(
                            $publication,
                            $originalById->get((string) $product->id, $product),
                        );
                    }

                    return $visibility->toStorefrontArray(
                        $originalById->get((string) $product->id, $product),
                        $publication,
                    );
                })
                ->all(),

            'filters' => $filters,
            'filterOptions' => [
                'brands' => $brands,
                'types' => $types,
                'priceMin' => $prices->min(),
                'priceMax' => $prices->max(),
            ],
            'total' => $total,
            'catalogTotal' => $catalogTotal,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'catalogError' => $result['error'],
            'store' => $store,
            'seo' => PageSeo::make(
                title: 'Modelos',
                description: $description,
                path: '/tienda',
                image: $store['logo_primary'],
                robots: $hasFilters || $page > 1 ? 'noindex,follow' : 'index,follow',
            ),
        ]);
    }

    public function show(
        string $product,
        FacturalayaClient $client,
        CatalogVisibility $visibility,
        ProductSlugger $slugger,
        SiteContent $siteContent,
    ): Response|RedirectResponse {
        $publication = ProductPublication::query()
            ->where('slug', $product)
            ->where('is_published', true)
            ->first();

        if ($publication === null) {
            $publication = ProductPublication::query()
                ->where('api_product_id', $product)
                ->where('is_published', true)
                ->first();

            if ($publication === null) {
                throw new NotFoundHttpException('Producto no encontrado.');
            }

            $apiProduct = $this->resolveApiProduct((string) $publication->api_product_id, $client, $visibility);
            $slug = $slugger->ensureSlug($publication, $apiProduct);

            return redirect()->route('shop.show', ['product' => $slug], 301);
        }

        $apiProductId = (string) $publication->api_product_id;
        $apiProduct = $this->resolveApiProduct($apiProductId, $client, $visibility);
        $slug = $slugger->ensureSlug($publication, $apiProduct);

        if ($slug !== $product) {
            return redirect()->route('shop.show', ['product' => $slug], 301);
        }

        $store = $siteContent->store();
        $productArray = $visibility->toStorefrontArray($apiProduct, $publication);
        $path = '/tienda/'.$slug;

        $title = filled($publication->seo_title)
            ? (string) $publication->seo_title
            : $apiProduct->name;

        $description = filled($publication->seo_description)
            ? (string) $publication->seo_description
            : PageSeo::truncate(implode(' · ', array_filter([
                $apiProduct->name,
                $apiProduct->brand,
                $apiProduct->type,
                $apiProduct->description,
                'Cotiza en América Motos, Huancayo.',
            ])), 160);

        return Inertia::render('shop/show', [
            'product' => $productArray,
            'catalogError' => null,
            'store' => $store,
            'seo' => PageSeo::make(
                title: $title,
                description: $description,
                path: $path,
                image: $apiProduct->image ?? $store['logo_primary'],
                type: 'product',
                jsonLd: PageSeo::productJsonLd($productArray, $store, $path),
            ),
        ]);
    }

    private function resolveApiProduct(
        string $apiProductId,
        FacturalayaClient $client,
        CatalogVisibility $visibility,
    ): ProductData {
        if (! $visibility->isPublished($apiProductId)) {
            throw new NotFoundHttpException('Producto no encontrado.');
        }

        $result = $client->getProduct($apiProductId);

        if ($result['product'] !== null) {
            return $result['product'];
        }

        $list = $client->allProducts();
        $fallback = $visibility
            ->filterPublished($list['products'])
            ->first(fn (ProductData $item): bool => (string) $item->id === $apiProductId);

        if ($fallback === null) {
            throw new NotFoundHttpException('Producto no encontrado.');
        }

        return $fallback;
    }
}
