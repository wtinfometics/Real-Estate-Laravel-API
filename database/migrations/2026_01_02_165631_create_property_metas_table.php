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
        Schema::create('property_metas', function (Blueprint $table) {
            $table->id();

            // Foreign key to properties table
            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            // SEO fields
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 500)->nullable();

            // advanced SEO
            // $table->string('canonical_url')->nullable();
            // $table->string('og_title')->nullable();
            // $table->string('og_image')->nullable();
            // $table->boolean('indexable')->default(true);

            $table->timestamps();

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_metas');
    }
};
