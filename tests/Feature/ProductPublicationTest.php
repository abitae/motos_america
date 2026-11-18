<?php

namespace Tests\Feature;

use App\Models\ProductPublication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductPublicationTest extends TestCase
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
                'images' => ['https://example.com/honda.jpg'],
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
            'mycompany.pe/facturacionv9/api/get_producto' => Http::response($this->sampleProducts()[0]),
            '*' => Http::response('', 200),
        ]);
    }

    public function test_shop_index_hides_unpublished_products(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->create([
            'api_product_id' => '101',
        ]);

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->has('products', 1)
                ->where('products.0.id', 101)
                ->where('total', 1)
                ->where('catalogTotal', 1)
                ->has('filterOptions.brands', 1)
            );
    }

    public function test_shop_index_shows_empty_catalog_when_nothing_is_published(): void
    {
        $this->fakeCatalog();

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->has('products', 0)
                ->where('total', 0)
                ->where('catalogTotal', 0)
            );
    }

    public function test_shop_show_returns_404_for_unpublished_product(): void
    {
        $this->fakeCatalog();

        $this->get(route('shop.show', ['id' => 101]))
            ->assertNotFound();
    }

    public function test_shop_show_renders_published_product(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->create([
            'api_product_id' => '101',
        ]);

        $this->get(route('shop.show', ['id' => 101]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/show')
                ->where('product.id', 101)
                ->where('product.name', 'Honda CB190R')
            );
    }

    public function test_home_only_features_published_products(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->create([
            'api_product_id' => '102',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('home')
                ->has('featured', 1)
                ->where('featured.0.id', 102)
            );
    }

    public function test_shop_filters_and_pagination_use_only_published_products(): void
    {
        Config::set('storefront.per_page', 1);
        $this->fakeCatalog();

        ProductPublication::factory()->published()->create([
            'api_product_id' => '101',
        ]);
        ProductPublication::factory()->published()->create([
            'api_product_id' => '103',
        ]);

        $this->get(route('shop.index', ['page' => 2]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->has('products', 1)
                ->where('total', 2)
                ->where('catalogTotal', 2)
                ->where('pagination.current_page', 2)
                ->where('pagination.last_page', 2)
                ->where('products.0.id', 103)
            );
    }
}
