<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteCompanyRequest;
use App\Services\Storefront\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class SiteCompanyController extends Controller
{
    public function edit(SiteContent $siteContent): Response
    {
        $settings = $siteContent->settings();
        $store = $siteContent->store();

        return Inertia::render('admin/site/company', [
            'company' => [
                'name' => $settings->name,
                'phones' => $settings->phones ?? [],
                'whatsapp' => $settings->whatsapp,
                'facebook' => $settings->facebook,
                'email' => $settings->email,
                'address' => $settings->address,
                'tagline' => $settings->tagline,
                'logo_primary_url' => $store['logo_primary'],
                'logo_secondary_url' => $store['logo_secondary'],
                'has_logo_primary' => filled($settings->logo_primary),
                'has_logo_secondary' => filled($settings->logo_secondary),
            ],
        ]);
    }

    public function update(
        UpdateSiteCompanyRequest $request,
        SiteContent $siteContent,
    ): RedirectResponse {
        $settings = $siteContent->settings();
        $attributes = $request->companyAttributes();

        foreach (['logo_primary', 'logo_secondary'] as $field) {
            $removeKey = 'remove_'.$field;

            if ($request->boolean($removeKey) && filled($settings->{$field})) {
                Storage::disk('public')->delete($settings->{$field});
                $attributes[$field] = null;
            }

            if ($request->hasFile($field)) {
                if (filled($settings->{$field})) {
                    Storage::disk('public')->delete($settings->{$field});
                }

                $attributes[$field] = $request->file($field)->store('logos', 'public');
            }
        }

        $settings->fill($attributes);
        $settings->save();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Datos de la empresa actualizados.'),
        ]);

        return redirect()->route('admin.site.company.edit');
    }
}
