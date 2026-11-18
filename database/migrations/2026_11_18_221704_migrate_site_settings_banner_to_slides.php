<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->json('banner_slides')->nullable()->after('tagline');
        });

        $rows = DB::table('site_settings')->select([
            'id',
            'banner_image',
            'banner_eyebrow',
            'banner_title',
            'banner_title_accent',
            'banner_subtitle',
            'banner_cta_primary',
            'banner_cta_secondary',
            'tagline',
        ])->get();

        foreach ($rows as $row) {
            $slides = [[
                'id' => (string) Str::uuid(),
                'image' => $row->banner_image,
                'eyebrow' => $row->banner_eyebrow ?: 'Huancayo · Perú',
                'title' => $row->banner_title ?: 'Tu moto',
                'title_accent' => $row->banner_title_accent ?: 'tu pasión',
                'subtitle' => $row->banner_subtitle ?: $row->tagline,
                'cta_primary' => $row->banner_cta_primary ?: 'Ver modelos',
                'cta_secondary' => $row->banner_cta_secondary ?: 'Cotizar por WhatsApp',
            ]];

            DB::table('site_settings')
                ->where('id', $row->id)
                ->update([
                    'banner_slides' => json_encode($slides, JSON_UNESCAPED_UNICODE),
                ]);
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'banner_image',
                'banner_eyebrow',
                'banner_title',
                'banner_title_accent',
                'banner_subtitle',
                'banner_cta_primary',
                'banner_cta_secondary',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('banner_image')->nullable()->after('tagline');
            $table->string('banner_eyebrow')->nullable()->after('banner_image');
            $table->string('banner_title')->nullable()->after('banner_eyebrow');
            $table->string('banner_title_accent')->nullable()->after('banner_title');
            $table->string('banner_subtitle')->nullable()->after('banner_title_accent');
            $table->string('banner_cta_primary')->nullable()->after('banner_subtitle');
            $table->string('banner_cta_secondary')->nullable()->after('banner_cta_primary');
        });

        $rows = DB::table('site_settings')->select(['id', 'banner_slides'])->get();

        foreach ($rows as $row) {
            $slides = json_decode((string) $row->banner_slides, true);
            $first = is_array($slides) && isset($slides[0]) && is_array($slides[0])
                ? $slides[0]
                : [];

            DB::table('site_settings')
                ->where('id', $row->id)
                ->update([
                    'banner_image' => $first['image'] ?? null,
                    'banner_eyebrow' => $first['eyebrow'] ?? null,
                    'banner_title' => $first['title'] ?? null,
                    'banner_title_accent' => $first['title_accent'] ?? null,
                    'banner_subtitle' => $first['subtitle'] ?? null,
                    'banner_cta_primary' => $first['cta_primary'] ?? null,
                    'banner_cta_secondary' => $first['cta_secondary'] ?? null,
                ]);
        }

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('banner_slides');
        });
    }
};
