<?php

namespace Database\Factories;

use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'América Motos',
            'phones' => ['931027270', '924650600'],
            'whatsapp' => '51931027270',
            'facebook' => 'https://www.facebook.com/p/America-Motos-61577388906133/',
            'email' => 'americamoto777@gmail.com',
            'address' => 'Jr. Arequipa #1345, Huancayo',
            'tagline' => 'Tu mejor opción en motos y financiamiento. Envíos a todo el Perú.',
            'logo_primary' => null,
            'logo_secondary' => null,
            'banner_slides' => [
                [
                    'id' => (string) Str::uuid(),
                    'image' => null,
                    'eyebrow' => 'Huancayo · Perú',
                    'title' => 'Tu moto',
                    'title_accent' => 'tu pasión',
                    'subtitle' => 'Tu mejor opción en motos y financiamiento. Envíos a todo el Perú.',
                    'cta_primary' => 'Ver modelos',
                    'cta_secondary' => 'Cotizar por WhatsApp',
                ],
            ],
        ];
    }
}
