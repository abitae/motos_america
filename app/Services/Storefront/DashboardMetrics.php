<?php

namespace App\Services\Storefront;

use App\Data\ProductData;
use App\Models\ProductPublication;
use App\Services\Catalog\CatalogVisibility;
use App\Services\Facturalaya\FacturalayaClient;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class DashboardMetrics
{
    public function __construct(
        private FacturalayaClient $client,
        private CatalogVisibility $visibility,
        private SiteContent $siteContent,
    ) {}

    /**
     * @return array{
     *     stats: array{
     *         catalog_total: int,
     *         published: int,
     *         draft: int,
     *         offers: int,
     *         with_custom_price: int,
     *         banner_slides: int
     *     },
     *     publication_status: list<array{label: string, value: int, color: string}>,
     *     brands: list<array{label: string, value: int}>,
     *     types: list<array{label: string, value: int}>,
     *     price_ranges: list<array{label: string, value: int}>,
     *     recent_publications: list<array{label: string, published: int, drafts: int}>,
     *     catalog_error: string|null
     * }
     */
    public function make(): array
    {
        $result = $this->client->allProducts();
        /** @var Collection<int, ProductData> $products */
        $products = $result['products'];

        $this->visibility->syncMissing($products);
        $publications = $this->visibility->publicationsByApiId($products);

        $published = 0;
        $draft = 0;
        $offers = 0;
        $withCustomPrice = 0;

        $brandCounts = [];
        $typeCounts = [];
        $priceBuckets = [
            '0-5k' => 0,
            '5k-8k' => 0,
            '8k-12k' => 0,
            '12k+' => 0,
            'Sin precio' => 0,
        ];

        foreach ($products as $product) {
            $publication = $publications->get((string) $product->id);
            $isPublished = (bool) ($publication?->is_published ?? false);

            if ($isPublished) {
                $published++;
            } else {
                $draft++;
            }

            if ($publication?->is_offer) {
                $offers++;
            }

            if ($publication?->publication_price !== null) {
                $withCustomPrice++;
            }

            if (! $isPublished) {
                continue;
            }

            $brand = filled($product->brand) ? (string) $product->brand : 'Sin marca';
            $brandCounts[$brand] = ($brandCounts[$brand] ?? 0) + 1;

            $type = filled($product->type) ? (string) $product->type : 'Sin tipo';
            $typeCounts[$type] = ($typeCounts[$type] ?? 0) + 1;

            $price = $this->visibility->effectivePrice($product, $publication);

            if ($price === null) {
                $priceBuckets['Sin precio']++;
            } elseif ($price < 5000) {
                $priceBuckets['0-5k']++;
            } elseif ($price < 8000) {
                $priceBuckets['5k-8k']++;
            } elseif ($price < 12000) {
                $priceBuckets['8k-12k']++;
            } else {
                $priceBuckets['12k+']++;
            }
        }

        $bannerSlides = count($this->siteContent->banner()['slides']);

        return [
            'stats' => [
                'catalog_total' => $products->count(),
                'published' => $published,
                'draft' => $draft,
                'offers' => $offers,
                'with_custom_price' => $withCustomPrice,
                'banner_slides' => $bannerSlides,
            ],
            'publication_status' => [
                ['label' => 'Publicados', 'value' => $published, 'color' => '#16a34a'],
                ['label' => 'Borradores', 'value' => $draft, 'color' => '#94a3b8'],
            ],

            'brands' => $this->sortedSeries($brandCounts, 8),
            'types' => $this->sortedSeries($typeCounts, 8),
            'price_ranges' => collect($priceBuckets)
                ->map(fn (int $value, string $label): array => [
                    'label' => $label,
                    'value' => $value,
                ])
                ->values()
                ->all(),
            'recent_publications' => $this->recentPublicationActivity(),
            'catalog_error' => $result['error'],
        ];
    }

    /**
     * @param  array<string, int>  $counts
     * @return list<array{label: string, value: int}>
     */
    private function sortedSeries(array $counts, int $limit): array
    {
        arsort($counts);

        return collect($counts)
            ->take($limit)
            ->map(fn (int $value, string $label): array => [
                'label' => Str::limit($label, 18, '…'),
                'value' => $value,
            ])
            ->values()
            ->all();
    }

    /**
     * @return list<array{label: string, published: int, drafts: int}>
     */
    private function recentPublicationActivity(): array
    {
        $start = now()->subDays(27)->startOfDay();

        $rows = ProductPublication::query()
            ->where('updated_at', '>=', $start)
            ->get(['is_published', 'updated_at']);

        $weeks = [];

        for ($i = 3; $i >= 0; $i--) {
            $weekStart = now()->subWeeks($i)->startOfWeek();
            $key = $weekStart->format('Y-m-d');
            $weeks[$key] = [
                'label' => $weekStart->format('d M'),
                'published' => 0,
                'drafts' => 0,
            ];
        }

        foreach ($rows as $row) {
            $key = $row->updated_at?->copy()->startOfWeek()->format('Y-m-d');

            if ($key === null || ! isset($weeks[$key])) {
                continue;
            }

            if ($row->is_published) {
                $weeks[$key]['published']++;
            } else {
                $weeks[$key]['drafts']++;
            }
        }

        return array_values($weeks);
    }
}
