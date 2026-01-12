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
        Schema::create('admins', function (Blueprint $table) {
            $table->id('adminId');

            // Personal Info
            $table->string('firstName', 100);
            $table->string('lastName', 100)->nullable();

            // Contact Info
            $table->string('mobileNumber', 20)->unique();
            $table->string('email')->unique();

            // Authentication
            $table->string('password');

            // Admin Level & Status
            // $table->enum('role', ['super_admin', 'admin'])->default('admin');
            // $table->enum('status', ['active', 'inactive'])->default('active');

            // Security & Tracking
            // $table->timestamp('lastLoginAt')->nullable();
            // $table->string('profileImage')->nullable();

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
