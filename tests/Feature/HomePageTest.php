<?php

namespace Tests\Feature;

use App\Models\ProductPublication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_featured_products_from_api(): void
    {
        Http::fake([
            'mycompany.pe/facturacionv9/api/get_productos' => Http::response([
                [
                    'id' => 101,
                    'sku' => 'HCB190',
                    'titulo' => 'Honda CB190R',
                    'price' => ['currency' => 'PEN', 'sellPrice' => '8900.0000'],
                    'stock' => 2,
                    'images' => ['https://example.com/honda.jpg'],
                    'brand' => [],
                    'category' => ['id' => 1, 'name' => 'Naked'],
                ],
                [
                    'id' => 102,
                    'sku' => 'YFZ25',
                    'titulo' => 'Yamaha FZ25',
                    'price' => ['currency' => 'PEN', 'sellPrice' => '10500.0000'],
                    'stock' => 1,
                    'images' => [],
                    'brand' => [],
                    'category' => ['id' => 1, 'name' => 'Naked'],
                ],
            ]),
            '*' => Http::response('', 200),
        ]);

        ProductPublication::factory()->published()->create(['api_product_id' => '101']);
        ProductPublication::factory()->published()->create(['api_product_id' => '102']);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('home')
                ->has('featured', 2)
                ->where('featured.0.name', 'Honda CB190R')
                ->where('catalogError', null)
                ->has('store.name')
                ->has('banner.slides')
                ->where('banner.slides.0.title', 'Tu moto')
            );
    }

    public function test_home_page_handles_api_errors_gracefully(): void
    {
        Http::fake([
            'mycompany.pe/facturacionv9/api/get_productos' => Http::response([
                'respuesta' => 'error',
                'mensaje' => 'El token no es válido',
            ]),
            '*' => Http::response('', 200),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('home')
                ->has('featured', 0)
                ->where('catalogError', 'El token no es válido')
            );
    }
}
