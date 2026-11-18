<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteContentStorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_uses_editable_banner_carousel_and_company_data(): void
    {
        Http::fake([
            'mycompany.pe/facturacionv9/api/get_productos' => Http::response([]),
            '*' => Http::response('', 200),
        ]);

        SiteSetting::factory()->create([
            'name' => 'América Motos CMS',
            'tagline' => 'Tagline CMS',
            'address' => 'Calle CMS 123',
            'banner_slides' => [
                [
                    'id' => 'slide-cms',
                    'image' => null,
                    'eyebrow' => 'Eyebrow CMS',
                    'title' => 'Título CMS',
                    'title_accent' => 'Acento CMS',
                    'subtitle' => 'Subtítulo CMS',
                    'cta_primary' => 'CTA uno',
                    'cta_secondary' => 'CTA dos',
                ],
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('home')
                ->where('store.name', 'América Motos CMS')
                ->where('store.address', 'Calle CMS 123')
                ->has('store.logo_primary')
                ->has('store.logo_secondary')
                ->has('banner.slides', 1)
                ->where('banner.slides.0.eyebrow', 'Eyebrow CMS')
                ->where('banner.slides.0.title', 'Título CMS')
                ->where('banner.slides.0.title_accent', 'Acento CMS')
                ->where('banner.slides.0.subtitle', 'Subtítulo CMS')
                ->where('banner.slides.0.cta_primary', 'CTA uno')
                ->where('banner.slides.0.cta_secondary', 'CTA dos')
                ->where('banner.slides.0.image', '/images/banner.jpg')
            );
    }
}
