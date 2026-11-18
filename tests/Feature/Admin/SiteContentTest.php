<?php

namespace Tests\Feature\Admin;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_banner_and_company_admin_require_authentication(): void
    {
        $this->get(route('admin.site.banner.edit'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.site.company.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_view_and_update_company_data_with_logos(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $primary = UploadedFile::fake()->image('logo-primary.png', 200, 200);
        $secondary = UploadedFile::fake()->image('logo-secondary.png', 200, 200);

        $this->actingAs($user)
            ->get(route('admin.site.company.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/site/company')
                ->where('company.name', 'América Motos')
                ->has('company.logo_primary_url')
                ->has('company.logo_secondary_url')
            );

        $this->actingAs($user)
            ->post(route('admin.site.company.update'), [
                'name' => 'América Motos Huancayo',
                'phones' => ['999111222'],
                'whatsapp' => '51999111222',
                'facebook' => 'https://www.facebook.com/americamotos',
                'email' => 'ventas@americamotos.test',
                'address' => 'Jr. Arequipa 100',
                'tagline' => 'Motos con financiamiento',
                'logo_primary' => $primary,
                'logo_secondary' => $secondary,
            ])
            ->assertRedirect(route('admin.site.company.edit'));

        $settings = SiteSetting::query()->firstOrFail();

        $this->assertSame('América Motos Huancayo', $settings->name);
        $this->assertNotNull($settings->logo_primary);
        $this->assertNotNull($settings->logo_secondary);
        Storage::disk('public')->assertExists($settings->logo_primary);
        Storage::disk('public')->assertExists($settings->logo_secondary);
    }

    public function test_admin_can_update_banner_carousel_slides(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('hero.jpg', 1600, 900);

        $this->actingAs($user)
            ->get(route('admin.site.banner.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/site/banner')
                ->has('banner.slides', 1)
                ->where('banner.slides.0.title', 'Tu moto')
            );

        $this->actingAs($user)
            ->post(route('admin.site.banner.update'), [
                'slides' => [
                    [
                        'id' => 'slide-1',
                        'eyebrow' => 'Huancayo',
                        'title' => 'Rueda',
                        'title_accent' => 'con estilo',
                        'subtitle' => 'Financiamiento y envíos',
                        'cta_primary' => 'Ver catálogo',
                        'cta_secondary' => 'Hablar ahora',
                        'image_path' => null,
                        'remove_image' => false,
                        'image' => $image,
                    ],
                    [
                        'id' => 'slide-2',
                        'eyebrow' => 'Ofertas',
                        'title' => 'Tu próxima',
                        'title_accent' => 'aventura',
                        'subtitle' => 'Modelos listos para entrega',
                        'cta_primary' => 'Ver modelos',
                        'cta_secondary' => 'WhatsApp',
                        'image_path' => null,
                        'remove_image' => false,
                    ],
                ],
            ])
            ->assertRedirect(route('admin.site.banner.edit'));

        $settings = SiteSetting::query()->firstOrFail();

        $this->assertCount(2, $settings->banner_slides);
        $this->assertSame('Rueda', $settings->banner_slides[0]['title']);
        $this->assertSame('aventura', $settings->banner_slides[1]['title_accent']);
        $this->assertNotNull($settings->banner_slides[0]['image']);
        Storage::disk('public')->assertExists($settings->banner_slides[0]['image']);
    }
}
