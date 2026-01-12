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
        Schema::create('employees', function (Blueprint $table) {
            $table->id('employeeId');

            // Personal Info
            $table->string('firstName', 100);
            $table->string('lastName', 100)->nullable();

            // Contact Info
            $table->string('mobileNumber', 20)->unique();
            $table->string('email')->unique();

            // Authentication
            $table->string('password');

            // Role & Status
            // $table->enum('role', ['manager', 'agent', 'staff'])->default('staff');
            // $table->enum('status', ['active', 'inactive'])->default('active');

            // Optional fields
            // $table->string('profileImage')->nullable();
            // $table->timestamp('lastLoginAt')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
