<?php

namespace App\Http\Controllers;

use App\Data\ProductData;
use App\Models\ProductPublication;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Catalog\ProductSlugger;
use App\Services\Facturalaya\FacturalayaClient;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(
        FacturalayaClient $client,
        CatalogVisibility $visibility,
        ProductSlugger $slugger,
    ): Response {
        $urls = [
            [
                'loc' => url('/'),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => url('/tienda'),
                'changefreq' => 'daily',
                'priority' => '0.9',
            ],
        ];

        $result = $client->allProducts();
        $published = $visibility->filterPublished($result['products']);
        $publications = $visibility->publicationsByApiId($published);

        /** @var ProductData $product */
        foreach ($published as $product) {
            $publication = $publications->get((string) $product->id);

            if (! $publication instanceof ProductPublication) {
                continue;
            }

            $slug = $slugger->ensureSlug($publication, $product);

            $urls[] = [
                'loc' => url('/tienda/'.$slug),
                'changefreq' => 'weekly',
                'priority' => '0.8',
                'lastmod' => optional($publication->updated_at)?->toAtomString(),
            ];
        }

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
