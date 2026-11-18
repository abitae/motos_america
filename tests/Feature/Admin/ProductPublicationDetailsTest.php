<?php

namespace Tests\Feature\Admin;

use App\Models\ProductPublication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductPublicationDetailsTest extends TestCase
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

    public function test_admin_products_index_is_paginated(): void
    {
        Config::set('storefront.admin_per_page', 2);
        $this->fakeCatalog();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.products.index', ['page' => 2]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/products/index')
                ->has('products', 1)
                ->where('pagination.current_page', 2)
                ->where('pagination.last_page', 2)
                ->where('pagination.total', 3)
            );
    }

    public function test_admin_can_edit_publication_details(): void
    {
        $this->fakeCatalog();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.products.edit', ['apiProductId' => '101']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/products/edit')
                ->where('product.id', 101)
                ->where('publication.api_product_id', '101')
            );
    }

    public function test_admin_can_update_offer_colors_and_characteristics(): void
    {
        $this->fakeCatalog();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('admin.products.update-details', ['apiProductId' => '101']), [
                'is_published' => true,
                'publication_price' => 7990,
                'previous_price' => 8900,
                'is_offer' => true,
                'characteristics' => ['ABS', 'LED'],
                'colors' => [
                    ['name' => 'Rojo', 'hex' => '#cc0000'],
                    ['name' => 'Negro', 'hex' => null],
                ],
            ])
            ->assertRedirect(route('admin.products.edit', ['apiProductId' => '101']));

        $this->assertDatabaseHas('product_publications', [
            'api_product_id' => '101',
            'is_published' => true,
            'is_offer' => true,
            'publication_price' => 7990,
            'previous_price' => 8900,
        ]);

        $publication = ProductPublication::query()
            ->where('api_product_id', '101')
            ->firstOrFail();

        $this->assertSame(['ABS', 'LED'], $publication->characteristics);
        $this->assertSame([
            ['name' => 'Rojo', 'hex' => '#cc0000'],
            ['name' => 'Negro', 'hex' => null],
        ], $publication->colors);
    }

    public function test_storefront_shows_publication_price_offer_and_details(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->onOffer(7990, 8900)->create([
            'api_product_id' => '101',
            'characteristics' => ['Motor 184cc'],
            'colors' => [
                ['name' => 'Rojo', 'hex' => '#cc0000'],
            ],
        ]);

        $this->get(route('shop.show', ['id' => 101]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/show')
                ->where('product.price', 7990)
                ->where('product.previous_price', 8900)
                ->where('product.is_offer', true)
                ->where('product.characteristics.0', 'Motor 184cc')
                ->where('product.colors.0.name', 'Rojo')
            );

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('shop/index')
                ->where('products.0.price', 7990)
                ->where('products.0.is_offer', true)
            );
    }
}
