<?php

namespace Database\Factories;

use App\Models\ProductPublication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductPublication>
 */
class ProductPublicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'api_product_id' => (string) fake()->unique()->numberBetween(1000, 999999),
            'slug' => null,
            'is_published' => false,
            'publication_price' => null,
            'previous_price' => null,
            'is_offer' => false,
            'characteristics' => [],
            'colors' => [],
            'seo_title' => null,
            'seo_description' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => true,
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
        ]);
    }

    public function onOffer(float $currentPrice, float $previousPrice): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_offer' => true,
            'publication_price' => $currentPrice,
            'previous_price' => $previousPrice,
        ]);
    }
}
