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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id(); // Primary key

            // Client info
            $table->string('name', 100);
            $table->string('designation', 100)->nullable(); // CEO, Buyer, Investor, etc.
            $table->string('company', 150)->nullable();     // Optional

            // Testimonial content
            $table->text('message');

            // Rating (1–5)
            $table->unsignedTinyInteger('rating')->comment('Rating from 1 to 5');

            // Media
            $table->string('profile_image')->nullable(); // Client photo

            // Moderation
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
