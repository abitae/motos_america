<?php

namespace App\Http\Controllers;

use App\Data\ProductData;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Facturalaya\FacturalayaClient;
use App\Services\Facturalaya\ProductMapper;
use App\Services\Storefront\SiteContent;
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

        return Inertia::render('shop/index', [
            'products' => $pageItems
                ->map(fn (ProductData $product): array => $visibility->toStorefrontArray(
                    $originalById->get((string) $product->id, $product),
                    $publications->get((string) $product->id),
                ))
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
            'store' => $siteContent->store(),
        ]);
    }

    public function show(
        string $id,
        FacturalayaClient $client,
        CatalogVisibility $visibility,
        SiteContent $siteContent,
    ): Response {
        if (! $visibility->isPublished($id)) {
            throw new NotFoundHttpException('Producto no encontrado.');
        }

        $result = $client->getProduct($id);

        if ($result['product'] === null) {
            $list = $client->allProducts();
            $fallback = $visibility
                ->filterPublished($list['products'])
                ->first(fn (ProductData $product): bool => (string) $product->id === (string) $id);

            if ($fallback === null) {
                throw new NotFoundHttpException('Producto no encontrado.');
            }

            $result['product'] = $fallback;
            $result['error'] = null;
        }

        $publication = $visibility->publicationsByApiId([$id])->get((string) $id);

        return Inertia::render('shop/show', [
            'product' => $visibility->toStorefrontArray($result['product'], $publication),
            'catalogError' => $result['error'],
            'store' => $siteContent->store(),
        ]);
    }
}
