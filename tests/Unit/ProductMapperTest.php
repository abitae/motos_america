<?php

namespace Tests\Unit;

use App\Services\Facturalaya\ProductMapper;
use Tests\TestCase;

class ProductMapperTest extends TestCase
{
    public function test_maps_common_product_fields(): void
    {
        $mapper = new ProductMapper;

        $product = $mapper->mapOne([
            'id' => 55,
            'nombre' => 'Suzuki Gixxer 250',
            'marca' => 'Suzuki',
            'categoria' => 'Deportiva',
            'precio_venta' => '12500.50',
            'foto' => 'uploads/moto.jpg',
            'codigo_interno' => 'SGX250',
            'stock_actual' => 4,
        ]);

        $this->assertSame(55, $product->id);
        $this->assertSame('Suzuki Gixxer 250', $product->name);
        $this->assertSame('Suzuki', $product->brand);
        $this->assertSame('Deportiva', $product->type);
        $this->assertSame(12500.5, $product->price);
        $this->assertSame('https://mycompany.pe/uploads/moto.jpg', $product->image);
        $this->assertSame('SGX250', $product->code);
        $this->assertSame(4.0, $product->stock);
    }

    public function test_guesses_brand_from_product_name(): void
    {
        $mapper = new ProductMapper;

        $product = $mapper->mapOne([
            'id' => 1,
            'descripcion' => 'Moto Yamaha XTZ 150 Trail',
            'precio' => 9000,
        ]);

        $this->assertSame('Yamaha', $product->brand);
        $this->assertSame('Trail', $product->type);
    }

    public function test_maps_mycompany_product_shape(): void
    {
        $mapper = new ProductMapper;

        $product = $mapper->mapOne([
            'id' => 87208,
            'sku' => 'RC110X',
            'titulo' => 'MOTO RONCO RC110X_GRIS/ VERDE',
            'price' => [
                'currency' => 'PEN',
                'listPrice' => '3227.0000',
                'sellPrice' => '3227.0000',
            ],
            'stock' => 4,
            'images' => [],
            'brand' => [],
            'category' => [
                'id' => 4573,
                'name' => 'Motos_Ronco',
            ],
            'longDescription' => '',
        ]);

        $this->assertSame(87208, $product->id);
        $this->assertSame('MOTO RONCO RC110X_GRIS/ VERDE', $product->name);
        $this->assertSame('Ronco', $product->brand);
        $this->assertSame('Motos_Ronco', $product->type);
        $this->assertSame(3227.0, $product->price);
        $this->assertSame('RC110X', $product->code);
        $this->assertSame(4.0, $product->stock);
    }
}
