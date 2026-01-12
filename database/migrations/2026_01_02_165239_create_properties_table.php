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
        Schema::create('properties', function (Blueprint $table) {
            $table->id('propertyId');

            // Basic Info
            $table->string('name');
            $table->string('slug')->unique();

            // Relations
            $table->unsignedBigInteger('categoryId'); // FK to categories

            // Pricing
            $table->decimal('price', 12, 2); // supports large values accurately

            // Address
            $table->text('address')->nullable();
            $table->string('landmark', 100)->nullable();
            $table->string('city', 100);
            $table->string('district', 100)->nullable();
            $table->string('state', 100);
            $table->string('country', 100)->default('India');
            $table->string('pinCode', 10)->nullable();

            // Status
            $table->enum('status', ['draft', 'active', 'sold', 'inactive'])->default('draft');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
