<?php

namespace App\Http\Controllers;

use App\Data\ProductData;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Facturalaya\FacturalayaClient;
use App\Services\Storefront\SiteContent;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(
        FacturalayaClient $client,
        CatalogVisibility $visibility,
        SiteContent $siteContent,
    ): Response {
        $result = $client->listProducts(1, 12);
        $published = $visibility->filterPublished($result['products']);
        $publications = $visibility->publicationsByApiId($published);

        $featured = $published
            ->take(6)
            ->map(fn (ProductData $product): array => $visibility->toStorefrontArray(
                $product,
                $publications->get((string) $product->id),
            ))
            ->values()
            ->all();

        return Inertia::render('home', [
            'featured' => $featured,
            'catalogError' => $result['error'],
            'store' => $siteContent->store(),
            'banner' => $siteContent->banner(),
        ]);
    }
}
