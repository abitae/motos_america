<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteBannerRequest;
use App\Services\Storefront\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SiteBannerController extends Controller
{
    public function edit(SiteContent $siteContent): Response
    {
        return Inertia::render('admin/site/banner', [
            'banner' => $siteContent->banner(),
        ]);
    }

    public function update(
        UpdateSiteBannerRequest $request,
        SiteContent $siteContent,
    ): RedirectResponse {
        $settings = $siteContent->settings();
        $existingPaths = collect($settings->banner_slides ?? [])
            ->map(fn (mixed $slide): ?string => is_array($slide) && filled($slide['image'] ?? null)
                ? (string) $slide['image']
                : null)
            ->filter()
            ->values()
            ->all();

        $keptPaths = [];
        $slides = [];

        foreach ($request->slidesPayload() as $slide) {
            $path = $slide['image_path'];

            if ($slide['remove_image'] && filled($path)) {
                Storage::disk('public')->delete($path);
                $path = null;
            }

            if ($slide['image'] !== null) {
                if (filled($path)) {
                    Storage::disk('public')->delete($path);
                }

                $path = $slide['image']->store('banners', 'public');
            }

            if (filled($path)) {
                $keptPaths[] = $path;
            }

            $slides[] = [
                'id' => $slide['id'] !== '' ? $slide['id'] : (string) Str::uuid(),
                'image' => $path,
                'eyebrow' => $slide['eyebrow'],
                'title' => $slide['title'],
                'title_accent' => $slide['title_accent'],
                'subtitle' => $slide['subtitle'],
                'cta_primary' => $slide['cta_primary'],
                'cta_secondary' => $slide['cta_secondary'],
            ];
        }

        foreach (array_diff($existingPaths, $keptPaths) as $orphanedPath) {
            Storage::disk('public')->delete($orphanedPath);
        }

        $settings->banner_slides = $slides;
        $settings->save();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Carrusel del banner actualizado.'),
        ]);

        return redirect()->route('admin.site.banner.edit');
    }
}
