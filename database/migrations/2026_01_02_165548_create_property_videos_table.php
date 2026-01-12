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
        Schema::create('property_videos', function (Blueprint $table) {
            $table->id();
            
            // Foreign key
            $table->foreignId('property_id')
                ->constrained('properties')
                ->cascadeOnDelete();

            // Video details
            $table->string('video_title', 150)->nullable();
            $table->string('video_url')->nullable();   // YouTube / Vimeo / S3
            $table->string('video_path')->nullable();  // Uploaded file path
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_videos');
    }
};
