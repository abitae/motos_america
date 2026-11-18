<?php

namespace Tests\Feature;

use App\Models\ProductPublication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private function publishSampleProducts(): void
    {
        foreach (['101', '102', '103'] as $apiProductId) {
            ProductPublication::factory()->published()->create([
                'api_product_id' => $apiProductId,
            ]);
        }
    }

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

    public function test_shop_index_lists_products_and_filter_options(): void
    {
        $this->fakeCatalog();
        $this->publishSampleProducts();

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->has('products', 3)
                ->where('total', 3)
                ->where('catalogTotal', 3)
                ->where('pagination.current_page', 1)
                ->where('pagination.last_page', 1)
                ->has('filterOptions.brands', 3)
                ->has('filterOptions.types', 2)
                ->where('catalogError', null)
            );
    }

    public function test_shop_index_paginates_filtered_results(): void
    {
        Config::set('storefront.per_page', 2);
        $this->fakeCatalog();
        $this->publishSampleProducts();

        $this->get(route('shop.index', ['page' => 2]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->has('products', 1)
                ->where('total', 3)
                ->where('catalogTotal', 3)
                ->where('pagination.current_page', 2)
                ->where('pagination.last_page', 2)
                ->where('pagination.from', 3)
                ->where('pagination.to', 3)
                ->where('products.0.id', 103)
            );
    }

    public function test_shop_index_filters_by_brand_and_price(): void
    {
        $this->fakeCatalog();
        $this->publishSampleProducts();

        $this->get(route('shop.index', [
            'marca' => 'Honda',
            'precio_max' => 9000,
        ]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->has('products', 1)
                ->where('products.0.brand', 'Honda')
                ->where('total', 1)
                ->where('filters.marca', 'Honda')
            );
    }

    public function test_shop_show_renders_product_detail(): void
    {
        $this->fakeCatalog();
        $this->publishSampleProducts();

        $this->get(route('shop.show', ['id' => 101]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/show')
                ->where('product.id', 101)
                ->where('product.name', 'Honda CB190R')
                ->where('product.price', 8900)
            );
    }

    public function test_shop_show_falls_back_to_list_when_detail_endpoint_fails(): void
    {
        Http::fake([
            'mycompany.pe/facturacionv9/api/get_producto' => Http::response([
                'respuesta' => 'error',
                'mensaje' => 'No encontrado',
            ]),
            'mycompany.pe/facturacionv9/api/get_num_productos' => Http::response([
                'respuesta' => 'ok',
                'total' => 3,
            ]),
            'mycompany.pe/facturacionv9/api/get_productos' => Http::response($this->sampleProducts()),
            '*' => Http::response('', 200),
        ]);
        $this->publishSampleProducts();

        $this->get(route('shop.show', ['id' => 102]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/show')
                ->where('product.id', 102)
                ->where('product.name', 'Yamaha FZ25')
            );
    }
}
