<?php

namespace Tests\Feature\Admin;

use App\Models\ProductPublication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return list<array<string, mixed>>
     */
    private function sampleProducts(): array
    {
        return [
            [
                'id' => 101,
                'sku' => 'HCB190',
                'titulo' => 'Honda CB190R',
                'price' => [
                    'currency' => 'PEN',
                    'sellPrice' => '8900.0000',
                ],
                'stock' => 2,
                'images' => [],
                'brand' => [],
                'category' => [
                    'id' => 1,
                    'name' => 'Naked',
                ],
            ],
            [
                'id' => 102,
                'sku' => 'YFZ25',
                'titulo' => 'Yamaha FZ25',
                'price' => [
                    'currency' => 'PEN',
                    'sellPrice' => '10500.0000',
                ],
                'stock' => 1,
                'images' => [],
                'brand' => [],
                'category' => [
                    'id' => 1,
                    'name' => 'Naked',
                ],
            ],
            [
                'id' => 103,
                'sku' => 'BNS200',
                'titulo' => 'Bajaj Pulsar NS200',
                'price' => [
                    'currency' => 'PEN',
                    'sellPrice' => '7800.0000',
                ],
                'stock' => 3,
                'images' => [],
                'brand' => [],
                'category' => [
                    'id' => 2,
                    'name' => 'Deportiva',
                ],
            ],
        ];
    }

    private function fakeCatalog(): void
    {
        Http::fake([
            'mycompany.pe/facturacionv9/api/get_num_productos' => Http::response([
                'respuesta' => 'ok',
                'total' => 3,
            ]),
            'mycompany.pe/facturacionv9/api/get_productos' => Http::response($this->sampleProducts()),
            '*' => Http::response('', 200),
        ]);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_renders_metrics_and_chart_series(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->onOffer(7990, 8900)->create([
            'api_product_id' => '101',
        ]);
        ProductPublication::factory()->published()->create([
            'api_product_id' => '102',
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('dashboard')
                ->where('stats.catalog_total', 3)
                ->where('stats.published', 2)
                ->where('stats.draft', 1)
                ->where('stats.offers', 1)
                ->has('publication_status', 2)
                ->has('brands')
                ->has('types')
                ->has('price_ranges')
                ->has('recent_publications', 4)
                ->where('catalog_error', null)
            );
    }
}
