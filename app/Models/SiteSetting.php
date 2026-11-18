<?php

namespace App\Models;

use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property list<string> $phones
 * @property string $whatsapp
 * @property string $facebook
 * @property string $email
 * @property string $address
 * @property string $tagline
 * @property string|null $logo_primary
 * @property string|null $logo_secondary
 * @property list<array<string, mixed>>|null $banner_slides
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable([
    'name',
    'phones',
    'whatsapp',
    'facebook',
    'email',
    'address',
    'tagline',
    'logo_primary',
    'logo_secondary',
    'banner_slides',
])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'phones' => 'array',
            'banner_slides' => 'array',
        ];
    }
}
