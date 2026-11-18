<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('phones');
            $table->string('whatsapp');
            $table->string('facebook');
            $table->string('email');
            $table->string('address');
            $table->string('tagline');
            $table->string('banner_image')->nullable();
            $table->string('banner_eyebrow')->nullable();
            $table->string('banner_title')->nullable();
            $table->string('banner_title_accent')->nullable();
            $table->string('banner_subtitle')->nullable();
            $table->string('banner_cta_primary')->nullable();
            $table->string('banner_cta_secondary')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
