<?php

namespace App\Models;

use Database\Factories\ProductPublicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $api_product_id
 * @property string|null $slug
 * @property bool $is_published
 * @property string|null $publication_price
 * @property string|null $previous_price
 * @property bool $is_offer
 * @property list<string>|null $characteristics
 * @property list<array{name: string, hex: string|null}>|null $colors
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'api_product_id',
    'slug',
    'is_published',
    'publication_price',
    'previous_price',
    'is_offer',
    'characteristics',
    'colors',
    'seo_title',
    'seo_description',
])]
class ProductPublication extends Model
{
    /** @use HasFactory<ProductPublicationFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_offer' => 'boolean',
            'publication_price' => 'decimal:2',
            'previous_price' => 'decimal:2',
            'characteristics' => 'array',
            'colors' => 'array',
        ];
    }
}
