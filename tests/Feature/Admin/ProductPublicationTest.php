<?php

namespace Tests\Feature\Admin;

use App\Models\ProductPublication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        ];
    }

    private function fakeCatalog(): void
    {
        Http::fake([
            'mycompany.pe/facturacionv9/api/get_num_productos' => Http::response([
                'respuesta' => 'ok',
                'total' => 2,
            ]),
            'mycompany.pe/facturacionv9/api/get_productos' => Http::response($this->sampleProducts()),
            '*' => Http::response('', 200),
        ]);
    }

    public function test_admin_products_index_requires_authentication(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_products_index_lists_catalog_with_publication_state(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->create([
            'api_product_id' => '101',
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/products/index')
                ->has('products', 2)
                ->where('counts.total', 2)
                ->where('counts.published', 1)
                ->where('counts.draft', 1)
                ->where('pagination.total', 2)
                ->where('products.0.is_published', true)
                ->where('products.1.is_published', false)
            );

        $this->assertDatabaseHas('product_publications', [
            'api_product_id' => '102',
            'is_published' => false,
        ]);
    }

    public function test_admin_can_publish_a_product(): void
    {
        $this->fakeCatalog();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('admin.products.index'))
            ->patch(route('admin.products.update', ['apiProductId' => '101']), [
                'is_published' => true,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product_publications', [
            'api_product_id' => '101',
            'is_published' => true,
        ]);
    }

    public function test_admin_can_unpublish_a_product(): void
    {
        $this->fakeCatalog();

        ProductPublication::factory()->published()->create([
            'api_product_id' => '101',
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('admin.products.index'))
            ->patch(route('admin.products.update', ['apiProductId' => '101']), [
                'is_published' => false,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('product_publications', [
            'api_product_id' => '101',
            'is_published' => false,
        ]);
    }

    public function test_admin_update_validates_is_published(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('admin.products.index'))
            ->patch(route('admin.products.update', ['apiProductId' => '101']), [])
            ->assertSessionHasErrors('is_published');
    }
}
