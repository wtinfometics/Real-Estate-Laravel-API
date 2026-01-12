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
        Schema::create('agencies', function (Blueprint $table) {
            $table->id();

            // Basic Info
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description', 255)->nullable();
            $table->text('description')->nullable();

            // Contact Info
            $table->string('email')->unique();
            $table->string('phone_primary', 20);
            $table->string('phone_secondary', 20)->nullable();
            $table->string('website_url')->nullable();

            // Address Info
            $table->text('address')->nullable();
            $table->string('city', 100)->index();
            $table->string('district', 100)->nullable();
            $table->string('state', 100)->index();
            $table->string('country', 100)->default('India');
            $table->string('pin_code', 10)->nullable();

            // Branding
            $table->string('logo')->nullable();

            // Business Status
            $table->boolean('status')->default(true);

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
