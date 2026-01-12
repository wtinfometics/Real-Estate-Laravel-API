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
        Schema::create('otps', function (Blueprint $table) {
            $table->id(); // Primary key
            // Identifier
            $table->string('email')->index(); // Fast lookup for OTP verification

            // OTP details
            $table->string('otp', 6); // 4–6 digit OTP stored as string

            // Security
            $table->timestamp('expires_at'); // Exact expiry time
            $table->boolean('is_used')->default(false); // Prevent OTP reuse

            // Optional: OTP purpose
            $table->string('type', 30)->nullable(); 
            // login | register | reset_password | verify_email

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
    }
};
