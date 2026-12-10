<?php

namespace App\Http\Controllers;

use App\Data\ProductData;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Catalog\ProductSlugger;
use App\Services\Facturalaya\FacturalayaClient;
use App\Services\Storefront\SiteContent;
use App\Support\PageSeo;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(
        FacturalayaClient $client,
        CatalogVisibility $visibility,
        ProductSlugger $slugger,
        SiteContent $siteContent,
    ): Response {
        $result = $client->listProducts(1, 12);
        $published = $visibility->filterPublished($result['products']);
        $publications = $visibility->publicationsByApiId($published);

        $featured = $published
            ->take(6)
            ->map(function (ProductData $product) use ($visibility, $publications, $slugger): array {
                $publication = $publications->get((string) $product->id);

                if ($publication !== null) {
                    $slugger->ensureSlug($publication, $product);
                }

                return $visibility->toStorefrontArray($product, $publication);
            })
            ->values()
            ->all();

        $store = $siteContent->store();

        return Inertia::render('home', [
            'featured' => $featured,
            'catalogError' => $result['error'],
            'store' => $store,
            'banner' => $siteContent->banner(),
            'seo' => PageSeo::make(
                title: 'Motos y financiamiento en Huancayo',
                description: $store['tagline'],
                path: '/',
                image: $store['logo_primary'],
                jsonLd: PageSeo::localBusinessJsonLd($store),
            ),
        ]);
    }
}
