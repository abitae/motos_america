<?php

namespace App\Services\Storefront;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteContent
{
    public function settings(): SiteSetting
    {
        $existing = SiteSetting::query()->first();

        if ($existing !== null) {
            return $existing;
        }

        return SiteSetting::query()->create($this->defaults());
    }

    /**
     * @return array{
     *     name: string,
     *     phones: list<string>,
     *     whatsapp: string,
     *     facebook: string,
     *     email: string,
     *     address: string,
     *     tagline: string,
     *     logo_primary: string,
     *     logo_secondary: string
     * }
     */
    public function store(): array
    {
        $settings = $this->settings();

        return [
            'name' => $settings->name,
            'phones' => array_values($settings->phones ?? []),
            'whatsapp' => $settings->whatsapp,
            'facebook' => $settings->facebook,
            'email' => $settings->email,
            'address' => $settings->address,
            'tagline' => $settings->tagline,
            'logo_primary' => $this->logoUrl($settings->logo_primary),
            'logo_secondary' => $this->logoUrl($settings->logo_secondary),
        ];
    }

    /**
     * @return array{slides: list<array{
     *     id: string,
     *     image: string,
     *     image_path: string|null,
     *     eyebrow: string,
     *     title: string,
     *     title_accent: string,
     *     subtitle: string,
     *     cta_primary: string,
     *     cta_secondary: string
     * }>}
     */
    public function banner(): array
    {
        $settings = $this->settings();
        $defaults = $this->defaultSlide();

        $slides = collect($settings->banner_slides ?? [])
            ->filter(fn (mixed $slide): bool => is_array($slide))
            ->map(function (array $slide) use ($defaults): array {
                $path = isset($slide['image']) && is_string($slide['image']) && $slide['image'] !== ''
                    ? $slide['image']
                    : null;

                return [
                    'id' => (string) ($slide['id'] ?? Str::uuid()),
                    'image' => $this->bannerImageUrl($path),
                    'image_path' => $path,
                    'eyebrow' => filled($slide['eyebrow'] ?? null)
                        ? (string) $slide['eyebrow']
                        : $defaults['eyebrow'],
                    'title' => filled($slide['title'] ?? null)
                        ? (string) $slide['title']
                        : $defaults['title'],
                    'title_accent' => filled($slide['title_accent'] ?? null)
                        ? (string) $slide['title_accent']
                        : $defaults['title_accent'],
                    'subtitle' => filled($slide['subtitle'] ?? null)
                        ? (string) $slide['subtitle']
                        : $defaults['subtitle'],
                    'cta_primary' => filled($slide['cta_primary'] ?? null)
                        ? (string) $slide['cta_primary']
                        : $defaults['cta_primary'],
                    'cta_secondary' => filled($slide['cta_secondary'] ?? null)
                        ? (string) $slide['cta_secondary']
                        : $defaults['cta_secondary'],
                ];
            })
            ->values()
            ->all();

        if ($slides === []) {
            $slides = [[
                'id' => (string) Str::uuid(),
                'image' => $this->bannerImageUrl(null),
                'image_path' => null,
                ...$defaults,
            ]];
        }

        return [
            'slides' => $slides,
        ];
    }

    public function logoUrl(?string $path): string
    {
        if (filled($path)) {
            return Storage::disk('public')->url($path);
        }

        return '/images/logo.jpg';
    }

    public function bannerImageUrl(?string $path): string
    {
        if (filled($path)) {
            return Storage::disk('public')->url($path);
        }

        return '/images/banner.jpg';
    }

    /**
     * @return array{
     *     eyebrow: string,
     *     title: string,
     *     title_accent: string,
     *     subtitle: string,
     *     cta_primary: string,
     *     cta_secondary: string
     * }
     */
    public function defaultSlide(): array
    {
        return [
            'eyebrow' => 'Huancayo · Perú',
            'title' => 'Tu moto',
            'title_accent' => 'tu pasión',
            'subtitle' => (string) config('storefront.tagline'),
            'cta_primary' => 'Ver modelos',
            'cta_secondary' => 'Cotizar por WhatsApp',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function defaults(): array
    {
        /** @var list<string> $phones */
        $phones = array_values(config('storefront.phones', []));
        $slide = $this->defaultSlide();

        return [
            'name' => (string) config('storefront.name', 'América Motos'),
            'phones' => $phones,
            'whatsapp' => (string) config('storefront.whatsapp', '51931027270'),
            'facebook' => (string) config('storefront.facebook'),
            'email' => (string) config('storefront.email'),
            'address' => (string) config('storefront.address'),
            'tagline' => (string) config('storefront.tagline'),
            'logo_primary' => null,
            'logo_secondary' => null,
            'banner_slides' => [
                [
                    'id' => (string) Str::uuid(),
                    'image' => null,
                    ...$slide,
                ],
            ],
        ];
    }
}
