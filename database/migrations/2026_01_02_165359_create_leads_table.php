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
        Schema::create('leads', function (Blueprint $table) {
            $table->id('leadId');

            // Basic Info
            $table->string('name', 150);
            $table->string('email')->nullable();
            $table->string('phoneNumber', 10)->index();

            // Location
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->default('India');

            // Lead Preferences
            $table->unsignedBigInteger('categoryId')->nullable(); // property category
            $table->decimal('minPrice', 12, 2)->nullable();
            $table->decimal('maxPrice', 12, 2)->nullable();

            // Lead Management
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status', ['new', 'contacted', 'follow_up', 'converted', 'closed'])
                ->default('new');

            // Assignment & Tracking
            // $table->unsignedBigInteger('assignedTo')->nullable(); // employee/agent
            // $table->timestamp('lastContactedAt')->nullable();

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
