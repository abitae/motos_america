<?php

namespace App\Http\Controllers\Admin;

use App\Data\ProductData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProductPublicationDetailsRequest;
use App\Http\Requests\Admin\UpdateProductPublicationRequest;
use App\Models\ProductPublication;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Catalog\ProductSlugger;
use App\Services\Facturalaya\FacturalayaClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductPublicationController extends Controller
{
    public function index(
        Request $request,
        FacturalayaClient $client,
        CatalogVisibility $visibility,
    ): Response {
        $result = $client->allProducts();
        $products = $result['products'];

        $visibility->syncMissing($products);

        $publications = $visibility->publicationsByApiId($products);

        $rows = $products->map(function (ProductData $product) use ($publications, $visibility): array {
            $publication = $publications->get((string) $product->id);

            return [
                ...$visibility->toStorefrontArray($product, $publication),
                'is_published' => (bool) ($publication?->is_published ?? false),
            ];
        });

        $status = $request->string('status')->trim()->toString() ?: 'all';
        $query = $request->string('q')->trim()->toString();

        $filtered = $rows
            ->when($status === 'published', fn ($items) => $items->filter(
                fn (array $product): bool => $product['is_published'] === true
            ))
            ->when($status === 'draft', fn ($items) => $items->filter(
                fn (array $product): bool => $product['is_published'] === false
            ))
            ->when($query !== '', function ($items) use ($query) {
                $needle = Str::lower($query);

                return $items->filter(function (array $product) use ($needle): bool {
                    return Str::contains(Str::lower((string) $product['name']), $needle)
                        || Str::contains(Str::lower((string) ($product['code'] ?? '')), $needle)
                        || Str::contains(Str::lower((string) ($product['brand'] ?? '')), $needle)
                        || Str::contains(Str::lower((string) $product['id']), $needle);
                });
            })
            ->values();

        $publishedCount = $rows->where('is_published', true)->count();
        $totalCount = $rows->count();

        $perPage = max(1, (int) config('storefront.admin_per_page', 15));
        $page = max(1, (int) $request->integer('page', 1));
        $lastPage = max(1, (int) ceil($filtered->count() / $perPage));

        if ($page > $lastPage) {
            $page = $lastPage;
        }

        $pageItems = $filtered->forPage($page, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $pageItems,
            $filtered->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        return Inertia::render('admin/products/index', [
            'products' => $pageItems->all(),
            'filters' => [
                'q' => $query !== '' ? $query : null,
                'status' => $status,
            ],
            'counts' => [
                'total' => $totalCount,
                'published' => $publishedCount,
                'draft' => $totalCount - $publishedCount,
            ],
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
            ],
            'catalogError' => $result['error'],
        ]);
    }

    public function edit(
        string $apiProductId,
        FacturalayaClient $client,
        CatalogVisibility $visibility,
        ProductSlugger $slugger,
    ): Response {
        $product = $this->findApiProduct($apiProductId, $client);

        $publication = ProductPublication::query()->firstOrCreate(
            ['api_product_id' => $apiProductId],
            ['is_published' => false, 'is_offer' => false],
        );

        if ($publication->is_published) {
            $slugger->ensureSlug($publication, $product);
            $publication->refresh();
        }

        return Inertia::render('admin/products/edit', [
            'product' => $visibility->toStorefrontArray($product, $publication),
            'publication' => [
                'api_product_id' => $publication->api_product_id,
                'slug' => $publication->slug,
                'is_published' => $publication->is_published,
                'publication_price' => $publication->publication_price !== null
                    ? (float) $publication->publication_price
                    : null,
                'previous_price' => $publication->previous_price !== null
                    ? (float) $publication->previous_price
                    : null,
                'is_offer' => $publication->is_offer,
                'characteristics' => $publication->characteristics ?? [],
                'colors' => $publication->colors ?? [],
                'seo_title' => $publication->seo_title,
                'seo_description' => $publication->seo_description,
            ],
        ]);
    }

    public function update(
        UpdateProductPublicationRequest $request,
        string $apiProductId,
        CatalogVisibility $visibility,
        FacturalayaClient $client,
        ProductSlugger $slugger,
    ): RedirectResponse {
        $isPublished = $request->boolean('is_published');

        $visibility->setPublished($apiProductId, $isPublished);

        if ($isPublished) {
            $product = $this->findApiProduct($apiProductId, $client);
            $publication = ProductPublication::query()
                ->where('api_product_id', $apiProductId)
                ->first();

            if ($publication !== null) {
                $slugger->ensureSlug($publication, $product);
            }
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $isPublished
                ? __('Producto publicado.')
                : __('Producto despublicado.'),
        ]);

        return back();
    }

    public function updateDetails(
        UpdateProductPublicationDetailsRequest $request,
        string $apiProductId,
        FacturalayaClient $client,
        ProductSlugger $slugger,
    ): RedirectResponse {
        $product = $this->findApiProduct($apiProductId, $client);
        $attributes = $request->publicationAttributes();

        $publication = ProductPublication::query()->updateOrCreate(
            ['api_product_id' => $apiProductId],
            $attributes,
        );

        if (($attributes['is_published'] ?? $publication->is_published) === true) {
            if (! filled($publication->slug)) {
                $slugger->ensureSlug($publication, $product);
            }
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Ficha del producto actualizada.'),
        ]);

        return redirect()->route('admin.products.edit', ['apiProductId' => $apiProductId]);
    }

    private function findApiProduct(string $apiProductId, FacturalayaClient $client): ProductData
    {
        $result = $client->getProduct($apiProductId);

        if ($result['product'] !== null) {
            return $result['product'];
        }

        $list = $client->allProducts();
        $fallback = $list['products']->first(
            fn (ProductData $product): bool => (string) $product->id === (string) $apiProductId
        );

        if ($fallback === null) {
            throw new NotFoundHttpException('Producto no encontrado en el catálogo API.');
        }

        return $fallback;
    }
}
