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
        $addSeoColumns = function (Blueprint $table): void {
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('og_title')->nullable();
            $table->string('og_description', 500)->nullable();
            $table->string('og_image')->nullable();
            $table->string('robots', 50)->nullable();
        };

        Schema::table('categories', function (Blueprint $table) use ($addSeoColumns): void {
            $addSeoColumns($table);
        });

        Schema::table('products', function (Blueprint $table) use ($addSeoColumns): void {
            $addSeoColumns($table);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $seoColumns = [
            'meta_title',
            'meta_description',
            'canonical_url',
            'og_title',
            'og_description',
            'og_image',
            'robots',
        ];

        Schema::table('categories', function (Blueprint $table) use ($seoColumns): void {
            $table->dropColumn($seoColumns);
        });

        Schema::table('products', function (Blueprint $table) use ($seoColumns): void {
            $table->dropColumn($seoColumns);
        });
    }
};
