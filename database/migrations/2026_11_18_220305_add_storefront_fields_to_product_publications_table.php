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
        Schema::table('product_publications', function (Blueprint $table) {
            $table->decimal('publication_price', 12, 2)->nullable()->after('is_published');
            $table->decimal('previous_price', 12, 2)->nullable()->after('publication_price');
            $table->boolean('is_offer')->default(false)->after('previous_price');
            $table->json('characteristics')->nullable()->after('is_offer');
            $table->json('colors')->nullable()->after('characteristics');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_publications', function (Blueprint $table) {
            $table->dropColumn([
                'publication_price',
                'previous_price',
                'is_offer',
                'characteristics',
                'colors',
            ]);
        });
    }
};
